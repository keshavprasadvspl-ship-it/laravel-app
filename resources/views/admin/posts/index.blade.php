@extends('admin.layout')

@section('title', 'Manage Blog Articles')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Blog &amp; Technical Articles ({{ $posts->total() }})</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Create, edit, schedule, or delete technical guides and industry articles.</p>
    </div>
    <div>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">+ Write New Article</a>
    </div>
</div>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="padding: 14px 20px;">
        <form action="{{ route('admin.posts.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap;">
            <input type="text" name="q" value="{{ request('q') }}" class="form-input" placeholder="Search articles by Title or Slug..." style="flex: 1; min-width: 240px;">
            <select name="status" class="form-select" style="width: 160px;">
                <option value="">-- All Status --</option>
                <option value="publish" {{ request('status') === 'publish' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if(request('q') || request('status'))
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">Clear</a>
            @endif
        </form>
    </div>
</div>

<form action="{{ route('admin.posts.bulk') }}" method="POST">
    @csrf
    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 12px;">
        <select name="action" class="form-select" style="width: 180px;">
            <option value="">-- Bulk Action --</option>
            <option value="publish">Set Published</option>
            <option value="draft">Set Draft (Hidden)</option>
            <option value="delete">Delete Selected</option>
        </select>
        <button type="submit" class="btn btn-outline btn-sm" onclick="return confirm('Apply bulk action to selected articles?');">Apply</button>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 34px;"><input type="checkbox" onclick="document.querySelectorAll('.post-chk').forEach(c => c.checked = this.checked);"></th>
                            <th style="width: 60px;">Image</th>
                            <th>Title &amp; Slug</th>
                            <th>Status</th>
                            <th>Published Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $post->id }}" class="post-chk"></td>
                            <td>
                                @if($post->image_url)
                                    <img src="{{ str_starts_with($post->image_url, 'http') ? $post->image_url : asset($post->image_url) }}" alt="" style="width: 46px; height: 34px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border);">
                                @else
                                    <span>📝</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $post->title }}</strong>
                                <div style="font-size: 12px; color: var(--text-muted);"><code>/blogs/{{ $post->slug }}/</code></div>
                            </td>
                            <td>
                                <span class="badge {{ ($post->status ?? 'publish') === 'publish' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($post->status ?? 'publish') }}</span>
                            </td>
                            <td style="white-space: nowrap; font-size: 12.5px;">{{ optional($post->created_at)->format('M d, Y') }}</td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-outline btn-sm">Edit</a>
                                <a href="{{ url('/blogs/' . $post->slug . '/') }}" target="_blank" class="btn btn-outline btn-sm">View ↗</a>
                                <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Delete this article?')) document.getElementById('del-post-{{ $post->id }}').submit();">Delete</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 25px; color: var(--text-muted);">No articles found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>

@foreach($posts as $post)
    <form id="del-post-{{ $post->id }}" action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endforeach

<div style="margin-top: 15px; display: flex; justify-content: center;">
    {{ $posts->links() }}
</div>
@endsection
