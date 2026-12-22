<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::latest();

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%");
            });
        }

        $type = $request->input('type', 'all');
        if ($type === 'core') {
            $query->where('slug', 'not like', '%-in-%');
        } elseif ($type === 'country') {
            $query->where('slug', 'like', '%-in-%');
        }

        $pages = $query->paginate(20)->withQueryString();

        return view('admin.pages.index', compact('pages', 'type'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'nullable|string',
            'status' => 'nullable|string|in:publish,draft',
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:100',
        ]);

        $slug = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $page = Page::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'] ?? '',
            'status' => $validated['status'] ?? 'publish',
            'use_db_content' => $request->boolean('use_db_content', true),
        ]);

        SeoMeta::create([
            'seoable_type' => Page::class,
            'seoable_id' => $page->id,
            'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($page->title . ' | SD International'),
            'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : substr(strip_tags($page->content), 0, 160),
            'focus_keyword' => $validated['focus_keyword'] ?? '',
            'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/' . $page->slug . '/'),
            'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully!');
    }

    public function edit(Page $page)
    {
        $page->load('seo');
        $hasTemplate = $this->findBuiltInTemplateHtml($page->slug) !== null;
        return view('admin.pages.edit', compact('page', 'hasTemplate'));
    }

    public function importTemplate(Page $page)
    {
        $html = $this->findBuiltInTemplateHtml($page->slug);
        if ($html === null) {
            return back()->with('error', 'No built-in static template found for this page slug.');
        }

        $page->update([
            'content' => $html,
            'use_db_content' => true,
        ]);

        return back()->with('success', 'Built-in template HTML imported into CMS editor and enabled!');
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'nullable|string',
            'status' => 'nullable|string|in:publish,draft',
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:100',
        ]);

        $page->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'content' => $validated['content'] ?? '',
            'status' => $validated['status'] ?? 'publish',
            'use_db_content' => $request->has('use_db_content'),
        ]);

        $page->seo()->updateOrCreate(
            ['seoable_type' => Page::class, 'seoable_id' => $page->id],
            [
                'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($page->title . ' | SD International'),
                'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : substr(strip_tags($page->content), 0, 160),
                'focus_keyword' => $validated['focus_keyword'] ?? '',
                'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/' . $page->slug . '/'),
                'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
            ]
        );

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully!');
    }

    public function bulk(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one page.');
        }

        if ($action === 'publish') {
            Page::whereIn('id', $ids)->update(['status' => 'publish']);
            return back()->with('success', count($ids) . ' pages published.');
        }
        if ($action === 'draft') {
            Page::whereIn('id', $ids)->update(['status' => 'draft']);
            return back()->with('success', count($ids) . ' pages set to draft.');
        }
        if ($action === 'delete') {
            $pages = Page::whereIn('id', $ids)->get();
            foreach ($pages as $p) {
                $p->seo()->delete();
                $p->delete();
            }
            return back()->with('success', count($ids) . ' pages deleted.');
        }

        return back()->with('error', 'Invalid bulk action.');
    }

    public function destroy(Page $page)
    {
        $page->seo()->delete();
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully!');
    }

    private function findBuiltInTemplateHtml(string $slug): ?string
    {
        $clean = trim($slug, '/');
        $candidates = [
            resource_path("views/pages/partials/{$clean}_content.html"),
            resource_path("views/pages/partials/" . str_replace('-', '_', $clean) . "_content.html"),
        ];
        foreach ($candidates as $file) {
            if (file_exists($file)) {
                return file_get_contents($file);
            }
        }
        $bladeMap = [
            'about-us' => 'about',
            'about' => 'about',
            'certifications' => 'certifications',
            'sustainability' => 'sustainability',
            'applications' => 'applications',
        ];
        if (isset($bladeMap[$clean])) {
            $bladePath = resource_path('views/pages/' . $bladeMap[$clean] . '.blade.php');
            if (file_exists($bladePath)) {
                $raw = file_get_contents($bladePath);
                if (preg_match('/@section\([\'"]content[\'"]\)(.*?)@endsection/s', $raw, $m)) {
                    return trim($m[1]);
                }
            }
        }
        return null;
    }
}
