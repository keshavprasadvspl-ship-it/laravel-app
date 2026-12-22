@extends('admin.layout')

@section('title', 'Navigation & Footer Menus')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Navigation &amp; Footer Menus</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Add, edit, nest, reorder, hide, or delete header links, dropdowns, footer columns, and social icons.</p>
    </div>
</div>

<!-- Location Tabs -->
<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px;">
    @foreach($locations as $key => $label)
        <a href="{{ route('admin.menus.index', ['location' => $key]) }}" class="btn {{ $location === $key ? 'btn-primary' : 'btn-outline' }} btn-sm">
            {{ $label }}
        </a>
    @endforeach
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <!-- Add Item Card -->
    <div>
        <div class="card">
            <div class="card-header">Add Item to {{ $locations[$location] }}</div>
            <div class="card-body">
                <form action="{{ route('admin.menus.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="location" value="{{ $location }}">

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Label *</label>
                        <input type="text" name="label" class="form-input" placeholder="e.g. Reactive Dyes" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">URL / Path *</label>
                        <input type="text" name="url" class="form-input" placeholder="e.g. /reactive-dyes/ or https://..." required>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Parent Item (Optional)</label>
                        <select name="parent_id" class="form-select">
                            <option value="">-- Top Level Item --</option>
                            @foreach($items as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->parent ? '↳ ' . $opt->parent->label . ' → ' : '' }}{{ $opt->label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" value="0" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Open In</label>
                            <select name="target" class="form-select">
                                <option value="_self">Same Tab</option>
                                <option value="_blank">New Tab</option>
                            </select>
                        </div>
                    </div>

                    @if(str_starts_with($location, 'social'))
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">FontAwesome Icon Class</label>
                        <input type="text" name="icon_class" class="form-input" placeholder="e.g. fab fa-linkedin">
                    </div>
                    @endif

                    <label style="display:flex; align-items:center; gap:8px; margin-bottom:16px; font-size:13.5px;">
                        <input type="checkbox" name="is_active" value="1" checked> Visible on Website
                    </label>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add Menu Item</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tree / Editable List -->
    <div>
        <div class="card">
            <div class="card-header">{{ $locations[$location] }} Items ({{ $items->count() }})</div>
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Label &amp; Hierarchy</th>
                                <th>URL</th>
                                <th style="width: 75px;">Order</th>
                                <th style="width: 75px;">Visible</th>
                                <th style="width: 135px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $renderRows = function($nodes, $depth = 0) use (&$renderRows, $items) {
                                    foreach ($nodes as $node) {
                                        echo view('admin.menus._row', ['node' => $node, 'depth' => $depth, 'allItems' => $items])->render();
                                        if ($node->children->isNotEmpty()) {
                                            $renderRows($node->children, $depth + 1);
                                        }
                                    }
                                };
                            @endphp
                            @if($topItems->isNotEmpty())
                                {!! $renderRows($topItems) !!}
                            @else
                                <tr><td colspan="5" style="text-align:center; padding: 25px; color: var(--text-muted);">No items in this location yet.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @foreach($items as $item)
            <form id="upd-nav-{{ $item->id }}" action="{{ route('admin.menus.update', $item->id) }}" method="POST" style="display:none;">
                @csrf
                @method('PUT')
            </form>
            <form id="del-nav-{{ $item->id }}" action="{{ route('admin.menus.destroy', $item->id) }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</div>
@endsection
