<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::orderByDesc('created_at')->orderByDesc('id');

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['publish', 'draft'], true)) {
            $query->where('status', $request->input('status'));
        }

        $posts = $query->paginate(20)->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:posts,slug',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'status' => 'nullable|string|in:publish,draft',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:100',
        ]);

        $slug = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imageUrl = $this->handleImageUpload($request, $validated['image_url'] ?? null, $slug);
        $excerpt = !empty($validated['excerpt'])
            ? $validated['excerpt']
            : Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($validated['content']))), 175);

        $post = new Post();
        $post->title = $validated['title'];
        $post->slug = $slug;
        $post->excerpt = $excerpt;
        $post->content = $validated['content'];
        $post->image_url = $imageUrl;
        $post->status = $validated['status'] ?? 'publish';
        if (!empty($validated['published_at'])) {
            $post->timestamps = false;
            $post->created_at = date('Y-m-d H:i:s', strtotime($validated['published_at']));
            $post->updated_at = $post->created_at;
        }
        $post->save();

        SeoMeta::create([
            'seoable_type' => Post::class,
            'seoable_id' => $post->id,
            'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($post->title . ' | SD International'),
            'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : $excerpt,
            'focus_keyword' => $validated['focus_keyword'] ?? '',
            'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/blogs/' . $post->slug . '/'),
            'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
            'og_image' => $post->image_url,
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Article created successfully!');
    }

    public function edit(Post $post)
    {
        $post->load('seo');
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,' . $post->id,
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'status' => 'required|string|in:publish,draft',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:100',
        ]);

        $imageUrl = $this->handleImageUpload($request, $validated['image_url'] ?? $post->image_url, $validated['slug']);
        $excerpt = !empty($validated['excerpt'])
            ? $validated['excerpt']
            : Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($validated['content']))), 175);

        $post->title = $validated['title'];
        $post->slug = $validated['slug'];
        $post->excerpt = $excerpt;
        $post->content = $validated['content'];
        $post->image_url = $imageUrl;
        $post->status = $validated['status'];
        if (!empty($validated['published_at'])) {
            $post->timestamps = false;
            $post->created_at = date('Y-m-d H:i:s', strtotime($validated['published_at']));
            $post->updated_at = now();
        }
        $post->save();

        $post->seo()->updateOrCreate(
            ['seoable_type' => Post::class, 'seoable_id' => $post->id],
            [
                'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($post->title . ' | SD International'),
                'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : $excerpt,
                'focus_keyword' => $validated['focus_keyword'] ?? '',
                'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/blogs/' . $post->slug . '/'),
                'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
                'og_image' => $post->image_url,
            ]
        );

        return redirect()->route('admin.posts.index')->with('success', 'Article updated successfully!');
    }

    public function bulk(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one article.');
        }

        if ($action === 'publish') {
            Post::whereIn('id', $ids)->update(['status' => 'publish']);
            return back()->with('success', count($ids) . ' articles published.');
        }
        if ($action === 'draft') {
            Post::whereIn('id', $ids)->update(['status' => 'draft']);
            return back()->with('success', count($ids) . ' articles moved to draft.');
        }
        if ($action === 'delete') {
            $posts = Post::whereIn('id', $ids)->get();
            foreach ($posts as $p) {
                $p->seo()->delete();
                $p->delete();
            }
            return back()->with('success', count($ids) . ' articles deleted.');
        }

        return back()->with('error', 'Invalid bulk action.');
    }

    public function destroy(Post $post)
    {
        $post->seo()->delete();
        $post->delete();
        return back()->with('success', 'Article deleted successfully!');
    }

    private function handleImageUpload(Request $request, ?string $fallbackUrl, string $slug): ?string
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/posts');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::slug($slug) . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            return '/uploads/posts/' . $filename;
        }
        return $fallbackUrl;
    }
}
