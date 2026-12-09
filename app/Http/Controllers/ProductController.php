<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ProductMetadataExtractor;
use App\Services\SeoHelper;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'publish')->with('categories');

        $search = $request->input('s') ?? $request->input('search') ?? $request->input('q');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('cas_number', 'like', "%{$search}%")
                  ->orWhere('ci_number', 'like', "%{$search}%")
                  ->orWhere('relative_name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $query->whereHas('categories', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        $products = $query->paginate(24)->withQueryString();

        $categories = Category::getSidebarCategories();

        $seo = [
            'site_name' => 'SD International',
            'title' => 'Products Catalog | Dyes, Pigments, Intermediates | SD International',
            'description' => 'Explore our complete catalog of industrial Dyes, Pigments, Food Colours, Naphthols, Fast Bases and chemical intermediates manufactured by SD International.',
            'canonical' => url('/products/'),
            'og_image' => 'https://sdinternational.com/wp-content/uploads/2020/07/logo.png',
            'og_type' => 'website',
            'robots' => 'index,follow',
            'url' => url()->current(),
        ];

        return view('products.index', compact('products', 'categories', 'seo'));
    }

    public function searchApi(Request $request)
    {
        $term = trim($request->input('q') ?? $request->input('s') ?? '');
        if (strlen($term) < 2) {
            return response()->json([]);
        }

        $products = Product::where('status', 'publish')
            ->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('cas_number', 'like', "%{$term}%")
                  ->orWhere('ci_number', 'like', "%{$term}%")
                  ->orWhere('relative_name', 'like', "%{$term}%");
            })
            ->with('categories')
            ->take(8)
            ->get();

        $results = $products->map(function ($p) {
            $cat = $p->categories->first();
            return [
                'id' => $p->id,
                'title' => $p->title,
                'slug' => $p->slug,
                'url' => slash_url($p->slug),
                'cas_number' => $p->cas_number,
                'ci_number' => $p->ci_number,
                'category' => $cat ? $cat->name : null,
                'image_url' => $p->image_url ?: asset('uploads/2020/07/logo.png'),
            ];
        });

        return response()->json($results);
    }

    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'publish')
            ->with(['categories.parent', 'seo'])
            ->firstOrFail();

        $cleanProductTitle = html_entity_decode($product->title, ENT_QUOTES, 'UTF-8');
        $seo = SeoHelper::generateTags($product, [
            'title' => "{$cleanProductTitle} | CAS no {$product->cas_number} manufacturer, exporter, supplier in Mumbai- India",
            'description' => $product->short_description ?: "Buy high purity {$cleanProductTitle} from SD International - leading manufacturer, supplier and exporter in India.",
            'canonical' => url('/' . $product->slug . '/'),
            'og_image' => $product->thumbnail_url,
            'og_type' => 'product',
        ]);

        // Choose most specific non-SEO category (prefer child category like Basic Dyes over parent Dyes)
        $cleanCats = $product->categories->filter(function ($cat) {
            return !preg_match('/(Manufacturer|Exporter|Supplier|In )/i', $cat->name);
        });
        $primaryCat = $cleanCats->first(fn ($cat) => !empty($cat->parent_id) && $cat->parent_id > 0)
            ?? $cleanCats->first()
            ?? $product->categories->first();

        // Breadcrumbs with full category hierarchy (Home / Dyes / Basic Dyes / Product)
        $breadcrumbs = [
            'Home' => url('/'),
        ];
        if ($primaryCat) {
            $catAncestors = [];
            $c = $primaryCat->parent;
            while ($c) {
                $catAncestors[] = $c;
                $c = $c->parent;
            }
            foreach (array_reverse($catAncestors) as $anc) {
                $breadcrumbs[$anc->name] = url('/' . $anc->slug . '/');
            }
            $breadcrumbs[$primaryCat->name] = url('/' . $primaryCat->slug . '/');
        }
        $breadcrumbs[$cleanProductTitle] = url('/' . $product->slug . '/');

        $breadcrumbSchema = SeoHelper::breadcrumbSchema($breadcrumbs);
        $productSchema = SeoHelper::productSchema($product);

        // Related products (12 items = 2 rows of 6 matching live WooCommerce/Elementor template 2712 1:1)
        $relatedProducts = collect();
        $wpRelatedMapPath = database_path('data/wp_related_products.json');
        $wpRelatedLabels = [];

        if ($product->wp_id && file_exists($wpRelatedMapPath)) {
            static $wpRelatedData = null;
            if ($wpRelatedData === null) {
                $wpRelatedData = json_decode(file_get_contents($wpRelatedMapPath), true) ?: [];
            }
            $wpRelatedIds = $wpRelatedData['related'][(string) $product->wp_id] ?? [];
            $wpRelatedLabels = $wpRelatedData['labels'] ?? [];

            if (!empty($wpRelatedIds)) {
                $fetched = Product::with('categories')
                    ->whereIn('wp_id', $wpRelatedIds)
                    ->where('status', 'publish')
                    ->get()
                    ->keyBy('wp_id');

                $relatedProducts = collect($wpRelatedIds)
                    ->map(fn ($wpId) => $fetched->get($wpId))
                    ->filter()
                    ->values();
            }
        }

        // Fallback for newly created admin products not in WP snapshot
        if ($relatedProducts->isEmpty() && $primaryCat) {
            $relatedProducts = $primaryCat->products()
                ->with('categories')
                ->where('products.id', '!=', $product->id)
                ->where('products.status', 'publish')
                ->orderByDesc('wp_id')
                ->take(12)
                ->get();
        }
        if ($relatedProducts->count() < 12) {
            $excludeIds = $relatedProducts->pluck('id')->push($product->id)->all();
            $extra = Product::with('categories')
                ->whereNotIn('id', $excludeIds)
                ->where('status', 'publish')
                ->orderByDesc('wp_id')
                ->take(12 - $relatedProducts->count())
                ->get();
            $relatedProducts = $relatedProducts->concat($extra);
        }

        // Attach exact category subtitle label matching live site
        foreach ($relatedProducts as $rel) {
            $label = $wpRelatedLabels[(string) $rel->wp_id] ?? null;
            if (!$label || str_contains($label, 'Manufacturers') || str_contains($label, 'Suppliers') || str_contains($label, 'Exporters')) {
                $label = $rel->primary_category?->name ?? 'Dyes & Chemicals';
            }
            $rel->setAttribute('related_cat_label', $label);
        }

        // Process rich product content & generate dynamic TOC items
        [$renderedContent, $tocItems] = $this->prepareProductContent($product);

        $allCategories = Category::getSidebarCategories();

        return view('products.show', compact(
            'product',
            'primaryCat',
            'seo',
            'breadcrumbs',
            'breadcrumbSchema',
            'productSchema',
            'relatedProducts',
            'renderedContent',
            'tocItems',
            'allCategories'
        ));
    }

    /**
     * Printable Technical Data Sheet (TDS) PDF view matching standardized Excel TDS layout.
     */
    public function tds(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'publish')
            ->with(['categories.parent'])
            ->firstOrFail();

        $cleanCats = $product->categories->filter(fn ($cat) => !preg_match('/(Manufacturer|Exporter|Supplier|In )/i', $cat->name));
        $primaryCat = $cleanCats->first(fn ($cat) => !empty($cat->parent_id) && $cat->parent_id > 0)
            ?? $cleanCats->first()
            ?? $product->categories->first();

        $tds = $this->buildTdsData($product, $primaryCat);

        return view('products.tds', compact('product', 'primaryCat', 'tds'));
    }

    /**
     * Build the standardized 17-row Technical Data Sheet payload from product attributes and content.
     */
    private function buildTdsData(Product $product, $primaryCat): array
    {
        $attrs = is_array($product->attributes_json) ? $product->attributes_json : [];
        $meta = ProductMetadataExtractor::extract($product);

        $cleanTitle = trim(preg_replace('/\s*\|.*$/', '', html_entity_decode($product->title, ENT_QUOTES, 'UTF-8')));
        $attrName = ProductMetadataExtractor::attrValue($attrs, 'product-name');
        $displayName = $attrName ?: $cleanTitle;

        $synonymsRaw = $meta['relative_name'];
        $synonymsList = array_values(array_filter(array_map('trim', preg_split('/\s*[,|;\/]\s*/', $synonymsRaw)), fn ($s) => !ProductMetadataExtractor::isMissing($s, false)));
        $tradeNameParts = array_unique(array_merge([$displayName], $synonymsList));
        $productTradeName = implode(' / ', $tradeNameParts);

        $headerTitle = 'TECHNICAL DATA SHEET – ' . mb_strtoupper($displayName . (!empty($synonymsList[0]) ? ' (' . $synonymsList[0] . ')' : ''), 'UTF-8');

        // Colour Index formatting (e.g. "C.I. Vat Blue 1; C.I. 73000")
        $ciRaw = $meta['ci_number'];
        $shortCiName = preg_replace('/\s+(?:Dyes|Pigments|Colours|Colors|Fast Colour Bases|Fast Colour Salts|Intermediates)$/i', '', $cleanTitle);
        if ($ciRaw !== '') {
            if (stripos($ciRaw, $shortCiName) !== false || stripos($shortCiName, $ciRaw) !== false) {
                $colourIndex = str_contains(strtoupper($ciRaw), 'C.I.') ? $ciRaw : 'C.I. ' . $ciRaw;
            } else {
                $ciNumberFormatted = str_contains(strtoupper($ciRaw), 'C.I.') ? $ciRaw : 'C.I. ' . $ciRaw;
                $colourIndex = "C.I. {$shortCiName}; {$ciNumberFormatted}";
            }
        } else {
            $colourIndex = "C.I. {$shortCiName}";
        }

        $casNumber = $meta['cas_number'] ?: 'N/A';
        $molecularFormula = $meta['molecular_formula'] ?: 'N/A';

        $mwRaw = $meta['molecular_weight'];
        if ($mwRaw !== '' && !preg_match('/g\/mol/i', $mwRaw)) {
            $molecularWeight = $mwRaw . ' g/mol';
        } else {
            $molecularWeight = $mwRaw ?: 'N/A';
        }

        $plainContent = html_entity_decode(strip_tags(preg_replace('/<table[\s\S]*?<\/table>/i', ' ', $product->content ?? '')), ENT_QUOTES, 'UTF-8');
        $plainShort = html_entity_decode(strip_tags($product->short_description ?? ''), ENT_QUOTES, 'UTF-8');

        // Extract pH value from metadata or content
        $phValue = $meta['ph_value'];
        if ($phValue === '' && preg_match('/\bpH(?:\s+value)?\s*(?:is|of|:)?\s*([0-9]+(?:\.[0-9]+)?(?:\s*[-–to]+\s*[0-9]+(?:\.[0-9]+)?)?)/i', $plainContent, $phm)) {
            $phValue = trim($phm[1]);
        }
        if ($phValue === '') {
            $phValue = '6.0–8.0 (grade / solution dependent)';
        }

        $chemicalClass = $meta['chemical_class'] ?: ($primaryCat ? $primaryCat->name : 'Industrial Dye / Colorant');

        // Extract Properties & Applications blocks from content (excluding embedded HTML tables)
        $propText = '';
        $appItems = [];
        if (preg_match('/<(h[2-6])[^>]*>[^<]*propert[^<]*<\/\1>([\s\S]*?)(?=<h[2-6]\b|$)/i', $product->content ?? '', $pm)) {
            $propCleanHtml = preg_replace('/<table[\s\S]*?<\/table>/i', ' ', $pm[2]);
            $propText = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($propCleanHtml), ENT_QUOTES, 'UTF-8')));
        }
        if (preg_match('/<(h[2-6])[^>]*>[^<]*applicat[^<]*<\/\1>([\s\S]*?)(?=<h[2-6]\b|$)/i', $product->content ?? '', $am)) {
            $appRaw = preg_replace('/<table[\s\S]*?<\/table>/i', ' ', $am[2]);
            $chunks = preg_split('/(?:<\/?(?:p|li|ul|ol)[^>]*>|<br\s*\/?>|\r?\n)+/i', $appRaw);
            foreach ($chunks as $ch) {
                $ch = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($ch), ENT_QUOTES, 'UTF-8')));
                if ($ch !== '' && !str_ends_with($ch, ':')) {
                    $appItems[] = $ch;
                }
            }
        }

        $appearance = $meta['physical_appearance'];
        if ($appearance === '' && preg_match('/appearance\s+is\s+([^.;\n]+?)(?=\s+\b(?:it is|soluble|insoluble|easily|add|with)\b|[.;\n]|$)/i', $propText . ' ' . $plainShort, $apm)) {
            $appearance = trim($apm[1]);
        }
        if ($appearance !== '') {
            $appearance = ucfirst($appearance);
            if (!preg_match('/\b(?:powder|granules|liquid|paste|flake|crystal|solid|solution)\b/i', $appearance)) {
                $appearance .= ' powder or granules';
            }
        } else {
            $appearance = 'Powder or granules (grade dependent)';
        }

        $shade = '';
        if (preg_match('/([^.;\n]{3,90}\bshade\b[^.;\n]{0,40})/i', $propText . ' ' . $plainShort, $shm)) {
            $shade = ucfirst(trim($shm[1])) . '; compare with agreed standard';
        } else {
            $shade = $shortCiName . ' standard shade; compare with agreed standard';
        }

        $solubility = $meta['solubility'];
        if ($solubility !== '' && strcasecmp($solubility, 'insoluble') === 0) {
            $solubility = 'Insoluble in water (soluble in organic solvents)';
        } elseif ($solubility !== '') {
            $solubility = ucfirst($solubility);
        }
        if ($solubility === '' && $propText !== '') {
            $solSentences = [];
            foreach (preg_split('/(?<=[.!?])\s+/', $propText) as $sent) {
                if (preg_match('/\b(?:soluble|insoluble|dissolv)\b/i', $sent)) {
                    $solSentences[] = trim($sent);
                }
            }
            if (!empty($solSentences)) {
                $solubility = implode(' ', $solSentences);
            }
        }
        if ($solubility === '') {
            $solubility = 'Grade dependent (refer batch specifications / COA)';
        }

        $mainApp = $appItems[0] ?? (ProductMetadataExtractor::attrValue($attrs, 'end-use') ?: ($primaryCat ? $primaryCat->name . ' industrial coloration and dyeing applications' : 'Industrial coloration applications'));
        $otherApps = count($appItems) > 1
            ? implode(' ', array_slice($appItems, 1))
            : 'Other applications may be suitable subject to process and shade trials';
        $otherAppLabel = ($primaryCat && preg_match('/Vat|Direct|Reactive/i', $primaryCat->name))
            ? 'Other Cellulosic Uses'
            : 'Other Uses / Applications';

        return [
            'header_title' => $headerTitle,
            'rows' => [
                ['label' => 'Product / Trade Name', 'value' => $productTradeName, 'highlight' => false],
                ['label' => 'Colour Index', 'value' => $colourIndex, 'highlight' => false],
                ['label' => 'CAS Number', 'value' => $casNumber, 'highlight' => false],
                ['label' => 'Molecular Formula', 'value' => $molecularFormula, 'highlight' => false],
                ['label' => 'pH Value', 'value' => $phValue, 'highlight' => false],
                ['label' => 'Molecular Weight', 'value' => $molecularWeight, 'highlight' => false],
                ['label' => 'Chemical Class', 'value' => $chemicalClass, 'highlight' => false],
                ['label' => 'Appearance', 'value' => $appearance, 'highlight' => false],
                ['label' => 'Shade', 'value' => $shade, 'highlight' => false],
                ['label' => 'Solubility', 'value' => $solubility, 'highlight' => false],
                ['label' => 'Typical Strength', 'value' => 'Minimum 98%', 'highlight' => false],
                ['label' => 'Main Application', 'value' => $mainApp, 'highlight' => false],
                ['label' => $otherAppLabel, 'value' => $otherApps, 'highlight' => false],
                ['label' => 'Packaging', 'value' => '20-25 kg bags, drums or box', 'highlight' => false],
                ['label' => 'Storage', 'value' => 'Keep tightly closed in a cool, dry, well-ventilated place; protect from moisture and contamination', 'highlight' => false],
                ['label' => 'Handling', 'value' => 'Avoid dust formation and inhalation; use suitable gloves, eye protection and dust control. Follow supplier SDS.', 'highlight' => false],
                ['label' => 'Important Note', 'value' => 'Values are indicative data, not a guaranteed specification. Obtain current TDS, SDS and batch COA.', 'highlight' => true],
            ],
        ];
    }

    /**
     * Transform stored WordPress product content into styled HTML matching Elementor template 2712
     * with gold CTA callout banner, functional Download PDF button, Enquiry triggers, and TOC anchors.
     */
    private function prepareProductContent(Product $product): array
    {
        $raw = trim($product->content ?? '');
        $cleanName = trim(preg_replace('/\s*\|.*$/', '', $product->title));
        $tdsUrl = route('products.tds', $product->slug);

        $pdfButtonHtml = '<a href="' . e($tdsUrl) . '" target="_blank" rel="noopener" class="sd-download-pdf-btn" title="Download Technical Data Sheet (PDF)">'
            . '<img src="' . asset('uploads/2020/09/download.jpg') . '" alt="Download PDF" width="170" height="52" onerror="this.onerror=null;this.src=\'https://sdinternational.com/wp-content/uploads/2020/09/download.jpg\';">'
            . '</a>';

        $whatsappMessage = 'Hello SD International, I would like more detailed information about ' . html_entity_decode($product->title, ENT_QUOTES, 'UTF-8') . '.';
        $whatsappUrl = 'https://wa.me/919920669561?text=' . rawurlencode($whatsappMessage);
        $goldBannerHtml = '<a href="' . e($whatsappUrl) . '" target="_blank" rel="noopener noreferrer" class="product-gold-cta-banner">'
            . 'For more detailed information about ' . e($product->title) . ' chemical, its chemical composition, physical properties, uses and applications or your exact chemical needs, call us at +91 99206 69561 contact SD International.'
            . '</a>';

        if ($raw === '') {
            $attrs = is_array($product->attributes_json) ? $product->attributes_json : [];
            $synonym = $attrs['commercial-name']['value'] ?? ($product->relative_name ?: $cleanName);
            $catLabel = $product->categories->first()?->name ?? 'Dyes & Chemicals';
            $raw = "<h2>{$cleanName}</h2>\n"
                . "<p>{$cleanName} belongs to the category of {$catLabel}"
                . ($product->cas_number ? " having CAS number {$product->cas_number}." : ".")
                . ($synonym ? " The synonym of {$cleanName} is {$synonym}." : "")
                . ($product->molecular_weight ? " The molecular weight of {$cleanName} is {$product->molecular_weight} g/mol" : "")
                . ($product->molecular_formula ? " and the molecular formula is {$product->molecular_formula}." : ".")
                . ($product->ci_number ? " The colour index number is {$product->ci_number}." : "")
                . ($product->physical_appearance ? " The physical appearance of {$cleanName} is {$product->physical_appearance}." : "")
                . "</p>\n"
                . "<h3>{$cleanName} Latest Price</h3>\n"
                . "<table><tbody><tr><td>{$cleanName} latest price:</td><td>NA*</td></tr></tbody></table>\n"
                . "<p><strong><em>*Prices shown above are provisional prices and may change due to different market conditions for latest prices please Contact Us at +91 99206 69561 or send enquiry through the Enquiry Form to get the final price within hours.</em></strong></p>\n"
                . "<h4>Specifications of {$cleanName}</h4>\n"
                . "<p>{$cleanName} Technical Parameters / Specifications, please {$pdfButtonHtml}</p>\n"
                . "<p><em><strong>Note: Looking for something specific? Customisation is also available with above products. Please specify in the Enquire now page.</strong></em></p>\n";
        } else {
            // Replace legacy download.jpg image with functional Download PDF button
            $raw = preg_replace('/<img[^>]+download\.jpg[^>]*>/i', $pdfButtonHtml, $raw);

            // Convert bare text lines and raw markup into proper paragraphs using wpautop
            $raw = wpautop($raw);
        }

        // Convert Properties & Applications prose blocks into bullet lists on all product pages
        $raw = $this->formatPropertiesAndApplicationsAsLists($raw);

        // Inject Gold Gradient CTA banner right before the "Latest Price" heading (matching live Elementor 11806)
        if (preg_match('/<h[2-4][^>]*>[^<]*Latest Price[^<]*<\/h[2-4]>/i', $raw)) {
            $raw = preg_replace(
                '/(<h[2-4][^>]*>[^<]*Latest Price[^<]*<\/h[2-4]>)/i',
                $goldBannerHtml . "\n$1",
                $raw,
                1
            );
        } else {
            // Otherwise inject after first paragraph
            $raw = preg_replace('/(<\/p>)/i', "$1\n" . $goldBannerHtml, $raw, 1);
        }

        // Make "Enquiry Form" and "Enquire now page" clickable modal triggers
        $escapedTitle = addslashes($product->title);
        $escapedSlug = addslashes($product->slug);
        $raw = preg_replace(
            '/\b(Enquiry Form|Enquire now page)\b/i',
            '<a href="javascript:void(0)" class="inline-enquiry-link" onclick="openProductQuoteModal(\'' . $escapedTitle . '\', \'' . $escapedSlug . '\')">$1</a>',
            $raw
        );

        // Attach anchor IDs to all h2/h3/h4/h5/h6 headings and build Table of Contents array
        $tocItems = [];
        $idx = 0;
        $raw = preg_replace_callback('/<(h[2-6])([^>]*)>([\s\S]*?)<\/\1>/i', function ($m) use (&$tocItems, &$idx) {
            $tag = $m[1];
            $attrs = $m[2];
            $inner = trim(preg_replace('/\s+/', ' ', strip_tags($m[3])));
            $anchorId = 'toc-heading-' . $idx++;
            if ($inner !== '') {
                $tocItems[] = [
                    'id' => $anchorId,
                    'label' => html_entity_decode($inner, ENT_QUOTES, 'UTF-8'),
                ];
            }
            return "<{$tag} id=\"{$anchorId}\"{$attrs}>{$m[3]}</{$tag}>";
        }, $raw);

        return [$raw, $tocItems];
    }

    /**
     * Format Properties and Applications sections as HTML unordered bullet lists (<ul><li>...</li></ul>)
     * across all product pages while preserving existing lists, tables, and abbreviations.
     */
    private function formatPropertiesAndApplicationsAsLists(string $html): string
    {
        return preg_replace_callback(
            '/(<(h[2-6])[^>]*>([\s\S]*?)<\/\2>)([\s\S]*?)(?=<h[2-6]\b|$)/i',
            function ($m) {
                $headingHtml = $m[1];
                $headingText = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($m[3], ENT_QUOTES, 'UTF-8'))));
                $body = $m[4];

                if (!preg_match('/\b(?:properties|applications?)\b/i', $headingText)) {
                    return $m[0];
                }

                // Preserve sections that already contain structured lists, tables, or empty bodies
                if (trim($body) === '' || preg_match('/<(?:ul|ol|table)\b/i', $body)) {
                    return $m[0];
                }

                $items = $this->splitSectionIntoBulletItems($body);
                if (empty($items)) {
                    return $m[0];
                }

                $listHtml = "\n<ul>\n";
                foreach ($items as $item) {
                    $listHtml .= '<li>' . $item . "</li>\n";
                }
                $listHtml .= "</ul>\n";

                return $headingHtml . $listHtml;
            },
            $html
        );
    }

    /**
     * Split prose paragraphs / <br>-separated lines into clean bullet list items.
     * Handles both newline-separated lines and inline multi-sentence prose without breaking abbreviations.
     */
    private function splitSectionIntoBulletItems(string $body): array
    {
        $chunks = preg_split('/(?:<\/?p[^>]*>|<br\s*\/?>|\r?\n)+/i', $body);
        $items = [];

        $abbrPattern = '/\b(C\.I|e\.g|i\.e|approx|conc|deg|min|max|wt|vol|sp|gr|No|Dr|St|Ltd|Inc|U\.S|U\.K|vs)\./i';

        foreach ($chunks as $chunk) {
            $chunk = trim(preg_replace('/\s+/u', ' ', $chunk));
            $plainCheck = trim(str_replace("\xc2\xa0", '', strip_tags(html_entity_decode($chunk, ENT_QUOTES, 'UTF-8'))));
            if ($plainCheck === '') {
                continue;
            }

            // Temporarily mask dots in common abbreviations and decimal numbers
            $masked = preg_replace_callback($abbrPattern, fn ($am) => str_replace('.', '__DOT__', $am[0]), $chunk);
            $masked = preg_replace('/(?<=\d)\.(?=\d)/', '__DOT__', $masked);

            // Normalize missing spaces after sentence-ending periods (e.g. "1.for" or "5-7.For") while preserving "."
            $masked = preg_replace('/(?<=\d)\.\s*for\b/', '. For', $masked);
            $masked = preg_replace('/(?<=[a-z0-9\)])\.(?=[A-Z][a-z])/', '. ', $masked);

            // Split on sentence boundaries before capital letters
            $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z])/', $masked);

            foreach ($sentences as $sentence) {
                $sentence = str_replace('__DOT__', '.', trim($sentence));
                $sentencePlain = trim(str_replace("\xc2\xa0", '', strip_tags(html_entity_decode($sentence, ENT_QUOTES, 'UTF-8'))));
                if ($sentencePlain !== '') {
                    $items[] = $sentence;
                }
            }
        }

        return $items;
    }
}
