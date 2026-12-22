<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Industry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class IndustryController extends Controller
{
    public function index()
    {
        $industries = Industry::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.industries.index', compact('industries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $imageUrl = $this->handleImage($request, $validated['image_url'] ?? null, $validated['name']);

        Industry::create([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'image_url' => $imageUrl,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Industry card added!');
    }

    public function update(Request $request, Industry $industry)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $imageUrl = $this->handleImage($request, $validated['image_url'] ?: $industry->image_url, $validated['name']);

        $industry->update([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'image_url' => $imageUrl,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Industry card updated!');
    }

    public function destroy(Industry $industry)
    {
        $industry->delete();
        return back()->with('success', 'Industry card deleted!');
    }

    private function handleImage(Request $request, ?string $fallback, string $name): ?string
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/industries');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::slug($name) . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            return 'uploads/industries/' . $filename;
        }
        return $fallback ? ltrim($fallback, '/') : null;
    }
}
