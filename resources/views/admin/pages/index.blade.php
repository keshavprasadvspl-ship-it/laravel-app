@extends('admin.layout')

@section('title', 'Manage CMS Pages')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">CMS Pages ({{ $pages->total() }})</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Manage informational, corporate, industry application, and country landing pages.</p>
    </div>

    <div style="display: flex; gap: 8px; align-items: center;">
        <a href="{{ route('admin.pages.index', ['type' => 'all']) }}" class="btn {{ $type === 'all' ? 'btn-primary' : 'btn-outline' }} btn-sm">All</a>
        <a href="{{ route('admin.pages.index', ['type' => 'core']) }}" class="btn {{ $type === 'core' ? 'btn-primary' : 'btn-outline' }} btn-sm">Core &amp; Applications</a>
        <a href="{{ route('admin.pages.index', ['type' => 'country']) }}" class="btn {{ $type === 'country' ? 'btn-primary' : 'btn-outline' }} btn-sm">Country Pages (-in-)</a>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">+ Add New Page</a>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 15px 20px;">
        <form action="{{ route('admin.pages.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="text" name="q" value="{{ request('q') }}" class="form-input" placeholder="Search pages by Title or Slug..." style="flex: 1; min-width: 280px;">
            <button type="submit" class="btn btn-primary">Search</button>
            @if(request('q'))
                <a href="{{ route('admin.pages.index', ['type' => $type]) }}" class="btn btn-outline">Clear</a>
            @endif
        </form>
    </div>
</div>

<form action="{{ route('admin.pages.bulk') }}" method="POST">
    @csrf
    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 12px;">
        <select name="action" class="form-select" style="width: 180px;">
            <option value="">-- Bulk Action --</option>
            <option value="publish">Set Published</option>
            <option value="draft">Set Draft (Hidden)</option>
            <option value="delete">Delete Selected</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm" onclick="return confirm('Apply bulk action to selected pages?');">Apply</button>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 34px;"><input type="checkbox" onclick="document.querySelectorAll('.page-chk').forEach(c => c.checked = this.checked);"></th>
                            <th style="width: 65px;">ID</th>
                            <th>Page Title</th>
                            <th>Slug &amp; URL</th>
                            <th>Source / Status</th>
                            <th style="text-align: right; width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $page->id }}" class="page-chk"></td>
                            <td><strong>#{{ $page->id }}</strong></td>
                            <td>
                                <strong>{{ $page->title }}</strong>
                            </td>
                            <td>
                                <code>/{{ $page->slug }}/</code>
                                <a href="{{ url('/' . $page->slug . '/') }}" target="_blank" style="margin-left: 6px; font-size: 12px; text-decoration: none; color: var(--accent);">↗</a>
                            </td>
                            <td>
                                <span class="badge {{ ($page->status ?? 'publish') === 'publish' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($page->status ?? 'publish') }}</span>
                                @if($page->use_db_content ?? false)
                                    <span class="badge badge-info">CMS Custom</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Are you sure you want to delete page: {{ addslashes($page->title) }}?')) document.getElementById('del-page-{{ $page->id }}').submit();">Delete</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">No pages found matching your search.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pages->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border);">
                {{ $pages->links() }}
            </div>
            @endif
        </div>
    </div>
</form>

@foreach($pages as $page)
    <form id="del-page-{{ $page->id }}" action="{{ route('admin.pages.destroy', $page) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection
