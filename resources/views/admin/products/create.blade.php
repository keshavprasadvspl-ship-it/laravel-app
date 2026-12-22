@extends('admin.layout')

@section('title', 'Add New Product')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Add New Chemical Product</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Enter technical chemical specifications, category mappings, visibility toggles, and SEO tags.</p>
    </div>

    <div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">← Back to Catalog</a>
    </div>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <!-- 1. Basic Information -->
            <div class="card">
                <div class="card-header">1. Basic Information</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label" for="title">Product Name *</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-input" placeholder="e.g. Basic Green 1 (Diamond Green) Dyes" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label" for="slug">URL Slug (Leave blank to auto-generate)</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug') }}" class="form-input" placeholder="e.g. basic-green-1-diamond-green-dyes">
                        </div>
                        <div>
                            <label class="form-label" for="brand">Brand</label>
                            <input type="text" name="brand" id="brand" value="{{ old('brand', 'SD International') }}" class="form-input">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label" for="short_description">Short Summary Description</label>
                        @include('admin.partials.rich-editor', ['id' => 'short_description', 'name' => 'short_description', 'value' => old('short_description'), 'rows' => 4])
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="content">Full Chemical Properties, Applications & Overview</label>
                        @include('admin.partials.rich-editor', ['id' => 'content', 'name' => 'content', 'value' => old('content'), 'rows' => 10])
                    </div>
                </div>
            </div>

            <!-- 2. Technical Chemical Specifications -->
            <div class="card">
                <div class="card-header">2. Technical Chemical Specifications</div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label" for="cas_number">CAS Registry Number</label>
                            <input type="text" name="cas_number" id="cas_number" value="{{ old('cas_number') }}" class="form-input" placeholder="e.g. 633-03-4">
                        </div>
                        <div>
                            <label class="form-label" for="ci_number">C.I. Number</label>
                            <input type="text" name="ci_number" id="ci_number" value="{{ old('ci_number') }}" class="form-input" placeholder="e.g. 42040">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label" for="relative_name">Relative Name / Synonyms</label>
                            <input type="text" name="relative_name" id="relative_name" value="{{ old('relative_name') }}" class="form-input" placeholder="e.g. Diamond Green">
                        </div>
                        <div>
                            <label class="form-label" for="molecular_formula">Molecular Formula</label>
                            <input type="text" name="molecular_formula" id="molecular_formula" value="{{ old('molecular_formula') }}" class="form-input" placeholder="e.g. C27H33N2.HSO4">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label" for="molecular_weight">Molecular Weight (g/mol)</label>
                            <input type="text" name="molecular_weight" id="molecular_weight" value="{{ old('molecular_weight') }}" class="form-input" placeholder="e.g. 482.63">
                        </div>
                        <div>
                            <label class="form-label" for="physical_appearance">Physical Appearance</label>
                            <input type="text" name="physical_appearance" id="physical_appearance" value="{{ old('physical_appearance') }}" class="form-input" placeholder="e.g. Bright Green Powder">
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label class="form-label" for="packaging">Packaging</label>
                        <input type="text" name="packaging" id="packaging" value="{{ old('packaging', '25 kg / Drum / Bag / Carton Box') }}" class="form-input">
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <label class="form-label" style="margin: 0;">Custom TDS / Attribute Rows (Optional)</label>
                            <button type="button" class="btn btn-outline btn-sm" onclick="addAttrRow()">+ Add Attribute</button>
                        </div>
                        <div id="attr-rows"></div>
                    </div>
                </div>
            </div>

            <!-- 3. SEO Metadata -->
            <div class="card">
                <div class="card-header">3. SEO Settings</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label" for="meta_title">SEO Meta Title</label>
                        <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title') }}" class="form-input">
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label" for="meta_description">Meta Description</label>
                        <textarea name="meta_description" id="meta_description" rows="3" class="form-textarea">{{ old('meta_description') }}</textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label" for="focus_keyword">Focus Keyword</label>
                            <input type="text" name="focus_keyword" id="focus_keyword" value="{{ old('focus_keyword') }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label" for="robots">Robots Meta</label>
                            <input type="text" name="robots" id="robots" value="{{ old('robots', 'index,follow') }}" class="form-input">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div>
            <div class="card">
                <div class="card-header">Publish &amp; Display Controls</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="status">Catalog Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="publish" selected>Published (Live)</option>
                            <option value="draft">Draft (Hidden)</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="sort_order">Display Order</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" class="form-input">
                    </div>

                    <div style="margin-bottom: 18px; padding: 12px; background: #f8fafc; border-radius: 6px; font-size: 13px;">
                        <div style="font-weight: 600; margin-bottom: 8px;">Frontend Section Visibility</div>
                        <label style="display:flex; align-items:center; gap:8px; margin-bottom:6px;"><input type="checkbox" name="show_toc" value="1" checked> Show Table of Contents</label>
                        <label style="display:flex; align-items:center; gap:8px; margin-bottom:6px;"><input type="checkbox" name="show_whatsapp_cta" value="1" checked> Show WhatsApp Contact Box</label>
                        <label style="display:flex; align-items:center; gap:8px; margin-bottom:6px;"><input type="checkbox" name="show_related" value="1" checked> Show Related Products</label>
                        <label style="display:flex; align-items:center; gap:8px;"><input type="checkbox" name="show_industries" value="1" checked> Show Industries We Serve</label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-size: 15px;">Save &amp; Publish Product</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Product Image &amp; TDS PDF</div>
                <div class="card-body">
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="image">Upload Image File</label>
                        <input type="file" name="image" id="image" class="form-input" accept="image/*">
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label" for="image_url">Or Image URL Path</label>
                        <input type="text" name="image_url" id="image_url" value="{{ old('image_url') }}" class="form-input" placeholder="/uploads/...">
                    </div>
                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label" for="tds_pdf">Upload Custom TDS PDF (Optional)</label>
                        <input type="file" name="tds_pdf" id="tds_pdf" class="form-input" accept=".pdf">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tds_pdf_url">Or Custom TDS PDF URL</label>
                        <input type="text" name="tds_pdf_url" id="tds_pdf_url" value="{{ old('tds_pdf_url') }}" class="form-input" placeholder="/uploads/tds/...">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Product Categories</div>
                <div class="card-body" style="max-height: 360px; overflow-y: auto;">
                    @foreach($categories as $cat)
                        <div style="margin-bottom: 8px;">
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 13.5px; cursor: pointer;">
                                <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ in_array($cat->id, (array) old('categories', [])) ? 'checked' : '' }}>
                                <span>{{ $cat->name }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function addAttrRow(k, v) {
    var wrap = document.getElementById('attr-rows');
    var div = document.createElement('div');
    div.style.cssText = 'display:grid; grid-template-columns:1fr 1fr auto; gap:8px; margin-bottom:8px;';
    div.innerHTML = '<input type="text" name="attr_keys[]" class="form-input" placeholder="Attribute Key (e.g. Light Fastness)" value="' + (k || '') + '">' +
                    '<input type="text" name="attr_values[]" class="form-input" placeholder="Value (e.g. 6-7)" value="' + (v || '') + '">' +
                    '<button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">✕</button>';
    wrap.appendChild(div);
}
</script>
@endpush
@endsection
