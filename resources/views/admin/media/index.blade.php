@extends('admin.layout')

@section('title', 'Media & Asset Library')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Media &amp; Asset Library</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Upload images/PDFs, browse `/uploads/` folders, copy asset URLs, or remove unused files.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px; margin-bottom: 24px;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">Upload New Files</div>
        <div class="card-body">
            <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">Target Subfolder</label>
                    <input type="text" name="folder" value="{{ $folder ?: 'media' }}" class="form-input" placeholder="e.g. products, slides, media">
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label class="form-label">Select Images or PDFs</label>
                    <input type="file" name="files[]" multiple class="form-input" accept="image/*,.pdf" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Upload Files</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="card-header">Browse Folders &amp; Search</div>
        <div class="card-body">
            <form action="{{ route('admin.media.index') }}" method="GET" style="display:flex; gap:10px; margin-bottom:14px;">
                <input type="hidden" name="folder" value="{{ $folder }}">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input" placeholder="Filter filenames...">
                <button type="submit" class="btn btn-primary">Search</button>
                @if(request('q') || $folder)
                    <a href="{{ route('admin.media.index') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>
            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                <a href="{{ route('admin.media.index') }}" class="btn btn-sm {{ $folder === '' ? 'btn-primary' : 'btn-outline' }}">All Folders</a>
                @foreach($folders as $f)
                    <a href="{{ route('admin.media.index', ['folder' => $f]) }}" class="btn btn-sm {{ $folder === $f ? 'btn-primary' : 'btn-outline' }}">/{{ $f }}</a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Showing {{ count($files) }} file(s) {{ $folder ? 'in /uploads/' . $folder . '/' : '' }}</div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 16px;">
            @forelse($files as $file)
                <div style="border: 1px solid var(--border); border-radius: 6px; padding: 10px; background: #fff; display: flex; flex-direction: column; justify-content: space-between;">
                    <div style="height: 110px; background: #f8fafc; display: flex; align-items: center; justify-content: center; border-radius: 4px; overflow: hidden; margin-bottom: 8px;">
                        @if($file['is_image'])
                            <img src="{{ asset($file['url']) }}" alt="" style="max-width: 100%; max-height: 100%; object-fit: contain;" loading="lazy">
                        @else
                            <span style="font-size: 32px;">📄</span>
                        @endif
                    </div>
                    <div>
                        <div style="font-size: 12px; font-weight: 600; word-break: break-all; margin-bottom: 4px;">{{ $file['name'] }}</div>
                        <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 8px;">{{ number_format($file['size'] / 1024, 1) }} KB</div>
                        <div style="display: flex; gap: 6px;">
                            <button type="button" class="btn btn-outline btn-sm" style="flex:1;" onclick="navigator.clipboard.writeText('{{ $file['url'] }}'); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy URL', 1200);">Copy URL</button>
                            <form action="{{ route('admin.media.destroy') }}" method="POST" onsubmit="return confirm('Delete {{ addslashes($file['rel']) }}?');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="path" value="{{ $file['rel'] }}">
                                <button type="submit" class="btn btn-danger btn-sm">✕</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted);">No matching files found.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
