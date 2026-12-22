<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Product;
use App\Services\SeoHelper;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(string $slug)
    {
        // Special template check for contact
        if ($slug === 'contact' || $slug === 'contact-us') {
            return $this->contact();
        }

        // Dedicated applications hub
        if ($slug === 'applications') {
            return $this->applications();
        }

        // Dedicated sustainability page
        if ($slug === 'sustainability') {
            return $this->sustainability();
        }

        // Dedicated certifications page
        if ($slug === 'certifications') {
            return $this->certifications();
        }

        // Dedicated about us page
        if ($slug === 'about-us' || $slug === 'about') {
            return $this->aboutUs();
        }

        $page = Page::where('slug', $slug)
            ->orWhere('slug', trim($slug, '/'))
            ->firstOrFail();

        if (($page->status ?? 'publish') === 'draft') {
            abort(404);
        }

        // Dedicated rendering for Country Landing Pages
        if (str_contains($page->slug, '-supplier-in-') || str_contains($page->slug, '-in-')) {
            return $this->renderCountryPage($page);
        }

        if (!empty($page->content)) {
            $page->content = str_replace(
                [
                    'https://metalfolder.com/temp/sdinternational/wp-content/uploads/',
                    'https://sdinternational.com/wp-content/uploads/',
                    'http://sdinternational.com/wp-content/uploads/',
                ],
                '/uploads/',
                $page->content
            );
        }

        $seo = SeoHelper::generateTags($page, [
            'title' => "{$page->title} | SD International",
            'description' => "Learn more about {$page->title} at SD International - premier manufacturer and global exporter of industrial dyes and chemicals.",
            'canonical' => url('/' . $page->slug . '/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            $page->title => url('/' . $page->slug . '/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        return view('pages.show', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function applications()
    {
        $page = Page::where('slug', 'applications')->first();
        if ($page && ($page->status ?? 'publish') === 'draft') {
            abort(404);
        }

        $seo = SeoHelper::generateTags($page, [
            'title' => 'Industrial Colorant Applications | Textiles, Plastics, Inks, Paints | SD International',
            'description' => 'Discover tailored color chemistry and industrial applications for Vat Dyes, Solvent Dyes, Pigments and Food Colours across Textiles, Plastics, Inks, Paints, Paper, and Food industries.',
            'canonical' => url('/applications/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            'Applications' => url('/applications/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        if ($page && ($page->use_db_content ?? false) && !empty($page->content)) {
            return view('pages.show', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
        }

        return view('pages.applications', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function showApplication(string $slug)
    {
        $cleanSlug = trim($slug, '/');

        $aliasMap = [
            'coatings' => 'coating',
            'plastic-polymer' => 'plastic-polymers',
            'plastics-polymers' => 'plastic-polymers',
            'paper-and-pulp' => 'paper-pulp',
            'food-drugs-cosmetics' => 'food-drug-cosmetics',
            'wood-stain' => 'wood-stains',
            'smoke-dye' => 'smoke-dyes',
        ];

        $targetSlug = $aliasMap[$cleanSlug] ?? $cleanSlug;

        $page = Page::where('slug', $targetSlug)
            ->orWhere('slug', $cleanSlug)
            ->orWhere('slug', 'like', '%' . $cleanSlug . '%')
            ->first();

        if (!$page) {
            $titleSearch = str_replace('-', ' ', $cleanSlug);
            $page = Page::where('title', 'like', '%' . $titleSearch . '%')->first();
        }

        if (!$page) {
            abort(404);
        }

        $partialCandidates = [
            resource_path("views/pages/partials/{$targetSlug}_content.html"),
            resource_path("views/pages/partials/" . str_replace('-', '_', $targetSlug) . "_content.html"),
            resource_path("views/pages/partials/{$cleanSlug}_content.html"),
            resource_path("views/pages/partials/" . str_replace('-', '_', $cleanSlug) . "_content.html"),
        ];

        $content = null;
        if (($page->use_db_content ?? false) && !empty($page->content)) {
            $content = $page->content;
        } else {
            foreach ($partialCandidates as $candidate) {
                if (file_exists($candidate)) {
                    $content = file_get_contents($candidate);
                    break;
                }
            }
            if ($content === null) {
                $content = $page->content;
            }
        }

        // 1. Convert legacy /product/... links to direct /{slug}/
        $content = preg_replace_callback('/href=["\'](?:https?:\/\/(?:www\.)?(?:sdinternational\.com|moccasin-worm-620280\.hostingersite\.com))?\/product\/([^"\']+)["\']/i', function ($m) {
            $parts = explode('/', trim($m[1], '/'));
            $prodSlug = end($parts);
            return 'href="/' . $prodSlug . '/"';
        }, $content);

        // Strip staging and live hostnames from internal links
        $content = preg_replace('#https?://(?:www\.)?(?:sdinternational\.com|moccasin-worm-620280\.hostingersite\.com)(?!/wp-content/uploads/)#i', '', $content);

        // 2. Sync product card thumbnails from DB when missing/download icons appear in static partials
        if (preg_match_all('/href=["\']\/([a-z0-9-]+)\/["\']/i', $content, $slugMatches)) {
            $slugs = array_values(array_unique($slugMatches[1]));
            $dbProducts = Product::whereIn('slug', $slugs)->get(['id', 'slug', 'image_url'])->keyBy('slug');
            if ($dbProducts->isNotEmpty()) {
                $content = preg_replace_callback('/(<a[^>]+href=["\']\/([a-z0-9-]+)\/["\'][^>]*>\s*<img\b[^>]*>)(\s*<\/a>)/i', function ($m) use ($dbProducts) {
                    $p = $dbProducts->get($m[2]);
                    if (!$p || empty($p->image_url)) {
                        return $m[0];
                    }
                    $imgTag = $m[1];
                    $needsDbSync = str_contains($p->image_url, '/uploads/missing/')
                        || str_contains($imgTag, 'download-120x71')
                        || str_contains($imgTag, 'download.jpg');
                    if (!$needsDbSync) {
                        return $m[0];
                    }
                    $cleanTag = preg_replace('/\s*\b(?:onerror|srcset|sizes)\s*=\s*(?:"[^"]*"|\'[^\']*\')/i', '', $imgTag);
                    $cleanTag = preg_replace('/\bsrc\s*=\s*(?:"[^"]*"|\'[^\']*\')/i', 'src="' . e($p->thumbnail_url) . '"', $cleanTag);
                    return $cleanTag . $m[3];
                }, $content);
            }
        }

        // 3. Ensure all image tags resolve locally (including unsuffixed full file for -WxH thumbs) with live fallback
        $content = $this->rewriteContentImages($content);

        // 3. Ensure ul has WooCommerce / product-grid classes
        $content = preg_replace('/<ul>/i', '<ul class="products columns-6 products-grid-columns-6">', $content, 1);

        $seo = SeoHelper::generateTags($page, [
            'title' => "{$page->title} - SD International",
            'description' => "Explore {$page->title} industrial colorant applications at SD International.",
            'canonical' => url('/applications/' . $cleanSlug . '/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            'Applications' => url('/applications/'),
            $page->title => url('/applications/' . $cleanSlug . '/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        return view('pages.application_detail', compact('page', 'content', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function sustainability()
    {
        $page = Page::where('slug', 'sustainability')->first();
        if ($page && ($page->status ?? 'publish') === 'draft') {
            abort(404);
        }

        $seo = SeoHelper::generateTags($page, [
            'title' => 'Sustainability | Social & Environmental Responsibility | SD International',
            'description' => 'SD International is committed to sustainable chemical manufacturing, environmental responsibility, and maintaining healthy communities with eco-friendly dyes and pigments.',
            'canonical' => url('/sustainability/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            'Sustainability' => url('/sustainability/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        if ($page && ($page->use_db_content ?? false) && !empty($page->content)) {
            return view('pages.show', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
        }

        return view('pages.sustainability', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function certifications()
    {
        $page = Page::where('slug', 'certifications')->first();
        if ($page && ($page->status ?? 'publish') === 'draft') {
            abort(404);
        }

        $seo = SeoHelper::generateTags($page, [
            'title' => 'Certifications | ISO 9001:2015 & Export House | SD International',
            'description' => 'SD International is an ISO 9001:2015 Certified company, recognized Two Star Export House, and AEO-T1 Certified exporter by the Ministry of Finance & Commerce, India.',
            'canonical' => url('/certifications/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            'Certifications' => url('/certifications/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        if ($page && ($page->use_db_content ?? false) && !empty($page->content)) {
            return view('pages.show', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
        }

        return view('pages.certifications', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function aboutUs()
    {
        $page = Page::whereIn('slug', ['about-us', 'about'])->first();
        if ($page && ($page->status ?? 'publish') === 'draft') {
            abort(404);
        }

        $seo = SeoHelper::generateTags($page, [
            'title' => 'About Us | SD International - Leading Dyes & Chemicals Manufacturer',
            'description' => 'SD International is an ISO 9001: 2015-Certified premier dyes & chemicals manufacturer and supplier offering a vast portfolio of Colorants to customers across 50+ countries.',
            'canonical' => url('/about-us/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            'About Us' => url('/about-us/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        if ($page && ($page->use_db_content ?? false) && !empty($page->content)) {
            return view('pages.show', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
        }

        return view('pages.about', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function contact()
    {
        $page = Page::whereIn('slug', ['contact', 'contact-us'])->first();
        if ($page && ($page->status ?? 'publish') === 'draft') {
            abort(404);
        }

        $seo = SeoHelper::generateTags($page, [
            'title' => 'Contact - SD International',
            'description' => 'Fill out the form and we’ll be in touch as soon as possible.',
            'canonical' => url('/contact/'),
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            'Contact' => url('/contact/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        if ($page && ($page->use_db_content ?? false) && !empty($page->content)) {
            return view('pages.show', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
        }

        return view('pages.contact', compact('page', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    public function requestQuote(Request $request)
    {
        $prefilledProduct = null;
        if ($request->filled('product')) {
            $prodSlug = $request->input('product');
            $prefilledProduct = Product::where('slug', $prodSlug)->orWhere('title', $prodSlug)->first();
        } elseif ($request->filled('product_id')) {
            $prefilledProduct = Product::find($request->input('product_id'));
        }

        $seo = [
            'site_name' => 'SD International',
            'title' => 'Request Commercial Quotation & Free Lab Sample | SD International Mumbai',
            'description' => 'Submit your technical specifications for bulk FOB/CIF pricing, laboratory test samples (50g-500g), Technical Data Sheets (TDS), and Material Safety Data Sheets (MSDS).',
            'canonical' => url('/request-quote/'),
            'og_image' => 'https://sdinternational.com/wp-content/uploads/2020/07/logo.png',
            'og_type' => 'website',
            'robots' => 'index,follow',
            'url' => url()->current(),
        ];

        $breadcrumbs = [
            'Home' => url('/'),
            'Request a Quote' => url('/request-quote/'),
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        return view('pages.quote', compact('prefilledProduct', 'seo', 'breadcrumbs', 'breadcrumbSchema'));
    }

    /**
     * Show country landing pages under their canonical section prefix (e.g. /dyes/dyes-supplier-in-bangladesh)
     */
    public function showCountryPage(string $prefix, string $slug)
    {
        $cleanSlug = trim(urldecode($slug), " /\t\n\r\0\x0B");
        $hyphenSlug = preg_replace('/[\s_]+/', '-', $cleanSlug);

        $page = Page::where('slug', $cleanSlug)
            ->orWhere('slug', $hyphenSlug)
            ->orWhere('slug', $prefix . '-' . $cleanSlug)
            ->orWhere('slug', $prefix . '-' . $hyphenSlug)
            ->first();

        if ($page) {
            return $this->renderCountryPage($page, $prefix);
        }

        // Check if $cleanSlug is a category
        $cat = \App\Models\Category::where('slug', $cleanSlug)
            ->orWhere('slug', $hyphenSlug)
            ->first();
        if ($cat) {
            return app(CategoryController::class)->show($cat->slug);
        }

        // Check if $cleanSlug is a product
        $prod = Product::where(function($q) use ($cleanSlug, $hyphenSlug) {
            $q->where('slug', $cleanSlug)->orWhere('slug', $hyphenSlug);
        })->where('status', 'publish')->first();
        if ($prod) {
            return app(ProductController::class)->show($prod->slug);
        }

        abort(404);
    }

    /**
     * Render a country landing page with structured layout, product swatches, and sibling country navigation
     */
    public function renderCountryPage(Page $page, ?string $prefix = null)
    {
        $slug = $page->slug;

        // Deduce family prefix if not passed
        if (!$prefix) {
            if (str_starts_with($slug, 'dyes-')) {
                $prefix = 'dyes';
            } elseif (str_starts_with($slug, 'pigments-')) {
                $prefix = 'pigments';
            } elseif (str_starts_with($slug, 'f-d-c-colours-')) {
                $prefix = 'f-d-c-colours';
            } elseif (str_starts_with($slug, 'naphthols-fast-bases-fast-salts-')) {
                $prefix = 'naphthols-fast-bases-fast-salts';
            } elseif (str_starts_with($slug, 'intermediates-')) {
                $prefix = 'intermediates';
            } else {
                $prefix = 'dyes';
            }
        }

        $sectionTitles = [
            'dyes' => 'Dyes',
            'pigments' => 'Pigments',
            'f-d-c-colours' => 'F D & C Colours',
            'naphthols-fast-bases-fast-salts' => 'Naphthols, Fast Bases & Fast Salts',
            'intermediates' => 'Intermediates',
        ];

        $parentSection = [
            'slug' => $prefix,
            'title' => $sectionTitles[$prefix] ?? ucwords(str_replace('-', ' ', $prefix)),
        ];

        $canonicalUrl = url('/' . $prefix . '/' . $page->slug . '/');
        $seo = SeoHelper::generateTags($page, [
            'title' => "{$page->title} | SD International",
            'description' => "SD International is a premier manufacturer, supplier, and exporter of {$page->title}. Browse high-grade products, technical specifications, and request quotes.",
            'canonical' => $canonicalUrl,
        ]);

        $breadcrumbs = [
            'Home' => url('/'),
            $parentSection['title'] => url('/' . $parentSection['slug'] . '/'),
            $page->title => $canonicalUrl,
        ];
        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);

        // Fetch sibling country landing pages in the same family
        $familyPrefix = match($prefix) {
            'dyes' => 'dyes-supplier-in-',
            'pigments' => 'pigments-supplier-in-',
            'f-d-c-colours' => 'f-d-c-colours-supplier-in-',
            'naphthols-fast-bases-fast-salts' => 'naphthols-fast-bases-fast-salts-supplier-in-',
            'intermediates' => 'intermediates-supplier-in-',
            default => 'dyes-supplier-in-',
        };

        $siblings = Page::where('slug', 'like', $familyPrefix . '%')
            ->orderBy('title')
            ->get(['slug', 'title']);

        $countryName = ucwords(str_replace('-', ' ', str_replace($familyPrefix, '', $page->slug)));

        $siblingPages = [];
        foreach ($siblings as $sib) {
            $sibCountryName = ucwords(str_replace('-', ' ', str_replace($familyPrefix, '', $sib->slug)));
            $siblingPages[] = [
                'slug' => $sib->slug,
                'title' => $sib->title,
                'country_name' => $sibCountryName,
                'url' => '/' . $prefix . '/' . $sib->slug . '/',
                'is_current' => $sib->slug === $page->slug,
            ];
        }

        // Transform content for seamless viewing
        $content = (string) $page->content;

        // 1. Strip staging/live external hostnames & fix legacy contact emails
        $content = preg_replace('#https?://(?:moccasin-worm-620280\.hostingersite\.com|sdinternational\.com)#i', '', $content);
        $content = str_replace('info@sdinternational.net', 'info@sdinternational.com', $content);

        // 1b. Extract top intro content and active category sidebar for 2-column layout
        $introHtml = '';
        $sidebarData = [
            'category' => 'DYES',
            'category_url' => '/dyes',
            'items' => [
                ['title' => 'Vat Dyes', 'url' => '/vat-dyes'],
                ['title' => 'Solvent Dyes', 'url' => '/solvent-dyes'],
                ['title' => 'Metal Complex Solvent Dyes', 'url' => '/metal-complex-solvent-dyes'],
                ['title' => 'Disperse Dyes', 'url' => '/disperse-dyes'],
                ['title' => 'Direct Dyes', 'url' => '/direct-dyes'],
                ['title' => 'Basic Dyes', 'url' => '/basic-dyes'],
                ['title' => 'Cationic Dyes', 'url' => '/cationic-dyes'],
                ['title' => 'Acid Dyes', 'url' => '/acid-dyes'],
                ['title' => 'Reactive dyes', 'url' => '/reactive-dyes'],
            ]
        ];

        if ($prefix === 'pigments') {
            $sidebarData = [
                'category' => 'PIGMENTS',
                'category_url' => '/pigments',
                'items' => [
                    ['title' => 'Organic Pigments', 'url' => '/organic-pigments'],
                    ['title' => 'High Performance Pigments', 'url' => '/high-performance-pigments'],
                    ['title' => 'PU foam pigments', 'url' => '/pu-foam-pigments'],
                    ['title' => 'Fluorescent Pigments', 'url' => '/fluorescent-pigments'],
                ]
            ];
        }

        // Remove leading hidden Elementor popup section before the intro prose (handle with or without comment marker)
        $cleanTop = $content;
        if (preg_match('/<!-- \.pp-modal-popup -->/i', $content, $m, PREG_OFFSET_CAPTURE)) {
            $cleanTop = substr($content, $m[0][1] + strlen($m[0][0]));
        } elseif (preg_match('/<\/section>\s*(?:<!--[\s\S]*?-->)?\s*(?=(?:<p>\s*)?(?:Buy|Get|SD International))/i', $content, $m, PREG_OFFSET_CAPTURE)) {
            $cleanTop = substr($content, $m[0][1] + strlen($m[0][0]));
        }

        $posRange = stripos($cleanTop, '<h5>Products Range</h5>');
        if ($posRange !== false) {
            $rawIntro = trim(substr($cleanTop, 0, $posRange));
            // Clean malformed nested bold/heading tags and ensure clean paragraphs
            $rawIntro = preg_replace('/<(?:strong|b)>\s*<(?:b|strong)>\s*Features\s*<\/(?:b|strong)>\s*\??\s*<\/(?:strong|b)>/i', '<h5><strong>Features</strong></h5>', $rawIntro);
            $rawIntro = preg_replace('/<a[^>]*role=["\']button["\'][^>]*>\s*Click here\s*<\/a>/i', '', $rawIntro);
            if ($rawIntro !== '' && !preg_match('/<(?:p|ul|ol|div)\b/i', substr($rawIntro, 0, 120))) {
                $introHtml = wpautop($rawIntro);
            } else {
                $introHtml = $rawIntro;
            }
        }

        if (preg_match('/<ul[^>]*>(?=\s*<li[^>]*>\s*<a[^>]*>\s*<img)/is', $cleanTop, $swMatch, PREG_OFFSET_CAPTURE)) {
            $content = substr($cleanTop, $swMatch[0][1]);
        } else {
            // Outlier fallback (e.g. dyes-supplier-in-turkey without image swatch list): strip duplicate sidebar Products Range menu
            $content = $posRange !== false ? substr($cleanTop, $posRange) : $cleanTop;
            $content = preg_replace('/<h5>Products Range<\/h5>[\s\S]*?(?=<a\b[^>]*\/applications\/|<p>SD International is manufacturing|<h2>)/i', '', $content, 1);
        }

        // Preload product lookup table once per request
        static $productsBySlug = null;
        if ($productsBySlug === null) {
            $productsBySlug = Product::where('status', 'publish')->get(['id', 'slug', 'title'])->keyBy('slug');
        }
        $resolveProd = function (string $path) use ($productsBySlug): ?Product {
            $parts = explode('/', trim($path, '/'));
            $clean = trim(end($parts));
            return $productsBySlug->get($clean)
                ?? $productsBySlug->get($clean . '-dyes')
                ?? $productsBySlug->get(str_replace('-dyes', '', $clean));
        };

        // 2. Convert /product/... links and enrich product card titles with CAS numbers
        $content = preg_replace_callback('/<a\b[^>]*href=["\']\/product\/([^"\']+)["\'][^>]*>\s*<h2>([\s\S]*?)<\/h2>\s*<\/a>/i', function ($m) use ($resolveProd) {
            $prod = $resolveProd($m[1]);
            $parts = explode('/', trim($m[1], '/'));
            $targetSlug = $prod ? $prod->slug : trim(end($parts));
            $rawTitle = ($prod && !empty($prod->title)) ? $prod->title : trim(strip_tags($m[2]));
            $targetTitle = html_entity_decode($rawTitle, ENT_QUOTES, 'UTF-8');
            return '<a href="/' . $targetSlug . '/"><h2>' . e($targetTitle) . '</h2></a>';
        }, $content);

        // Also convert remaining /product/... links (e.g. image wrapper anchors)
        $content = preg_replace_callback('/href=["\']\/product\/([^"\']+)["\']/i', function ($m) use ($resolveProd) {
            $prod = $resolveProd($m[1]);
            $parts = explode('/', trim($m[1], '/'));
            $targetSlug = $prod ? $prod->slug : trim(end($parts));
            return 'href="/' . $targetSlug . '/"';
        }, $content);

        // 2b. On pigments/naphthols/intermediates cards where <h2> has no <a> wrapper, wrap <h2> using sibling card href & clean trailing &nbsp;
        $content = preg_replace_callback('/<li\b[^>]*>\s*(<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>[\s\S]*?<\/a>)\s*([\s\S]*?)<\/li>/i', function ($m) use ($resolveProd) {
            $imgAnchor = $m[1];
            $href = trim($m[2]);
            $rest = preg_replace('/(&nbsp;|\x{00a0}|\s)+$/u', '', $m[3]);
            // If <h2> is not yet wrapped inside <a>, wrap it and enrich title from DB if available
            if (preg_match('/^([^<]*?)\s*<h2>([\s\S]*?)<\/h2>\s*$/i', trim($rest), $hm)) {
                $catLabel = html_entity_decode(trim($hm[1]), ENT_QUOTES, 'UTF-8');
                $prod = $resolveProd($href);
                $rawTitle = ($prod && !empty($prod->title)) ? $prod->title : trim(strip_tags($hm[2]));
                $titleText = html_entity_decode($rawTitle, ENT_QUOTES, 'UTF-8');
                $wrappedTitle = '<a href="' . e($href) . '"><h2>' . e($titleText) . '</h2></a>';
                $rest = ($catLabel !== '' ? '<span class="country-prod-cat">' . e($catLabel) . '</span>' : '') . $wrappedTitle;
            } else {
                $rest = preg_replace('/^\s*([A-Za-z0-9\s&;,-]+?)\s*(?=<a\b[^>]*><h2>)/i', '<span class="country-prod-cat">$1</span>', trim($rest));
            }
            return '<li>' . $imgAnchor . $rest . '</li>';
        }, $content);

        // 3. Convert /product-category/... links to direct /{slug}/
        $content = preg_replace_callback('/href=["\']\/product-category\/([^"\']+)["\']/i', function ($m) {
            $parts = explode('/', trim($m[1], '/'));
            $catSlug = trim(end($parts));
            return 'href="/' . $catSlug . '/"';
        }, $content);

        // 4. Mark the products <ul> with class country-products-grid
        $content = preg_replace('/<ul>(?=\s*<li[^>]*>\s*<a[^>]*>\s*<img)/i', '<ul class="country-products-grid">', $content);

        // 5. Fallback category badge wrap (if any <li> wasn't caught above)
        $content = preg_replace('/(<\/a>)\s*([A-Za-z0-9\s&;,-]+?)\s*(<a[^>]*><h2>)/i', '$1<span class="country-prod-cat">$2</span>$3', $content);

        // 6. Format Industries / Applications section into 5-column responsive grid (attribute-order independent)
        $appPattern = '/<a\b[^>]*href=["\']\/applications\/([^"\/]+)\/?["\'][^>]*>\s*<img\b[^>]*src=["\']([^"\']+)["\'][^>]*>\s*<\/a>\s*<a\b(?=[^>]*\brole=["\']button["\'])[^>]*href=["\']\/applications\/\1\/?["\'][^>]*>\s*([\s\S]*?)\s*<\/a>/is';
        if (preg_match_all($appPattern, $content, $appMatches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
            $gridHtml = '<h2 class="country-section-title">Industries We Serve</h2>'
                . '<p class="country-section-sub">SD International is manufacturing and exporting world-class dyes and pigments in the leading industry sectors.</p>'
                . '<div class="country-industries-grid">';
            foreach ($appMatches as $am) {
                $appSlug = trim($am[1][0]);
                $appImg = trim($am[2][0]);
                $appTitle = html_entity_decode(trim(strip_tags($am[3][0])), ENT_QUOTES, 'UTF-8');
                $relAppImg = preg_replace('#^(?:https?://[^/]+)?/(?:wp-content/)?uploads/#i', '', $appImg);
                $relAppImg = ltrim($relAppImg, '/');
                $fallback = 'https://sdinternational.com/wp-content/uploads/' . $relAppImg;
                $cleanImg = file_exists(public_path('uploads/' . $relAppImg)) ? asset('uploads/' . $relAppImg) : $fallback;

                $gridHtml .= '<div class="country-industry-card">';
                $gridHtml .= '<a href="/applications/' . e($appSlug) . '/">';
                $gridHtml .= '<div class="country-industry-img"><img src="' . e($cleanImg) . '" onerror="this.onerror=null;this.src=\'' . e($fallback) . '\';" alt="' . e($appTitle) . '"></div>';
                $gridHtml .= '<div class="country-industry-btn">' . e($appTitle) . '</div>';
                $gridHtml .= '</a></div>';
            }
            $gridHtml .= '</div>';

            $firstPos = $appMatches[0][0][1];
            $lastMatch = end($appMatches);
            $lastPos = $lastMatch[0][1] + strlen($lastMatch[0][0]);

            // Remove stray unstyled "SD International is manufacturing..." subtitle right before the grid
            $beforeGrid = substr($content, 0, $firstPos);
            $beforeGrid = preg_replace('/(?:<p>)?\s*SD International is manufacturing and exporting world-class dyes and pigments in the leading industry sectors\s*(?:<\/p>)?\s*$/i', '', $beforeGrid);
            $content = $beforeGrid . $gridHtml . substr($content, $lastPos);
        }

        // 7. Format World Map and Export Destinations side-by-side section (handles <p>-wrapped and unwrapped variants)
        $mapPattern = '/(?:<h2[^>]*>Exporter of best quality[^<]*<\/h2>\s*)?(?:<p>)?[^<]*?destinations including India[^<\r\n]*?(?:<\/p>)?([\s\S]*?)(<img[^>]*?world_map\.png[^>]*?>)/is';
        if (str_contains($content, 'world_map.png') && preg_match($mapPattern, $content, $mapMatch)) {
            $linksHtml = trim($mapMatch[1]);
            // Fix spaces/typos in destination URLs (e.g. "south korea/", "vietnam /", "conakry /")
            $linksHtml = preg_replace_callback('/href=["\']([^"\']+)["\']/i', function ($lm) {
                $href = str_replace(' ', '-', trim(str_replace(' /', '/', $lm[1])));
                return 'href="' . e($href) . '"';
            }, $linksHtml);
            $linksHtml = preg_replace('/href="\/(?:dyes\/)?dyes-supplier-in-([^"\/]+)\/?"/i', 'href="/dyes/dyes-supplier-in-$1/"', $linksHtml);

            $mapSrc = file_exists(public_path('uploads/2020/07/world_map.png'))
                ? asset('uploads/2020/07/world_map.png')
                : 'https://sdinternational.com/wp-content/uploads/2020/07/world_map.png';

            $destRow = '<div class="country-destinations-row">' .
                       '  <div class="country-destinations-col">' .
                       '    <h3 class="country-destinations-heading">Exporter of best quality Dyes, Pigments and Chemical Auxiliaries’ products:</h3>' .
                       '    <p class="country-destinations-sub">SD International offers product categories to companies in the sector of plastics, paints, printing inks, textiles, wood, and paper mills across markets to several destinations worldwide:</p>' .
                       '    <div class="country-destinations-links">' . $linksHtml . '</div>' .
                       '  </div>' .
                       '  <div class="country-destinations-map">' .
                       '    <img src="' . e($mapSrc) . '" onerror="this.onerror=null;this.src=\'https://sdinternational.com/wp-content/uploads/2020/07/world_map.png\';" alt="SD International Global Export Presence">' .
                       '  </div>' .
                       '</div>';

            $content = str_replace($mapMatch[0], $destRow, $content);
        }

        // 7b. Strip middle hidden Elementor modal popup (<section>...<!-- .pp-modal-popup -->), inline <style>, and format CTA row cleanly
        $content = preg_replace('/<style>\s*\.elementor-589\d+[\s\S]*?<\/style>/i', '', $content);
        $content = preg_replace('/<section\b[^>]*>[\s\S]*?<!-- \.pp-modal-popup -->/i', '', $content);
        $content = preg_replace(
            '/\bGet\s+(?:Latest\s+Price|Best\s+Quote)\s*(?=<a\b[^>]*href=["\']tel:)/i',
            '<button type="button" class="btn-get-quote country-inline-quote-btn" onclick="openCountryQuoteModal()">Get Latest Price</button> ',
            $content
        );
        $content = preg_replace(
            '/(<button[^>]*country-inline-quote-btn[\s\S]*?<\/button>\s*<a[^>]*href=["\']tel:[^>]*>[\s\S]*?<\/a>\s*<a[^>]*href=["\']https?:\/\/wa\.link[^>]*>[\s\S]*?<\/a>)/i',
            '<div class="country-cta-bar">$1</div>',
            $content
        );

        // 7c. Wrap Additional Information table & Note section cleanly
        $content = preg_replace(
            '/(<h2>\s*SD International Additional Information:\s*<\/h2>\s*)(<table>[\s\S]*?<\/table>)/i',
            '$1<div class="country-info-table-wrap">$2</div>',
            $content
        );
        $content = preg_replace(
            '/(<h2>\s*Note:\s*<\/h2>)([\s\S]*?)(?=<img[^>]*shutterstock|<h4[^>]*>We’d love|<h4[^>]*>We\'d love|<form|$)/i',
            '<div class="country-note-box">$1<div class="country-note-body">$2</div></div>',
            $content
        );

        // Trim truncated incomplete trailing HTML tags (e.g. pigments-supplier-in-bangladesh WP SQL truncation)
        $content = preg_replace('/<a\b[^>]*href=["\']\/applications\/[^"\']*["\'][^>]*>\s*<img\b[^>]*$/i', '', $content);

        // 7d. Replace bottom unstyled CF7 form & raw image with styled 2-column enquiry card
        $csrfField = '<input type="hidden" name="_token" value="' . csrf_token() . '">';
        $bottomContactPattern = '/(<img\b[^>]*shutterstock[^>]*>)\s*<h4[^>]*>We(?:’|\'|&#8217;)d love to hear from you<\/h4>\s*(?:<p>)?\s*Fill out the form[^<]*(?:<\/p>)?(?:\s*<form\b[\s\S]*?<\/form>)?/i';
        $bottomContactReplacement = '<div class="country-bottom-contact-grid">'
            . '<div class="country-bottom-contact-img">$1</div>'
            . '<div class="country-bottom-contact-card">'
            . '<h4>We’d love to hear from you</h4>'
            . '<p class="country-bottom-contact-sub">Fill out the form and we’ll be in touch as soon as possible.</p>'
            . '<form action="' . e(route('inquiries.store')) . '" method="POST" class="country-inline-inquiry-form">'
            . $csrfField
            . '<input type="hidden" name="inquiry_type" value="quote">'
            . '<input type="hidden" name="source" value="' . e($page->title) . '">'
            . '<div class="country-form-row">'
            . '<input type="text" name="name" class="form-control" placeholder="Name" required>'
            . '<input type="email" name="email" class="form-control" placeholder="Email" required>'
            . '</div>'
            . '<div class="country-form-row">'
            . '<input type="tel" name="phone" class="form-control" placeholder="Phone No">'
            . '<input type="text" name="country" class="form-control" placeholder="Country" value="' . e($countryName) . '">'
            . '</div>'
            . '<div class="country-form-row">'
            . '<input type="text" name="city" class="form-control" placeholder="City">'
            . '<input type="text" name="company" class="form-control" placeholder="Company Name">'
            . '</div>'
            . '<div class="mb-3"><textarea name="message" class="form-control" rows="3" placeholder="Whether you have a question about Color, Pricing, Custom color, or anything else, our team is ready to answer all your questions"></textarea></div>'
            . '<button type="submit" class="btn-get-quote">Send Inquiry</button>'
            . '</form></div></div>';
        $content = preg_replace($bottomContactPattern, $bottomContactReplacement, $content);

        // 8. Ensure all <img> tags resolve locally with clean attributes and fallback
        $content = $this->rewriteContentImages($content);

        $renderedContent = $content;

        return view('pages.country_landing', compact(
            'page',
            'countryName',
            'renderedContent',
            'introHtml',
            'sidebarData',
            'parentSection',
            'siblingPages',
            'seo',
            'breadcrumbs',
            'breadcrumbSchema'
        ));
    }

    /**
     * Rewrite embedded <img> tags to use verified local /uploads/ assets when present with clean fallback attributes.
     */
    private function rewriteContentImages(string $html): string
    {
        $placeholderFallback = asset('uploads/woocommerce-placeholder-120x120.png');

        return preg_replace_callback('/<img\b([^>]*)>/i', function ($m) use ($placeholderFallback) {
            $rawAttrs = preg_replace('/\s*\/\s*$/', '', $m[1]);
            $cleanAttrs = preg_replace('/\s*\b(?:onerror|srcset|sizes)\s*=\s*(?:"[^"]*"|\'[^\']*\')/i', '', $rawAttrs);

            if (!preg_match('/\bsrc\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $cleanAttrs, $sm)) {
                return '<img ' . trim($cleanAttrs) . '>';
            }

            $src = $sm[1] !== '' ? $sm[1] : ($sm[2] ?? '');
            $cleanAttrs = trim(preg_replace('/\s*\bsrc\s*=\s*(?:"[^"]*"|\'[^\']*\')/i', '', $cleanAttrs));

            if (preg_match('#(?:wp-content/)?uploads/(.+?)(?:\?.*)?$#i', $src, $um)) {
                $relPath = ltrim($um[1], '/');
                $liveUrl = 'https://sdinternational.com/wp-content/uploads/' . $relPath;
                $unsuffixedRel = preg_replace('/-\d+x\d+(?=\.[a-z]+$)/i', '', $relPath);
                if (file_exists(public_path('uploads/' . $relPath))) {
                    $finalSrc = asset('uploads/' . $relPath);
                } elseif ($unsuffixedRel !== $relPath && file_exists(public_path('uploads/' . $unsuffixedRel))) {
                    $finalSrc = asset('uploads/' . $unsuffixedRel);
                } else {
                    $finalSrc = $liveUrl;
                }
            } else {
                $finalSrc = $src;
                $liveUrl = preg_match('#^https?://#i', $src) ? $src : ('https://sdinternational.com/' . ltrim($src, '/'));
            }

            $fallback = ($finalSrc === $liveUrl || str_contains($finalSrc, '/uploads/missing/')) ? $placeholderFallback : $liveUrl;

            return '<img ' . $cleanAttrs . ' src="' . $finalSrc . '" onerror="this.onerror=null; this.src=\'' . $fallback . '\';">';
        }, $html);
    }
}
