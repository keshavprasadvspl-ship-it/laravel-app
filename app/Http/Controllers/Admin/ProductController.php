<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SeoMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('categories')->orderBy('sort_order')->latest();

        if ($request->filled('q')) {
            $s = $request->input('q');
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('cas_number', 'like', "%{$s}%")
                  ->orWhere('ci_number', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['publish', 'draft'], true)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category_id')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->input('category_id'));
            });
        }

        $products = $query->paginate(20)->withQueryString();
        $categories = Category::where('slug', 'not like', '%-in-%')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('slug', 'not like', '%-in-%')->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'brand' => 'nullable|string|max:100',
            'cas_number' => 'nullable|string|max:50',
            'ci_number' => 'nullable|string|max:50',
            'relative_name' => 'nullable|string|max:255',
            'molecular_formula' => 'nullable|string|max:100',
            'molecular_weight' => 'nullable|string|max:50',
            'physical_appearance' => 'nullable|string|max:255',
            'packaging' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'tds_pdf' => 'nullable|mimes:pdf|max:10240',
            'tds_pdf_url' => 'nullable|string|max:255',
            'status' => 'required|string|in:publish,draft',
            'sort_order' => 'nullable|integer',
            'categories' => 'nullable|array',
            'attr_keys' => 'nullable|array',
            'attr_values' => 'nullable|array',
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
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imageUrl = $this->handleImageUpload($request, $validated['image_url'] ?? null, $slug);
        $tdsPdfUrl = $this->handlePdfUpload($request, $validated['tds_pdf_url'] ?? null, $slug);

        $product = Product::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'brand' => !empty($validated['brand']) ? $validated['brand'] : 'SD International',
            'cas_number' => $validated['cas_number'] ?? null,
            'ci_number' => $validated['ci_number'] ?? null,
            'relative_name' => $validated['relative_name'] ?? null,
            'molecular_formula' => $validated['molecular_formula'] ?? null,
            'molecular_weight' => $validated['molecular_weight'] ?? null,
            'physical_appearance' => $validated['physical_appearance'] ?? null,
            'packaging' => $validated['packaging'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'content' => $validated['content'] ?? null,
            'image_url' => $imageUrl,
            'tds_pdf_url' => $tdsPdfUrl,
            'attributes_json' => $this->buildAttributesJson($request),
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'show_toc' => $request->boolean('show_toc', true),
            'show_related' => $request->boolean('show_related', true),
            'show_industries' => $request->boolean('show_industries', true),
            'show_whatsapp_cta' => $request->boolean('show_whatsapp_cta', true),
        ]);

        if (!empty($validated['categories'])) {
            $product->categories()->sync($validated['categories']);
        }

        SeoMeta::create([
            'seoable_type' => Product::class,
            'seoable_id' => $product->id,
            'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($product->title . ' | SD International'),
            'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : strip_tags((string) $product->short_description),
            'focus_keyword' => $validated['focus_keyword'] ?? '',
            'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/' . $product->slug . '/'),
            'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
            'og_image' => $product->image_url,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('slug', 'not like', '%-in-%')->orderBy('name')->get();
        $product->load(['categories', 'seo']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'brand' => 'nullable|string|max:100',
            'cas_number' => 'nullable|string|max:50',
            'ci_number' => 'nullable|string|max:50',
            'relative_name' => 'nullable|string|max:255',
            'molecular_formula' => 'nullable|string|max:100',
            'molecular_weight' => 'nullable|string|max:50',
            'physical_appearance' => 'nullable|string|max:255',
            'packaging' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'tds_pdf' => 'nullable|mimes:pdf|max:10240',
            'tds_pdf_url' => 'nullable|string|max:255',
            'status' => 'required|string|in:publish,draft',
            'sort_order' => 'nullable|integer',
            'categories' => 'nullable|array',
            'attr_keys' => 'nullable|array',
            'attr_values' => 'nullable|array',
            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'focus_keyword' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'robots' => 'nullable|string|max:100',
        ]);

        $imageUrl = $this->handleImageUpload($request, $validated['image_url'] ?? $product->image_url, $validated['slug']);
        $tdsPdfUrl = $this->handlePdfUpload($request, $validated['tds_pdf_url'] ?? $product->tds_pdf_url, $validated['slug']);

        $product->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'brand' => !empty($validated['brand']) ? $validated['brand'] : 'SD International',
            'cas_number' => $validated['cas_number'] ?? null,
            'ci_number' => $validated['ci_number'] ?? null,
            'relative_name' => $validated['relative_name'] ?? null,
            'molecular_formula' => $validated['molecular_formula'] ?? null,
            'molecular_weight' => $validated['molecular_weight'] ?? null,
            'physical_appearance' => $validated['physical_appearance'] ?? null,
            'packaging' => $validated['packaging'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'content' => $validated['content'] ?? null,
            'image_url' => $imageUrl,
            'tds_pdf_url' => $tdsPdfUrl,
            'attributes_json' => $this->buildAttributesJson($request),
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'show_toc' => $request->has('show_toc'),
            'show_related' => $request->has('show_related'),
            'show_industries' => $request->has('show_industries'),
            'show_whatsapp_cta' => $request->has('show_whatsapp_cta'),
        ]);

        $product->categories()->sync($validated['categories'] ?? []);

        $product->seo()->updateOrCreate(
            ['seoable_type' => Product::class, 'seoable_id' => $product->id],
            [
                'meta_title' => !empty($validated['meta_title']) ? $validated['meta_title'] : ($product->title . ' | SD International'),
                'meta_description' => !empty($validated['meta_description']) ? $validated['meta_description'] : strip_tags((string) $product->short_description),
                'focus_keyword' => $validated['focus_keyword'] ?? '',
                'canonical_url' => !empty($validated['canonical_url']) ? $validated['canonical_url'] : url('/' . $product->slug . '/'),
                'robots' => !empty($validated['robots']) ? $validated['robots'] : 'index,follow',
                'og_image' => $product->image_url,
            ]
        );

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function bulk(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));
        $action = $request->input('action');

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one product.');
        }

        if ($action === 'publish') {
            Product::whereIn('id', $ids)->update(['status' => 'publish']);
            return back()->with('success', count($ids) . ' products published.');
        }
        if ($action === 'draft') {
            Product::whereIn('id', $ids)->update(['status' => 'draft']);
            return back()->with('success', count($ids) . ' products moved to draft.');
        }
        if ($action === 'delete') {
            $prods = Product::whereIn('id', $ids)->get();
            foreach ($prods as $p) {
                $p->categories()->detach();
                $p->seo()->delete();
                $p->delete();
            }
            return back()->with('success', count($ids) . ' products deleted.');
        }

        return back()->with('error', 'Invalid bulk action.');
    }

    public function destroy(Product $product)
    {
        $product->categories()->detach();
        $product->seo()->delete();
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    private function handleImageUpload(Request $request, ?string $fallbackUrl, string $slug): ?string
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/products');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::slug($slug) . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            return '/uploads/products/' . $filename;
        }
        return $fallbackUrl;
    }

    private function handlePdfUpload(Request $request, ?string $fallbackUrl, string $slug): ?string
    {
        if ($request->hasFile('tds_pdf')) {
            $file = $request->file('tds_pdf');
            $dir = public_path('uploads/tds');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = Str::slug($slug) . '-tds-' . time() . '.pdf';
            $file->move($dir, $filename);
            return '/uploads/tds/' . $filename;
        }
        return $fallbackUrl;
    }

    private function buildAttributesJson(Request $request): ?array
    {
        $keys = $request->input('attr_keys', []);
        $values = $request->input('attr_values', []);
        $attrs = [];
        foreach ($keys as $i => $key) {
            $k = trim((string) $key);
            $v = trim((string) ($values[$i] ?? ''));
            if ($k !== '' && $v !== '') {
                $attrs[$k] = $v;
            }
        }
        return empty($attrs) ? null : $attrs;
    }
}
