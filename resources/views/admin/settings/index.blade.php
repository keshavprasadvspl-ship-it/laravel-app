@extends('admin.layout')

@section('title', 'Global Website, Appearance & Layout Settings')

@section('content')
<div class="page-title-row">
    <div>
        <h1 class="page-heading">Site, Appearance &amp; Frontend Layout Settings</h1>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Control company contacts, branding colors, header/footer elements, catalog grids, and section visibility live on the website.</p>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
        <div>
            <!-- 1. Company & Contact Info -->
            <div class="card">
                <div class="card-header">1. Company Profile &amp; Live Contact Information</div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Company Legal Name *</label>
                            <input type="text" name="company_name" value="{{ $settings['company_name'] ?? 'SD International' }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Primary Hotline Phone</label>
                            <input type="text" name="phone" value="{{ $settings['phone'] ?? '+91 99206 69561' }}" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Alternative Mobile</label>
                            <input type="text" name="phone_alt" value="{{ $settings['phone_alt'] ?? '+91 98204 54441' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Office Landline</label>
                            <input type="text" name="landline" value="{{ $settings['landline'] ?? '022 2683 6000 / 7000' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] ?? '+919920669561' }}" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">General Email</label>
                            <input type="email" name="email" value="{{ $settings['email'] ?? 'info@sdinternational.com' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Export Sales Email</label>
                            <input type="email" name="export_email" value="{{ $settings['export_email'] ?? 'sales@sdinternational.com' }}" class="form-input">
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Corporate Head Office Address</label>
                        <textarea name="corporate_address" rows="2" class="form-textarea">{{ $settings['corporate_address'] ?? '' }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Manufacturing Plant Address</label>
                        <textarea name="factory_address" rows="2" class="form-textarea">{{ $settings['factory_address'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- 2. Appearance, Branding, Header & Footer Controls -->
            <div class="card">
                <div class="card-header">2. Branding, Header &amp; Footer Controls</div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Upload Site Logo</label>
                            <input type="file" name="site_logo_file" class="form-input" accept="image/*">
                        </div>
                        <div>
                            <label class="form-label">Current Logo URL</label>
                            <input type="text" name="site_logo" value="{{ $settings['site_logo'] ?? '/uploads/2020/07/logo-180x55.png' }}" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Primary Color</label>
                            <input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#64141f' }}" class="form-input" style="height: 40px; padding: 4px;">
                        </div>
                        <div>
                            <label class="form-label">Accent Color</label>
                            <input type="color" name="accent_color" value="{{ $settings['accent_color'] ?? '#951634' }}" class="form-input" style="height: 40px; padding: 4px;">
                        </div>
                        <div>
                            <label class="form-label">Topbar Bg</label>
                            <input type="color" name="topbar_bg_color" value="{{ $settings['topbar_bg_color'] ?? '#b48b4e' }}" class="form-input" style="height: 40px; padding: 4px;">
                        </div>
                        <div>
                            <label class="form-label">Footer Bg</label>
                            <input type="color" name="footer_bg_color" value="{{ $settings['footer_bg_color'] ?? '#64141f' }}" class="form-input" style="height: 40px; padding: 4px;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Header CTA Button Text</label>
                            <input type="text" name="header_cta_text" value="{{ $settings['header_cta_text'] ?? 'Enquiry Now' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Header CTA Button URL</label>
                            <input type="text" name="header_cta_url" value="{{ $settings['header_cta_url'] ?? '/contact/' }}" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Footer Bar Left Heading</label>
                            <input type="text" name="footer_cta_left_title" value="{{ $settings['footer_cta_left_title'] ?? 'Join the community' }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Footer Bar Left Subtitle</label>
                            <input type="text" name="footer_cta_left_subtitle" value="{{ $settings['footer_cta_left_subtitle'] ?? 'Follow us and stay connected and updated.' }}" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Footer Bar Right Title</label>
                            <input type="text" name="footer_cta_right_title" value="{{ $settings['footer_cta_right_title'] ?? "We'd love to hear from you" }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Footer Bar Right Subtitle</label>
                            <input type="text" name="footer_cta_right_subtitle" value="{{ $settings['footer_cta_right_subtitle'] ?? "Fill out the form and we'll be in touch as soon as possible." }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Footer Bar Button Text</label>
                            <input type="text" name="footer_cta_button_text" value="{{ $settings['footer_cta_button_text'] ?? 'Enquire Now' }}" class="form-input">
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Footer Copyright HTML</label>
                        <textarea name="footer_copyright_text" rows="2" class="form-textarea">{{ $settings['footer_copyright_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- 3. SEO & Custom Code -->
            <div class="card">
                <div class="card-header">3. Global SEO, Analytics &amp; Custom CSS / Scripts</div>
                <div class="card-body">
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Default Global Meta Title</label>
                        <input type="text" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}" class="form-input">
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Default Global Meta Description</label>
                        <textarea name="meta_description" rows="2" class="form-textarea">{{ $settings['meta_description'] ?? '' }}</textarea>
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Google Analytics ID</label>
                        <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" class="form-input" placeholder="G-XXXXXXXXXX">
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Custom CSS (Injected in &lt;head&gt;)</label>
                        <textarea name="custom_head_css" rows="4" class="form-textarea" style="font-family: monospace;">{{ $settings['custom_head_css'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Custom Footer Scripts</label>
                        <textarea name="custom_footer_scripts" rows="3" class="form-textarea" style="font-family: monospace;">{{ $settings['custom_footer_scripts'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Layout & Visibility Toggles -->
        <div>
            <div class="card">
                <div class="card-header">Save Settings</div>
                <div class="card-body">
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px;">Save All Settings</button>
                    <p style="font-size: 12px; color: var(--text-muted); margin-top: 10px; line-height: 1.4;">
                        Updates take effect immediately across header, footer, catalog grids, product pages, and SEO tags.
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Header &amp; Footer Visibility</div>
                <div class="card-body" style="font-size: 13.5px;">
                    @php
                        $visItems = [
                            'show_topbar' => 'Show Gold Top Bar (Phone/Email/Social)',
                            'show_translate_widget' => 'Show Google Translate Dropdown',
                            'show_header_search' => 'Show Header Search Bar',
                            'show_header_cta' => 'Show Header "Enquiry Now" Button',
                            'show_footer_cta_bar' => 'Show Footer Community & CTA Bar',
                            'show_footer_social' => 'Show Footer Social Icons',
                            'show_whatsapp_float' => 'Show Floating WhatsApp Button',
                        ];
                    @endphp
                    @foreach($visItems as $k => $lbl)
                        <label style="display:flex; align-items:center; gap:8px; margin-bottom:10px; cursor:pointer;">
                            <input type="checkbox" name="{{ $k }}" value="1" {{ ($settings[$k] ?? '1') === '1' ? 'checked' : '' }}>
                            <span>{{ $lbl }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">Catalog &amp; Page Layout ("How It Looks")</div>
                <div class="card-body" style="font-size: 13.5px;">
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label">Product / Category Grid Columns</label>
                        <select name="products_grid_columns" class="form-select">
                            @foreach(['3' => '3 Columns', '4' => '4 Columns', '5' => '5 Columns', '6' => '6 Columns (Default)'] as $val => $txt)
                                <option value="{{ $val }}" {{ ($settings['products_grid_columns'] ?? '6') == $val ? 'selected' : '' }}>{{ $txt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 12px;">
                        <label class="form-label">Products Per Page</label>
                        <input type="number" name="products_per_page" value="{{ $settings['products_per_page'] ?? 24 }}" min="6" max="100" class="form-input">
                    </div>
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label">Blog Articles Per Page</label>
                        <input type="number" name="blogs_per_page" value="{{ $settings['blogs_per_page'] ?? 10 }}" min="3" max="50" class="form-input">
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 12px;">
                        @php
                            $layoutItems = [
                                'show_product_toc' => 'Show Product Table of Contents',
                                'show_product_tds_button' => 'Show Product TDS PDF Button',
                                'show_product_whatsapp_cta' => 'Show Product WhatsApp Contact Box',
                                'show_related_products' => 'Show Related Products Section',
                                'show_industries_we_serve' => 'Show Industries We Serve Grid',
                                'show_category_sidebar' => 'Show Products Range Sidebar',
                                'show_blog_dates' => 'Show Publish Dates on Blog Cards',
                            ];
                        @endphp
                        @foreach($layoutItems as $k => $lbl)
                            <label style="display:flex; align-items:center; gap:8px; margin-bottom:10px; cursor:pointer;">
                                <input type="checkbox" name="{{ $k }}" value="1" {{ ($settings[$k] ?? '1') === '1' ? 'checked' : '' }}>
                                <span>{{ $lbl }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
