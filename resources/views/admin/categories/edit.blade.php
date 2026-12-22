@extends('admin.layout')

@section('title', 'Edit Category - ' . $category->name)

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Edit Category: {{ $category->name }}</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Update category title, hierarchy, description, banner image, visibility, and SEO metadata.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ url('/' . $category->slug . '/') }}" target="_blank" class="btn btn-outline">View on Site ↗</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">← Back to Categories</a>
    </div>
</div>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <div class="card">
                <div class="card-header">Category Details</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label" for="name">Category Name *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="form-input" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label" for="slug">URL Slug *</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label" for="parent_id">Parent Category</label>
                            <select name="parent_id" id="parent_id" class="form-select">
                                <option value="0">-- None (Top Level) --</option>
                                @foreach($parentCategories as $p)
                                    @php $val = $p->wp_term_id ?: $p->id; @endphp
                                    <option value="{{ $val }}" {{ (int) old('parent_id', $category->parent_id) === (int) $val ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="description">Category Description &amp; Bullet Sections</label>
                        @include('admin.partials.rich-editor', ['id' => 'description', 'name' => 'description', 'value' => old('description', $category->description), 'rows' => 12, 'defaultMode' => 'html'])
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">SEO Settings</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', optional($category->seo)->meta_title) }}" class="form-input">
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-textarea">{{ old('meta_description', optional($category->seo)->meta_description) }}</textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label">Focus Keyword</label>
                            <input type="text" name="focus_keyword" value="{{ old('focus_keyword', optional($category->seo)->focus_keyword) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Robots</label>
                            <input type="text" name="robots" value="{{ old('robots', optional($category->seo)->robots ?: 'index,follow') }}" class="form-input">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">Visibility &amp; Order</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-input">
                    </div>
                    <div style="margin-bottom: 18px; font-size: 13.5px;">
                        <label style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                            <input type="checkbox" name="is_active" value="1" {{ ($category->is_active ?? true) ? 'checked' : '' }}>
                            Active (Visible on Website)
                        </label>
                        <label style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" name="show_in_menu" value="1" {{ ($category->show_in_menu ?? true) ? 'checked' : '' }}>
                            Show in Sidebar &amp; Menus
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Save Category</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Banner Image</div>
                <div class="card-body">
                    <div style="text-align: center; margin-bottom: 14px; background: #f8fafc; padding: 10px; border-radius: 6px;">
                        <img src="{{ $category->featured_image_url }}" alt="{{ $category->name }}" style="max-height: 130px; max-width: 100%; object-fit: contain;">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Upload New Image</label>
                        <input type="file" name="image" class="form-input" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Or Image URL Path</label>
                        <input type="text" name="image_url" value="{{ old('image_url', $category->image_url) }}" class="form-input" placeholder="/uploads/...">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
