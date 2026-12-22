@extends('admin.layout')

@section('title', 'Industries We Serve')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Industries We Serve ({{ $industries->count() }})</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Manage the industry cards displayed across product and category pages.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <div>
        <div class="card">
            <div class="card-header">Add Industry Card</div>
            <div class="card-body">
                <form action="{{ route('admin.industries.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Industry Title *</label>
                        <input type="text" name="name" class="form-input" placeholder="e.g. Textiles" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Target Link URL *</label>
                        <input type="text" name="url" class="form-input" placeholder="/applications/textiles" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Upload Image</label>
                        <input type="file" name="image" class="form-input" accept="image/*">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Or Image URL</label>
                        <input type="text" name="image_url" class="form-input" placeholder="uploads/2020/07/textiles.jpg">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label">Display Order</label>
                        <input type="number" name="sort_order" value="{{ $industries->count() + 1 }}" class="form-input">
                    </div>
                    <label style="display:flex; align-items:center; gap:8px; margin-bottom:16px; font-size:13.5px;">
                        <input type="checkbox" name="is_active" value="1" checked> Active (Visible)
                    </label>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Add Industry</button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title &amp; URL</th>
                                <th>Order</th>
                                <th>Visible</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($industries as $ind)
                            @php $ifid = 'upd-ind-' . $ind->id; @endphp
                            <tr>
                                <td style="width: 90px;">
                                    <img src="{{ asset($ind->image_url) }}" alt="" style="width: 72px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border); margin-bottom: 4px;">
                                    <input form="{{ $ifid }}" type="file" name="image" style="font-size: 10.5px; width: 80px;" accept="image/*">
                                </td>
                                <td>
                                    <input form="{{ $ifid }}" type="text" name="name" value="{{ $ind->name }}" class="form-input" style="margin-bottom: 6px; padding: 5px 8px; font-size: 13px;" required>
                                    <input form="{{ $ifid }}" type="text" name="url" value="{{ $ind->url }}" class="form-input" style="margin-bottom: 6px; padding: 4px 8px; font-size: 12px;" required>
                                    <input form="{{ $ifid }}" type="text" name="image_url" value="{{ $ind->image_url }}" class="form-input" style="padding: 4px 8px; font-size: 11.5px;">
                                </td>
                                <td style="width: 75px;">
                                    <input form="{{ $ifid }}" type="number" name="sort_order" value="{{ $ind->sort_order }}" class="form-input" style="padding: 5px 8px;">
                                </td>
                                <td style="text-align: center;">
                                    <input form="{{ $ifid }}" type="checkbox" name="is_active" value="1" {{ $ind->is_active ? 'checked' : '' }}>
                                </td>
                                <td style="white-space: nowrap;">
                                    <button form="{{ $ifid }}" type="submit" class="btn btn-primary btn-sm">Save</button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Delete {{ addslashes($ind->name) }}?')) document.getElementById('del-ind-{{ $ind->id }}').submit();">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($industries as $ind)
    <form id="upd-ind-{{ $ind->id }}" action="{{ route('admin.industries.update', $ind->id) }}" method="POST" enctype="multipart/form-data" style="display:none;">
        @csrf
        @method('PUT')
    </form>
    <form id="del-ind-{{ $ind->id }}" action="{{ route('admin.industries.destroy', $ind->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endforeach
@endsection
