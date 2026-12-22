<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $textFields = [
            // General
            'company_name' => 'general',
            'company_tagline' => 'general',
            // Contact
            'phone' => 'contact',
            'phone_alt' => 'contact',
            'landline' => 'contact',
            'whatsapp' => 'contact',
            'email' => 'contact',
            'export_email' => 'contact',
            'working_hours' => 'contact',
            'corporate_address' => 'contact',
            'factory_address' => 'contact',
            // SEO & Social
            'meta_title' => 'seo',
            'meta_description' => 'seo',
            'linkedin_url' => 'social',
            'facebook_url' => 'social',
            'twitter_url' => 'social',
            'google_analytics_id' => 'seo',
            // Stats
            'export_countries_count' => 'stats',
            'annual_capacity_mt' => 'stats',
            // Appearance & Header/Footer
            'site_logo' => 'appearance',
            'primary_color' => 'appearance',
            'accent_color' => 'appearance',
            'topbar_bg_color' => 'appearance',
            'footer_bg_color' => 'appearance',
            'header_cta_text' => 'appearance',
            'header_cta_url' => 'appearance',
            'footer_cta_left_title' => 'appearance',
            'footer_cta_left_subtitle' => 'appearance',
            'footer_cta_right_title' => 'appearance',
            'footer_cta_right_subtitle' => 'appearance',
            'footer_cta_button_text' => 'appearance',
            'footer_copyright_text' => 'appearance',
            'custom_head_css' => 'appearance',
            'custom_footer_scripts' => 'appearance',
            // Layout & Display Rules
            'products_grid_columns' => 'layout',
            'products_per_page' => 'layout',
            'blogs_per_page' => 'layout',
        ];

        $booleanFields = [
            'show_topbar' => 'appearance',
            'show_translate_widget' => 'appearance',
            'show_header_search' => 'appearance',
            'show_header_cta' => 'appearance',
            'show_footer_cta_bar' => 'appearance',
            'show_footer_social' => 'appearance',
            'show_whatsapp_float' => 'appearance',
            'show_product_toc' => 'layout',
            'show_product_tds_button' => 'layout',
            'show_product_whatsapp_cta' => 'layout',
            'show_related_products' => 'layout',
            'show_industries_we_serve' => 'layout',
            'show_category_sidebar' => 'layout',
            'show_blog_dates' => 'layout',
        ];

        if ($request->hasFile('site_logo_file')) {
            $request->validate(['site_logo_file' => 'image|max:3072']);
            $file = $request->file('site_logo_file');
            $dir = public_path('uploads/branding');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
            $filename = 'site-logo-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            $request->merge(['site_logo' => '/uploads/branding/' . $filename]);
        }

        foreach ($textFields as $key => $group) {
            if ($request->has($key)) {
                Setting::set($key, (string) $request->input($key, ''), $group);
            }
        }

        foreach ($booleanFields as $key => $group) {
            Setting::set($key, $request->has($key) ? '1' : '0', $group);
        }

        Cache::flush();

        return back()->with('success', 'All website, appearance & frontend layout settings updated!');
    }
}
