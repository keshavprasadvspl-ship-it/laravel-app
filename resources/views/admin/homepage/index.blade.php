@extends('admin.layout')

@section('title', 'Homepage & Hero Slider Manager')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Homepage &amp; Hero Slider Manager</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Manage hero banners, section order, visibility (show/hide), company intro, counters, and testimonials.</p>
    </div>
    <div>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline">Preview Homepage ↗</a>
    </div>
</div>

<!-- 1. HERO SLIDES -->
<div class="card">
    <div class="card-header">1. Hero Slider Banners ({{ $slides->count() }})</div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
            <form action="{{ route('admin.homepage.slides.store') }}" method="POST" enctype="multipart/form-data" style="background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid var(--border);">
                @csrf
                <h4 style="margin-bottom: 12px; font-size: 14px;">+ Add New Hero Slide</h4>
                <div class="form-group" style="margin-bottom: 10px;">
                    <label class="form-label">Slide Heading *</label>
                    <input type="text" name="title" class="form-input" placeholder="e.g. VAT DYES" required>
                </div>
                <div class="form-group" style="margin-bottom: 10px;">
                    <label class="form-label">Link URL</label>
                    <input type="text" name="link_url" class="form-input" placeholder="/vat-dyes/">
                </div>
                <div class="form-group" style="margin-bottom: 10px;">
                    <label class="form-label">Upload Banner Image</label>
                    <input type="file" name="image" class="form-input" accept="image/*">
                </div>
                <div class="form-group" style="margin-bottom: 10px;">
                    <label class="form-label">Or Image URL</label>
                    <input type="text" name="image_url" class="form-input" placeholder="/uploads/2020/10/...">
                </div>
                <div style="display:flex; gap:12px; align-items:center; margin-bottom:12px;">
                    <div style="flex:1;">
                        <label class="form-label">Order</label>
                        <input type="number" name="sort_order" value="{{ $slides->count() + 1 }}" class="form-input">
                    </div>
                    <label style="display:flex; align-items:center; gap:6px; margin-top:18px; font-size:13px;">
                        <input type="checkbox" name="is_active" value="1" checked> Active
                    </label>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Add Slide</button>
            </form>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Banner</th>
                            <th>Title &amp; Link</th>
                            <th>Order / Active</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($slides as $slide)
                        @php $sfid = 'upd-slide-' . $slide->id; @endphp
                        <tr>
                            <td style="width: 120px;">
                                <img src="{{ asset($slide->image_url) }}" alt="" style="width: 110px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border); margin-bottom: 4px;">
                                <input form="{{ $sfid }}" type="file" name="image" style="font-size: 11px; width: 110px;" accept="image/*">
                            </td>
                            <td>
                                <input form="{{ $sfid }}" type="text" name="title" value="{{ $slide->title }}" class="form-input" style="margin-bottom: 6px; padding: 6px 8px; font-size: 13px;" required>
                                <input form="{{ $sfid }}" type="text" name="link_url" value="{{ $slide->link_url }}" class="form-input" style="margin-bottom: 6px; padding: 5px 8px; font-size: 12px;" placeholder="Link URL">
                                <input form="{{ $sfid }}" type="text" name="image_url" value="{{ $slide->image_url }}" class="form-input" style="padding: 5px 8px; font-size: 11.5px;" placeholder="Image Path">
                            </td>
                            <td style="width: 100px;">
                                <input form="{{ $sfid }}" type="number" name="sort_order" value="{{ $slide->sort_order }}" class="form-input" style="padding: 5px 8px; margin-bottom: 8px;">
                                <label style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                                    <input form="{{ $sfid }}" type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}> Show
                                </label>
                            </td>
                            <td style="white-space: nowrap;">
                                <button form="{{ $sfid }}" type="submit" class="btn btn-primary btn-sm">Save</button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Delete slide?')) document.getElementById('del-slide-{{ $slide->id }}').submit();">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($slides as $slide)
    <form id="upd-slide-{{ $slide->id }}" action="{{ route('admin.homepage.slides.update', $slide->id) }}" method="POST" enctype="multipart/form-data" style="display:none;">
        @csrf
        @method('PUT')
    </form>
    <form id="del-slide-{{ $slide->id }}" action="{{ route('admin.homepage.slides.destroy', $slide->id) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endforeach

<!-- 2. HOMEPAGE SECTIONS -->
<h2 style="font-size: 18px; font-weight: 700; margin: 25px 0 14px;">2. Homepage Sections (Visibility, Order &amp; Content)</h2>

