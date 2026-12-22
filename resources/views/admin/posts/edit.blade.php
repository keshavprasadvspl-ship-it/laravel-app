@extends('admin.layout')

@section('title', 'Edit Article - ' . $post->title)

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Edit Article: {{ $post->title }}</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Update article content, publish date, featured image, status, and SEO tags.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ url('/blogs/' . $post->slug . '/') }}" target="_blank" class="btn btn-outline">View Article ↗</a>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">← Back to Articles</a>
    </div>
</div>

<form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <div class="card">
                <div class="card-header">Article Content</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Article Title *</label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}" class="form-input" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">URL Slug *</label>
                        <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="form-input" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Short Excerpt</label>
                        <textarea name="excerpt" rows="3" class="form-textarea">{{ old('excerpt', $post->excerpt) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Article Body *</label>
                        @include('admin.partials.rich-editor', ['id' => 'post_content', 'name' => 'content', 'value' => old('content', $post->content), 'rows' => 14, 'defaultMode' => 'html'])
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">SEO Settings</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">SEO Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', optional($post->seo)->meta_title) }}" class="form-input">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-textarea">{{ old('meta_description', optional($post->seo)->meta_description) }}</textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label">Focus Keyword</label>
                            <input type="text" name="focus_keyword" value="{{ old('focus_keyword', optional($post->seo)->focus_keyword) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Robots</label>
                            <input type="text" name="robots" value="{{ old('robots', optional($post->seo)->robots ?: 'index,follow') }}" class="form-input">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">Publishing</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="publish" {{ ($post->status ?? 'publish') === 'publish' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ ($post->status ?? 'publish') === 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label class="form-label">Publish Date &amp; Time</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->created_at)->format('Y-m-d\TH:i')) }}" class="form-input">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Update Article</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Featured Image</div>
                <div class="card-body">
                    @if($post->image_url)
                        <div style="text-align: center; margin-bottom: 14px; background: #f8fafc; padding: 10px; border-radius: 6px;">
                            <img src="{{ str_starts_with($post->image_url, 'http') ? $post->image_url : asset($post->image_url) }}" alt="" style="max-height: 140px; max-width: 100%; object-fit: contain;">
                        </div>
                    @endif
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Replace Image File</label>
                        <input type="file" name="image" class="form-input" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image_url" value="{{ old('image_url', $post->image_url) }}" class="form-input">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
