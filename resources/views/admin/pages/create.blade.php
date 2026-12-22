@extends('admin.layout')

@section('title', 'Add New CMS Page')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Create New CMS Page</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Add a new informational or landing page with custom SEO metadata.</p>
    </div>
    <div>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline">← Back to Pages</a>
    </div>
</div>

<form action="{{ route('admin.pages.store') }}" method="POST">
    @csrf

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <div class="card">
                <div class="card-header">Page Details</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Page Title *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-input" placeholder="e.g. Quality Control & Analytical Laboratory" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Custom URL Slug (Leave blank to auto-generate)</label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="form-input" placeholder="e.g. quality-control-laboratory">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Page Content</label>
                        @include('admin.partials.rich-editor', ['id' => 'page_content', 'name' => 'content', 'value' => old('content'), 'rows' => 16])
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Search Engine Optimization (SEO)</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="form-input">
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-textarea">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Focus Keyword</label>
                        <input type="text" name="focus_keyword" value="{{ old('focus_keyword') }}" class="form-input">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Canonical URL</label>
                        <input type="text" name="canonical_url" value="{{ old('canonical_url') }}" class="form-input">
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
                    <input type="hidden" name="use_db_content" value="1">
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px;">Publish Page</button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-outline" style="width: 100%; justify-content: center; margin-top: 10px;">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
