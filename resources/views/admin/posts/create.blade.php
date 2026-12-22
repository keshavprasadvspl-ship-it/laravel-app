@extends('admin.layout')

@section('title', 'Write New Blog Article')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Write New Blog Article</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Create a new blog post with rich formatting, featured image, and SEO tags.</p>
    </div>
    <div>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">← Back to Articles</a>
    </div>
</div>

<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <div class="card">
                <div class="card-header">Article Content</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Article Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-input" placeholder="e.g. Applications of Vat Dyes in Denim" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">URL Slug (Optional)</label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="form-input" placeholder="Leave blank to auto-generate">
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Short Excerpt (Shown on /blogs/ cards)</label>
                        <textarea name="excerpt" rows="3" class="form-textarea" placeholder="Leave blank to auto-generate from body...">{{ old('excerpt') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Article Body *</label>
                        @include('admin.partials.rich-editor', ['id' => 'post_content', 'name' => 'content', 'value' => old('content'), 'rows' => 14])
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">SEO Settings</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">SEO Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="form-input">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-textarea">{{ old('meta_description') }}</textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label">Focus Keyword</label>
                            <input type="text" name="focus_keyword" value="{{ old('focus_keyword') }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Robots</label>
                            <input type="text" name="robots" value="{{ old('robots', 'index,follow') }}" class="form-input">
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
                            <option value="publish" selected>Published</option>
                            <option value="draft">Draft (Hidden)</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label class="form-label">Publish Date &amp; Time</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}" class="form-input">
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Publish Article</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Featured Image</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Upload Image File</label>
                        <input type="file" name="image" class="form-input" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Or Image URL</label>
                        <input type="text" name="image_url" value="{{ old('image_url') }}" class="form-input" placeholder="/uploads/...">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
