<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('products')->orderBy('sort_order')->orderBy('name');

        $type = $request->input('type', 'all');
        if ($type === 'core') {
            $query->where('slug', 'not like', '%-in-%');
        } elseif ($type === 'country') {
            $query->where('slug', 'like', '%-in-%');
        }

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', '%' . $s . '%')
                  ->orWhere('slug', 'like', '%' . $s . '%');
            });
        }

        $categories = $query->paginate(25)->withQueryString();
        $parentCategories = Category::where('slug', 'not like', '%-in-%')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories', 'parentCategories', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $slug = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imageUrl = $this->handleImageUpload($request, $validated['image_url'] ?? null, $slug);

        $cat = Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => (int) ($validated['parent_id'] ?? 0),
            'description' => $validated['description'] ?? null,
            'image_url' => $imageUrl,
            'is_active' => $request->boolean('is_active', true),
            'show_in_menu' => $request->boolean('show_in_menu', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        // Ensure wp_term_id is set on new categories if missing so child relationships work cleanly
        if (empty($cat->wp_term_id)) {
            $cat->update(['wp_term_id' => $cat->id + 100000]);
        }

        SeoMeta::create([
            'seoable_type' => Category::class,
            'seoable_id' => $cat->id,
            'meta_title' => $cat->name . ' | SD International',
            'meta_description' => Str::limit(strip_tags((string) $cat->description), 160),
            'canonical_url' => url('/' . $cat->slug . '/'),
            'robots' => 'index,follow',
            'og_image' => $cat->image_url,
        ]);

        return back()->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        $category->load('seo');
        $parentCategories = Category::where('id', '!=', $category->id)
            ->where('slug', 'not like', '%-in-%')
            ->orderBy('name')
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:100',
        ]);

        $imageUrl = $this->handleImageUpload($request, $validated['image_url'] ?? $category->image_url, $validated['slug']);

        $category->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'parent_id' => (int) ($validated['parent_id'] ?? 0),
            'description' => $validated['description'] ?? null,
            'image_url' => $imageUrl,
            'is_active' => $request->has('is_active'),
            'show_in_menu' => $request->has('show_in_menu'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        $category->seo()->updateOrCreate(
            ['seoable_type' => Category::class, 'seoable_id' => $category->id],
            [
                'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($category->name . ' | SD International'),
                'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : Str::limit(strip_tags((string) $category->description), 160),
                'focus_keyword' => $validated['focus_keyword'] ?? '',
                'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/' . $category->slug . '/'),
                'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
                'og_image' => $category->image_url,
            ]
        );

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function bulk(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one category.');
        }

        if ($action === 'activate') {
            Category::whereIn('id', $ids)->update(['is_active' => true]);
            return back()->with('success', count($ids) . ' categories activated.');
        }
        if ($action === 'deactivate') {
            Category::whereIn('id', $ids)->update(['is_active' => false]);
            return back()->with('success', count($ids) . ' categories hidden.');
        }
        if ($action === 'delete') {
            $cats = Category::whereIn('id', $ids)->get();
            foreach ($cats as $cat) {
                $cat->products()->detach();
                $cat->seo()->delete();
                $cat->delete();
            }
            return back()->with('success', count($ids) . ' categories deleted.');
        }

        return back()->with('error', 'Invalid bulk action.');
    }

    public function destroy(Category $category)
    {
        $category->products()->detach();
        $category->seo()->delete();
        $category->delete();
        return back()->with('success', 'Category deleted successfully!');
    }

    private function handleImageUpload(Request $request, ?string $fallbackUrl, string $slug): ?string
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/categories');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::slug($slug) . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            return '/uploads/categories/' . $filename;
        }
        return $fallbackUrl;
    }
}
