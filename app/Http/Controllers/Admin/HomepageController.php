<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Models\HomeSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomepageController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();
        $sections = HomeSection::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.homepage.index', compact('slides', 'sections'));
    }

    public function storeSlide(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $imageUrl = $this->handleSlideImage($request, $validated['image_url'] ?? '/uploads/2020/10/vat-dyes-banner_img.jpg', $validated['title']);

        HeroSlide::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'link_url' => $validated['link_url'] ?? '/',
            'image_url' => $imageUrl,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Hero slide added!');
    }

    public function updateSlide(Request $request, HeroSlide $slide)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'link_url' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $imageUrl = $this->handleSlideImage($request, $validated['image_url'] ?: $slide->image_url, $validated['title']);

        $slide->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'link_url' => $validated['link_url'] ?? '/',
            'image_url' => $imageUrl,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Hero slide updated!');
    }

    public function destroySlide(HeroSlide $slide)
    {
        $slide->delete();
        return back()->with('success', 'Hero slide deleted!');
    }

    public function updateSection(Request $request, HomeSection $section)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        $imageUrl = $validated['image_url'] ?? $section->image_url;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/home');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $section->section_key . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            $imageUrl = '/uploads/home/' . $filename;
        }

        $extra = $section->extra_json ?? [];

        if ($section->section_key === 'feature_boxes') {
            $titles = $request->input('box_title', []);
            $descs = $request->input('box_desc', []);
            $icons = $request->input('box_icon', []);
            $boxes = [];
            foreach ($titles as $i => $t) {
                if (trim((string) $t) !== '') {
                    $boxes[] = [
                        'title' => trim((string) $t),
                        'description' => trim((string) ($descs[$i] ?? '')),
                        'icon' => trim((string) ($icons[$i] ?? '')),
                    ];
                }
            }
            $extra['boxes'] = $boxes;
        } elseif ($section->section_key === 'facts_counters') {
            $extra['first_text'] = $request->input('first_text', 'Some Interesting');
            $extra['second_text'] = $request->input('second_text', 'Facts');
            $vals = $request->input('counter_val', []);
            $suffixes = $request->input('counter_suffix', []);
            $labels = $request->input('counter_label', []);
            $icons = $request->input('counter_icon', []);
            $counters = [];
            foreach ($labels as $i => $lbl) {
                if (trim((string) $lbl) !== '') {
                    $counters[] = [
                        'value' => (int) ($vals[$i] ?? 0),
                        'suffix' => trim((string) ($suffixes[$i] ?? '')),
                        'label' => trim((string) $lbl),
                        'icon' => trim((string) ($icons[$i] ?? '')),
                    ];
                }
            }
            $extra['counters'] = $counters;
        } elseif ($section->section_key === 'testimonials') {
            $names = $request->input('t_name', []);
            $roles = $request->input('t_role', []);
            $imgs = $request->input('t_image', []);
            $quotes = $request->input('t_quote', []);
            $items = [];
            foreach ($names as $i => $nm) {
                if (trim((string) $nm) !== '') {
                    $items[] = [
                        'name' => trim((string) $nm),
                        'role' => trim((string) ($roles[$i] ?? 'Buyer')),
                        'image' => trim((string) ($imgs[$i] ?? '')),
                        'quote' => trim((string) ($quotes[$i] ?? '')),
                    ];
                }
            }
            $extra['items'] = $items;
        } elseif ($section->section_key === 'office_contacts') {
            $extra['contact_persons'] = $request->input('contact_persons', '');
        }

        $section->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? $section->content,
            'image_url' => $imageUrl,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'extra_json' => $extra,
            'sort_order' => (int) ($validated['sort_order'] ?? $section->sort_order),
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Section "' . $section->title . '" updated!');
    }

    private function handleSlideImage(Request $request, string $fallback, string $title): string
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $dir = public_path('uploads/slides');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::slug($title) . '-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            return '/uploads/slides/' . $filename;
        }
        return $fallback;
    }
}
