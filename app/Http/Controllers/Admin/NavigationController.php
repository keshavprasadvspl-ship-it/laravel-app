<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public const LOCATIONS = [
        'header' => 'Header Navigation & Mega Menu',
        'footer_col_1' => 'Footer Column 1',
        'footer_col_2' => 'Footer Column 2',
        'footer_col_3' => 'Footer Column 3',
        'footer_col_4' => 'Footer Column 4',
        'social_top' => 'Top Bar Social Icons',
        'social_footer' => 'Footer Social Icons',
    ];

    public function index(Request $request)
    {
        $location = $request->input('location', 'header');
        if (!array_key_exists($location, self::LOCATIONS)) {
            $location = 'header';
        }

        $items = NavigationItem::where('location', $location)
            ->with('parent')
            ->orderBy('parent_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $topItems = NavigationItem::where('location', $location)
            ->whereNull('parent_id')
            ->with(['children.children.children'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $locations = self::LOCATIONS;

        return view('admin.menus.index', compact('location', 'locations', 'items', 'topItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string|in:' . implode(',', array_keys(self::LOCATIONS)),
            'parent_id' => 'nullable|integer|exists:navigation_items,id',
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:500',
            'target' => 'nullable|string|in:_self,_blank',
            'icon_class' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        NavigationItem::create([
            'location' => $validated['location'],
            'parent_id' => !empty($validated['parent_id']) ? (int) $validated['parent_id'] : null,
            'label' => $validated['label'],
            'url' => $validated['url'],
            'target' => $validated['target'] ?? '_self',
            'icon_class' => $validated['icon_class'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        NavigationItem::clearCache();

        return back()->with('success', 'Menu item added successfully!');
    }

    public function update(Request $request, NavigationItem $menu)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|integer',
            'label' => 'required|string|max:255',
            'url' => 'required|string|max:500',
            'target' => 'nullable|string|in:_self,_blank',
            'icon_class' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer',
        ]);

        $parentId = !empty($validated['parent_id']) && (int) $validated['parent_id'] !== $menu->id
            ? (int) $validated['parent_id']
            : null;

        $menu->update([
            'parent_id' => $parentId,
            'label' => $validated['label'],
            'url' => $validated['url'],
            'target' => $validated['target'] ?? '_self',
            'icon_class' => $validated['icon_class'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        NavigationItem::clearCache();

        return back()->with('success', 'Menu item updated!');
    }

    public function destroy(NavigationItem $menu)
    {
        // Delete child items cleanly as well
        $this->deleteRecursive($menu);
        NavigationItem::clearCache();

        return back()->with('success', 'Menu item deleted!');
    }

    private function deleteRecursive(NavigationItem $item): void
    {
        foreach ($item->children as $child) {
            $this->deleteRecursive($child);
        }
        $item->delete();
    }
}