@foreach($sections as $section)
<div class="card">
    <form action="{{ route('admin.homepage.sections.update', $section->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="badge {{ $section->is_active ? 'badge-success' : 'badge-warning' }}">{{ $section->is_active ? 'VISIBLE' : 'HIDDEN' }}</span>
                <span>{{ $section->title }}</span>
                <code style="font-size: 12px; color: var(--text-muted);">{{ $section->section_key }}</code>
            </div>
            <div style="display: flex; align-items: center; gap: 14px;">
                <label style="font-size: 13px; font-weight: 500;">Order:
                    <input type="number" name="sort_order" value="{{ $section->sort_order }}" class="form-input" style="width: 70px; display: inline-block; padding: 4px 8px;">
                </label>
                <label style="display:flex; align-items:center; gap:6px; font-size:13px; font-weight:500;">
                    <input type="checkbox" name="is_active" value="1" {{ $section->is_active ? 'checked' : '' }}> Show Section
                </label>
                <button type="submit" class="btn btn-primary btn-sm">Save Section</button>
            </div>
        </div>

        <div class="card-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                <div>
                    <label class="form-label">Section Heading</label>
                    <input type="text" name="title" value="{{ $section->title }}" class="form-input" required>
                </div>
                @if(in_array($section->section_key, ['sustainability']))
                <div>
                    <label class="form-label">Button Text &amp; URL</label>
                    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 8px;">
                        <input type="text" name="button_text" value="{{ $section->button_text }}" class="form-input" placeholder="EXPLORE">
                        <input type="text" name="button_url" value="{{ $section->button_url }}" class="form-input" placeholder="/sustainability/">
                    </div>
                </div>
                @endif
            </div>

            @if(in_array($section->section_key, ['company_intro', 'sustainability']))
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
                <div>
                    <label class="form-label">Section Body HTML</label>
                    <textarea name="content" rows="5" class="form-textarea">{{ $section->content }}</textarea>
                </div>
                <div>
                    <label class="form-label">Section Image</label>
                    @if($section->image_url)
                        <img src="{{ asset($section->image_url) }}" alt="" style="max-height: 90px; display: block; margin-bottom: 8px; border-radius: 4px;">
                    @endif
                    <input type="file" name="image" class="form-input" style="margin-bottom: 6px;" accept="image/*">
                    <input type="text" name="image_url" value="{{ $section->image_url }}" class="form-input" placeholder="/uploads/...">
                </div>
            </div>
            @endif

            @if($section->section_key === 'feature_boxes')
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                @foreach($section->extra_json['boxes'] ?? [] as $box)
                <div style="padding: 12px; background: #f8fafc; border: 1px solid var(--border); border-radius: 6px;">
                    <input type="text" name="box_title[]" value="{{ $box['title'] ?? '' }}" class="form-input" style="margin-bottom: 6px;" placeholder="Title">
                    <input type="text" name="box_icon[]" value="{{ $box['icon'] ?? '' }}" class="form-input" style="margin-bottom: 6px; font-size: 12px;" placeholder="Icon URL">
                    <textarea name="box_desc[]" rows="2" class="form-textarea" placeholder="Description">{{ $box['description'] ?? '' }}</textarea>
                </div>
                @endforeach
            </div>
            @endif

            @if($section->section_key === 'facts_counters')
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div>
                    <label class="form-label">Heading First Part</label>
                    <input type="text" name="first_text" value="{{ $section->extra_json['first_text'] ?? 'Some Interesting' }}" class="form-input">
                </div>
                <div>
                    <label class="form-label">Heading Second Highlight</label>
                    <input type="text" name="second_text" value="{{ $section->extra_json['second_text'] ?? 'Facts' }}" class="form-input">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                @foreach($section->extra_json['counters'] ?? [] as $c)
                <div style="padding: 12px; background: #f8fafc; border: 1px solid var(--border); border-radius: 6px;">
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 6px; margin-bottom: 6px;">
                        <input type="number" name="counter_val[]" value="{{ $c['value'] ?? 0 }}" class="form-input" placeholder="Number">
                        <input type="text" name="counter_suffix[]" value="{{ $c['suffix'] ?? '' }}" class="form-input" placeholder="+">
                    </div>
                    <input type="text" name="counter_label[]" value="{{ $c['label'] ?? '' }}" class="form-input" style="margin-bottom: 6px;" placeholder="Label">
                    <input type="text" name="counter_icon[]" value="{{ $c['icon'] ?? '' }}" class="form-input" style="font-size: 12px;" placeholder="Icon URL">
                </div>
                @endforeach
            </div>
            @endif

            @if($section->section_key === 'testimonials')
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                @foreach($section->extra_json['items'] ?? [] as $t)
                <div style="padding: 12px; background: #f8fafc; border: 1px solid var(--border); border-radius: 6px;">
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 6px; margin-bottom: 6px;">
                        <input type="text" name="t_name[]" value="{{ $t['name'] ?? '' }}" class="form-input" placeholder="Client Name">
                        <input type="text" name="t_role[]" value="{{ $t['role'] ?? 'Buyer' }}" class="form-input" placeholder="Role">
                    </div>
                    <input type="text" name="t_image[]" value="{{ $t['image'] ?? '' }}" class="form-input" style="margin-bottom: 6px; font-size: 12px;" placeholder="Avatar URL">
                    <textarea name="t_quote[]" rows="2" class="form-textarea" placeholder="Testimonial quote">{{ $t['quote'] ?? '' }}</textarea>
                </div>
                @endforeach
            </div>
            @endif

            @if($section->section_key === 'office_contacts')
            <div class="form-group">
                <label class="form-label">Contact Persons (One per line; Phone, Email, Address come from Site Settings)</label>
                <textarea name="contact_persons" rows="3" class="form-textarea">{{ $section->extra_json['contact_persons'] ?? '' }}</textarea>
            </div>
            @endif
        </div>
    </form>
</div>
@endforeach
@endsection
