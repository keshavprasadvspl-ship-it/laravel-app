@extends('admin.layout')

@section('title', 'Product Categories')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Product Categories ({{ $categories->total() }})</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Manage catalog categories, country SEO categories, banners, visibility, and SEO metadata.</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('admin.categories.index', ['type' => 'all']) }}" class="btn {{ $type === 'all' ? 'btn-primary' : 'btn-outline' }} btn-sm">All</a>
        <a href="{{ route('admin.categories.index', ['type' => 'core']) }}" class="btn {{ $type === 'core' ? 'btn-primary' : 'btn-outline' }} btn-sm">Core Catalog</a>
        <a href="{{ route('admin.categories.index', ['type' => 'country']) }}" class="btn {{ $type === 'country' ? 'btn-primary' : 'btn-outline' }} btn-sm">Country SEO (-in-)</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <div>
        <div class="card">
            <div class="card-header">Add New Category</div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="name">Category Name *</label>
                        <input type="text" name="name" id="name" class="form-input" placeholder="e.g. Reactive Dyes" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="slug">Slug (Optional)</label>
                        <input type="text" name="slug" id="slug" class="form-input" placeholder="e.g. reactive-dyes">
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="parent_id">Parent Category</label>
                        <select name="parent_id" id="parent_id" class="form-select">
                            <option value="0">-- None (Top Level) --</option>
                            @foreach($parentCategories as $p)
                                <option value="{{ $p->wp_term_id ?: $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="image">Banner Image Upload</label>
                        <input type="file" name="image" id="image" class="form-input" accept="image/*">
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="image_url">Or Image URL</label>
                        <input type="text" name="image_url" id="image_url" class="form-input" placeholder="/uploads/...">
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="sort_order">Display Order</label>
                        <input type="number" name="sort_order" id="sort_order" value="0" class="form-input">
                    </div>

                    <div style="margin-bottom: 14px; font-size: 13px;">
                        <label style="display:flex; align-items:center; gap:8px; margin-bottom:6px;"><input type="checkbox" name="is_active" value="1" checked> Active (Visible on Site)</label>
                        <label style="display:flex; align-items:center; gap:8px;"><input type="checkbox" name="show_in_menu" value="1" checked> Show in Sidebar/Menus</label>
                    </div>

                    <div class="form-group" style="margin-bottom: 18px;">
                        <label class="form-label" for="description">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-textarea" placeholder="Category introduction and application summary..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Category</button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom: 18px;">
            <div class="card-body" style="padding: 12px 20px;">
                <form action="{{ route('admin.categories.index') }}" method="GET" style="display: flex; gap: 10px;">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-input" placeholder="Search category by name or slug...">
                    <button type="submit" class="btn btn-primary">Search</button>
                    @if(request('q'))
                        <a href="{{ route('admin.categories.index', ['type' => $type]) }}" class="btn btn-outline">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        <form action="{{ route('admin.categories.bulk') }}" method="POST">
            @csrf
            <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 12px;">
                <select name="action" class="form-select" style="width: 180px;">
                    <option value="">-- Bulk Action --</option>
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Hide Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="btn btn-outline btn-sm" onclick="return confirm('Apply bulk action to selected categories?');">Apply</button>
            </div>

            <div class="card">
                <div class="card-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th style="width: 34px;"><input type="checkbox" onclick="document.querySelectorAll('.cat-chk').forEach(c => c.checked = this.checked);"></th>
                                    <th>Name &amp; Slug</th>
                                    <th>Products</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $cat)
                                <tr>
                                    <td><input type="checkbox" name="ids[]" value="{{ $cat->id }}" class="cat-chk"></td>
                                    <td>
                                        <strong>{{ $cat->name }}</strong>
                                        <div style="font-size: 12px; color: var(--text-muted);"><code>/{{ $cat->slug }}/</code></div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">{{ $cat->products_count }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ ($cat->is_active ?? true) ? 'badge-success' : 'badge-warning' }}">{{ ($cat->is_active ?? true) ? 'Active' : 'Hidden' }}</span>
                                    </td>
                                    <td style="white-space: nowrap;">
                                        <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                        <a href="{{ url('/' . $cat->slug . '/') }}" target="_blank" class="btn btn-outline btn-sm">View ↗</a>
                                        <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Are you sure you want to delete this category?')) document.getElementById('del-cat-{{ $cat->id }}').submit();">Delete</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 25px; color: var(--text-muted);">No categories found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>

        @foreach($categories as $cat)
            <form id="del-cat-{{ $cat->id }}" action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <div style="margin-top: 15px; display: flex; justify-content: center;">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
