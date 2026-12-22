@extends('admin.layout')

@section('title', 'Edit Page - ' . $page->title)

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Edit Page: {{ $page->title }}</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Update page content, status, template override, and SEO settings.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ url('/' . $page->slug . '/') }}" target="_blank" class="btn btn-outline">View on Live Site ↗</a>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline">← Back to Pages</a>
    </div>
</div>

<form action="{{ route('admin.pages.update', $page) }}" method="POST">
    @csrf
    @method('PUT')

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <div class="card">
                <div class="card-header">
                    <span>Page Details</span>
                    @if($hasTemplate)
                        <button type="button" class="btn btn-outline btn-sm" onclick="if(confirm('Import the current built-in HTML template into this CMS editor so you can customize it directly?')) document.getElementById('import-tpl-form').submit();">
                            📥 Import Built-in Template HTML
                        </button>
                    @endif
                </div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Page Title *</label>
                        <input type="text" name="title" value="{{ old('title', $page->title) }}" class="form-input" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Custom URL Slug *</label>
                        <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">HTML / Page Content</label>
                        @include('admin.partials.rich-editor', ['id' => 'page_content', 'name' => 'content', 'value' => old('content', $page->content), 'rows' => 18, 'defaultMode' => 'html'])
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Search Engine Optimization (SEO)</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ old('meta_title', $page->seo->meta_title ?? '') }}" class="form-input">
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" rows="3" class="form-textarea">{{ old('meta_description', $page->seo->meta_description ?? '') }}</textarea>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Focus Keyword</label>
                        <input type="text" name="focus_keyword" value="{{ old('focus_keyword', $page->seo->focus_keyword ?? '') }}" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Canonical URL</label>
                        <input type="text" name="canonical_url" value="{{ old('canonical_url', $page->seo->canonical_url ?? '') }}" class="form-input">
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">Publish &amp; Override Settings</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Page Status</label>
                        <select name="status" class="form-select">
                            <option value="publish" {{ ($page->status ?? 'publish') === 'publish' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ ($page->status ?? 'publish') === 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 18px; padding: 12px; background: #f8fafc; border-radius: 6px; font-size: 13px;">
                        <label style="display:flex; align-items:flex-start; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="use_db_content" value="1" {{ ($page->use_db_content ?? false) ? 'checked' : '' }} style="margin-top:3px;">
                            <span><strong>Use this CMS content on live site</strong><br><span style="color:var(--text-muted); font-size:12px;">When checked, this HTML overrides built-in templates (like About Us, Certifications, Sustainability, Applications).</span></span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px;">Save Changes</button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-outline" style="width: 100%; justify-content: center; margin-top: 10px;">Cancel</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Page Metadata</div>
                <div class="card-body" style="font-size: 13px; color: var(--text-muted); line-height: 1.6;">
                    <p><strong>Page ID:</strong> #{{ $page->id }}</p>
                    <p><strong>Created:</strong> {{ $page->created_at ? $page->created_at->format('M d, Y H:i') : '—' }}</p>
                    <p><strong>Last Updated:</strong> {{ $page->updated_at ? $page->updated_at->format('M d, Y H:i') : '—' }}</p>
                </div>
            </div>
        </div>
    </div>
</form>

@if($hasTemplate)
<form id="import-tpl-form" action="{{ route('admin.pages.import_template', $page) }}" method="POST" style="display:none;">
    @csrf
</form>
@endif
@endsection
