<?php

use App\Models\HeroSlide;
use App\Models\HomeSection;
use App\Models\Industry;
use App\Models\NavigationItem;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('navigation_items')) {
            Schema::create('navigation_items', function (Blueprint $table) {
                $table->id();
                $table->string('location', 40)->index();
                $table->unsignedBigInteger('parent_id')->nullable()->index();
                $table->string('label');
                $table->string('url')->default('#');
                $table->string('target', 20)->default('_self');
                $table->string('icon_class', 100)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hero_slides')) {
            Schema::create('hero_slides', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->string('button_text')->nullable();
                $table->string('link_url')->nullable();
                $table->string('image_url');
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('home_sections')) {
            Schema::create('home_sections', function (Blueprint $table) {
                $table->id();
                $table->string('section_key', 60)->unique();
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->longText('content')->nullable();
                $table->string('image_url')->nullable();
                $table->string('button_text')->nullable();
                $table->string('button_url')->nullable();
                $table->json('extra_json')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('industries')) {
            Schema::create('industries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('url');
                $table->string('image_url')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('image_url');
            }
            if (!Schema::hasColumn('categories', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_active');
            }
            if (!Schema::hasColumn('categories', 'show_in_menu')) {
                $table->boolean('show_in_menu')->default(true)->after('sort_order');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('status');
            }
            if (!Schema::hasColumn('products', 'show_toc')) {
                $table->boolean('show_toc')->default(true)->after('sort_order');
            }
            if (!Schema::hasColumn('products', 'show_related')) {
                $table->boolean('show_related')->default(true)->after('show_toc');
            }
            if (!Schema::hasColumn('products', 'show_industries')) {
                $table->boolean('show_industries')->default(true)->after('show_related');
            }
            if (!Schema::hasColumn('products', 'show_whatsapp_cta')) {
                $table->boolean('show_whatsapp_cta')->default(true)->after('show_industries');
            }
            if (!Schema::hasColumn('products', 'tds_pdf_url')) {
                $table->string('tds_pdf_url')->nullable()->after('show_whatsapp_cta');
            }
        });

        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'status')) {
                $table->string('status', 20)->default('publish')->after('image_url');
            }
            if (!Schema::hasColumn('posts', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('status');
            }
        });

        Schema::table('pages', function (Blueprint $table) {
            if (!Schema::hasColumn('pages', 'status')) {
                $table->string('status', 20)->default('publish')->after('content');
            }
            if (!Schema::hasColumn('pages', 'use_db_content')) {
                $table->boolean('use_db_content')->default(false)->after('status');
            }
        });

        $this->seedNavigation();
        $this->seedHeroSlides();
        $this->seedHomeSections();
        $this->seedIndustries();
        $this->seedDefaultSettings();
    }

    private function seedNavigation(): void
    {
        if (NavigationItem::count() > 0) {
            return;
        }

        // Top Header Menu
        $order = 1;
        NavigationItem::create(['location' => 'header', 'label' => 'Home', 'url' => '/', 'sort_order' => $order++]);
        NavigationItem::create(['location' => 'header', 'label' => 'About Us', 'url' => '/about-us/', 'sort_order' => $order++]);

        $products = NavigationItem::create(['location' => 'header', 'label' => 'Products', 'url' => '#', 'sort_order' => $order++]);
        $dyes = NavigationItem::create(['location' => 'header', 'parent_id' => $products->id, 'label' => 'DYES', 'url' => '/dyes/', 'sort_order' => 1]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Basic Dyes', 'url' => '/basic-dyes/', 'sort_order' => 1]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Disperse Dyes', 'url' => '/disperse-dyes/', 'sort_order' => 2]);
        $solvent = NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Solvent Dyes', 'url' => '/solvent-dyes/', 'sort_order' => 3]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $solvent->id, 'label' => 'Powder Solvent Dyes', 'url' => '/powder-solvent-dyes/', 'sort_order' => 1]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $solvent->id, 'label' => 'Liquid Solvent Dyes', 'url' => '/liquid-solvent-dyes/', 'sort_order' => 2]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Vat Dyes', 'url' => '/vat-dyes/', 'sort_order' => 4]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Acid Dyes', 'url' => '/acid-dyes/', 'sort_order' => 5]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Cationic Dyes', 'url' => '/cationic-dyes/', 'sort_order' => 6]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Direct Dyes', 'url' => '/direct-dyes/', 'sort_order' => 7]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Reactive Dyes', 'url' => '/reactive-dyes/', 'sort_order' => 8]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $dyes->id, 'label' => 'Metal Complex Solvent Dyes', 'url' => '/metal-complex-solvent-dyes/', 'sort_order' => 9]);

        NavigationItem::create(['location' => 'header', 'parent_id' => $products->id, 'label' => 'F D & C COLOURS', 'url' => '/f-d-c-colours/', 'sort_order' => 2]);

        $pigments = NavigationItem::create(['location' => 'header', 'parent_id' => $products->id, 'label' => 'PIGMENTS', 'url' => '/pigments/', 'sort_order' => 3]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $pigments->id, 'label' => 'Organic Pigments', 'url' => '/organic-pigments/', 'sort_order' => 1]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $pigments->id, 'label' => 'High Performance Pigments', 'url' => '/high-performance-pigments/', 'sort_order' => 2]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $pigments->id, 'label' => 'Fluorescent Pigments', 'url' => '/fluorescent-pigments/', 'sort_order' => 3]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $pigments->id, 'label' => 'Pu Foam Pigments', 'url' => '/pu-foam-pigments/', 'sort_order' => 4]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $pigments->id, 'label' => 'Ultra Marine Pigments', 'url' => '/ultra-marine-pigments/', 'sort_order' => 5]);

        $other = NavigationItem::create(['location' => 'header', 'parent_id' => $products->id, 'label' => 'OTHER PRODUCTS', 'url' => '/other-products/', 'sort_order' => 4]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $other->id, 'label' => 'Naphthols', 'url' => '/naphthols/', 'sort_order' => 1]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $other->id, 'label' => 'Fast Colour Bases', 'url' => '/fast-colour-bases/', 'sort_order' => 2]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $other->id, 'label' => 'Fast Colour Salts', 'url' => '/fast-colour-salts/', 'sort_order' => 3]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $other->id, 'label' => 'Pyrazolone Intermediates', 'url' => '/pyrazolone-intermediates/', 'sort_order' => 4]);
        NavigationItem::create(['location' => 'header', 'parent_id' => $other->id, 'label' => 'Auxiliaries', 'url' => '/auxiliaries/', 'sort_order' => 5]);

        NavigationItem::create(['location' => 'header', 'label' => 'Applications', 'url' => '/applications/', 'sort_order' => $order++]);
        NavigationItem::create(['location' => 'header', 'label' => 'Certifications', 'url' => '/certifications/', 'sort_order' => $order++]);
        NavigationItem::create(['location' => 'header', 'label' => 'Sustainability', 'url' => '/sustainability/', 'sort_order' => $order++]);
        NavigationItem::create(['location' => 'header', 'label' => 'Contact Us', 'url' => '/contact/', 'sort_order' => $order++]);
        NavigationItem::create(['location' => 'header', 'label' => 'blogs', 'url' => '/blogs/', 'sort_order' => $order++]);

        // Footer Columns (Parent = Column Title, Children = Links)
        $f1 = NavigationItem::create(['location' => 'footer_col_1', 'label' => 'DYES', 'url' => '/dyes/', 'sort_order' => 1]);
        foreach ([
            ['Basic Dyes', '/basic-dyes/'],
            ['Disperse Dyes', '/disperse-dyes/'],
            ['Solvent Dyes', '/solvent-dyes/'],
            ['Vat Dyes', '/vat-dyes/'],
            ['Acid Dyes', '/acid-dyes/'],
            ['Cationic Dyes', '/cationic-dyes/'],
            ['Direct Dyes', '/direct-dyes/'],
            ['Reactive dyes', '/reactive-dyes/'],
            ['Metal Complex Solvent Dyes', '/metal-complex-solvent-dyes/'],
        ] as $i => [$lbl, $url]) {
            NavigationItem::create(['location' => 'footer_col_1', 'parent_id' => $f1->id, 'label' => $lbl, 'url' => $url, 'sort_order' => $i + 1]);
        }

        $f2 = NavigationItem::create(['location' => 'footer_col_2', 'label' => 'F D & C COLOURS', 'url' => '/f-d-c-colours/', 'sort_order' => 1]);
        foreach ([
            ['Tartrazine Dyes', '/tartrazine-dyes/'],
            ['Sunset Yellow F D & C Colours', '/sunset-yellow-f-d-c-colours/'],
            ['Carmoisine F D & C Colours', '/carmoisine-f-d-c-colours/'],
            ['Ponceau 4R F D & C Colours', '/ponceau-4r-f-d-c-colours/'],
            ['Amaranth F D & C Colours', '/amaranth-f-d-c-colours/'],
            ['Altura Red F D & C Colours', '/altura-red-f-d-c-colours/'],
            ['Brilliant Blue Fcf F D & C Colours', '/brilliant-blue-fcf-f-d-c-colours/'],
            ['Indigo Carmine F D & C Colours', '/indigo-carmine-f-d-c-colours/'],
            ['More Links', '/f-d-c-colours/'],
        ] as $i => [$lbl, $url]) {
            NavigationItem::create(['location' => 'footer_col_2', 'parent_id' => $f2->id, 'label' => $lbl, 'url' => $url, 'sort_order' => $i + 1]);
        }

        $f3 = NavigationItem::create(['location' => 'footer_col_3', 'label' => 'PIGMENTS', 'url' => '/pigments/', 'sort_order' => 1]);
        foreach ([
            ['Organic Pigments', '/organic-pigments/'],
            ['High Performance Pigments', '/high-performance-pigments/'],
            ['Fluorescent Pigments', '/fluorescent-pigments/'],
            ['PU Foam Pigments', '/pu-foam-pigments/'],
            ['Ultramarine Pigments', '/ultra-marine-pigments/'],
        ] as $i => [$lbl, $url]) {
            NavigationItem::create(['location' => 'footer_col_3', 'parent_id' => $f3->id, 'label' => $lbl, 'url' => $url, 'sort_order' => $i + 1]);
        }

        $f4 = NavigationItem::create(['location' => 'footer_col_4', 'label' => 'OTHER PRODUCTS', 'url' => '/other-products/', 'sort_order' => 1]);
        foreach ([
            ['Naphthols', '/naphthols/'],
            ['Fast Colour Bases', '/fast-colour-bases/'],
            ['Fast Colour Salts', '/fast-colour-salts/'],
            ['Pyrazolone Intermediates', '/pyrazolone-intermediates/'],
            ['Auxiliaries', '/auxiliaries/'],
        ] as $i => [$lbl, $url]) {
            NavigationItem::create(['location' => 'footer_col_4', 'parent_id' => $f4->id, 'label' => $lbl, 'url' => $url, 'sort_order' => $i + 1]);
        }

        // Social Links
        foreach ([
            ['WhatsApp', 'https://wa.link/owdi77', 'fab fa-whatsapp'],
            ['WeChat', 'https://msng.link/o/?https%3A%2F%2Fu.wechat.com%2FIP3hcBw97OBITMw8MkO7zuQ=wc', 'fab fa-weixin'],
            ['Skype', 'https://msng.link/o/?+919920669561=sk', 'fab fa-skype'],
        ] as $i => [$lbl, $url, $ico]) {
            NavigationItem::create(['location' => 'social_top', 'label' => $lbl, 'url' => $url, 'target' => '_blank', 'icon_class' => $ico, 'sort_order' => $i + 1]);
        }

        foreach ([
            ['Facebook', 'https://www.facebook.com/profile.php?id=61557321748434&mibextid=ZbWKwL', 'fab fa-facebook'],
            ['Twitter', 'https://x.com/internatio90966?t=SGLWhZiHrb3BLkbTG81Tcw&s=09', 'fab fa-twitter'],
            ['YouTube', 'https://youtube.com/@SDInternational172?si=542KqcRczxne1b6U', 'fab fa-youtube'],
            ['Instagram', 'https://www.instagram.com/sdinternational8?utm_source=qr&igsh=aWdlZzk4OXd1aXJx', 'fab fa-instagram'],
            ['LinkedIn', 'https://www.linkedin.com/in/s-d-international-9096952b9', 'fab fa-linkedin'],
        ] as $i => [$lbl, $url, $ico]) {
            NavigationItem::create(['location' => 'social_footer', 'label' => $lbl, 'url' => $url, 'target' => '_blank', 'icon_class' => $ico, 'sort_order' => $i + 1]);
        }
    }

    private function seedHeroSlides(): void
    {
        if (HeroSlide::count() > 0) {
            return;
        }

        $slides = [
            ['VAT DYES', '/vat-dyes/', '/uploads/2020/10/vat-dyes-banner_img.jpg'],
            ['Solvent Dyes', '/solvent-dyes/', '/uploads/2020/10/solvent-dyes-banner-1920_700.jpg'],
            ['Disperse Dyes', '/disperse-dyes/', '/uploads/2020/10/disperse-dyes-1920_700.jpg'],
            ['F D & C Colors', '/f-d-c-colours/', '/uploads/2020/10/F-D-c-Banner-1.jpg'],
        ];

        foreach ($slides as $i => [$title, $url, $img]) {
            HeroSlide::create([
                'title' => $title,
                'link_url' => $url,
                'image_url' => $img,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }

    private function seedHomeSections(): void
    {
        if (HomeSection::count() > 0) {
            return;
        }

        $sections = [
            [
                'section_key' => 'hero_slider',
                'title' => 'Hero Slider',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'section_key' => 'feature_boxes',
                'title' => 'Core Capabilities Strip',
                'sort_order' => 2,
                'is_active' => true,
                'extra_json' => [
                    'boxes' => [
                        ['title' => 'Color Management', 'description' => 'Colour management is a process where the colour characteristics are known precisely and utilised in colour reproduction.', 'icon' => '/uploads/icons/color_management.png'],
                        ['title' => 'Research & Test Lab', 'description' => 'Research & Test Laboratory equipped with the state-of-the-art equipment for complete quality assurance.', 'icon' => '/uploads/icons/scientist.png'],
                        ['title' => 'Quality Assurance', 'description' => 'Quality assurance is our core pillar ensuring international consistency across every batch.', 'icon' => '/uploads/icons/guarantee.png'],
                        ['title' => 'On Time Delivery', 'description' => 'Commitment to global logistics excellence with timely exports across 50+ countries.', 'icon' => '/uploads/icons/truck.png'],
                    ],
                ],
            ],
            [
                'section_key' => 'company_intro',
                'title' => 'A Leading Company Where we define colours',
                'content' => '<p><strong>SD International</strong> is one of the leading manufacturers and Exporters in the Dyes &amp; chemicals industry with having vast experience serving more than 50 countries around the world. We Satisfy our Customers by offering end to end solutions with our wide range of products.</p><p>We are the <strong>ISO Certified 9001:2015 </strong>Company. Our products mainly go into vast Applications such as textiles, plastics, food, drugs, cosmetics, paper, printing inks, paints, wax, coatings, etc.</p>',
                'image_url' => '/uploads/2020/10/pic_home__1603213406_103.56.236.186.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'section_key' => 'sustainability',
                'title' => 'Sustainability',
                'content' => '<div class="text">The economic-environment-social structure of sustainability is closely knit into the philosophy</div>',
                'image_url' => '/uploads/2020/07/sustainability-1024x683.jpg',
                'button_text' => 'EXPLORE',
                'button_url' => '/sustainability/',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'section_key' => 'facts_counters',
                'title' => 'Some Interesting Facts',
                'sort_order' => 5,
                'is_active' => true,
                'extra_json' => [
                    'first_text' => 'Some Interesting',
                    'second_text' => 'Facts',
                    'counters' => [
                        ['value' => 700, 'suffix' => '+', 'label' => 'Dyes & Chemicals', 'icon' => '/uploads/2020/07/chemistry.png'],
                        ['value' => 300, 'suffix' => '+', 'label' => 'Happy Clients', 'icon' => '/uploads/2020/07/bring.png'],
                        ['value' => 50, 'suffix' => '', 'label' => 'Countries around the world', 'icon' => '/uploads/2020/07/maps-and-flags.png'],
                    ],
                ],
            ],
            [
                'section_key' => 'testimonials',
                'title' => 'Customer testimonials',
                'sort_order' => 6,
                'is_active' => true,
                'extra_json' => [
                    'items' => [
                        ['name' => 'Mitch Skolnik', 'role' => 'Buyer', 'image' => '/uploads/2020/08/mitch.jpg', 'quote' => 'We were treated like royalty. You guys rock! Great job, I will definitely be ordering again! I would also like to say thank you to all your staff.'],
                        ['name' => 'Sayeed Ahmad', 'role' => 'Buyer', 'image' => '/uploads/2020/08/sayeed.jpg', 'quote' => "I have gotten at least 50 times the value from basic dyes. We're loving it. It's really wonderful. Wow what great color bank, I love it!"],
                        ['name' => 'Kenny Sing', 'role' => 'Buyer', 'image' => '/uploads/2020/08/ishtiaq-1.jpg', 'quote' => "We've used SD International's products for the last five years. It's just amazing. Great job, I will definitely be ordering again! Absolutely wonderful!"],
                        ['name' => 'Daniel Deepak', 'role' => 'Buyer', 'image' => '/uploads/2020/08/daniel.jpg', 'quote' => "Your company is truly upstanding and is behind its product 100%. It's just amazing. SD International impressed me on multiple levels. I use SD International products often."],
                    ],
                ],
            ],
            [
                'section_key' => 'office_contacts',
                'title' => 'Office Contacts',
                'sort_order' => 7,
                'is_active' => true,
                'extra_json' => [
                    'contact_persons' => "Mr. Jagdeep Mehta ( Chairman & Managing Director )\nMr. Dhruv Mehta ( Sales & Marketing Director )",
                ],
            ],
        ];

        foreach ($sections as $s) {
            HomeSection::create($s);
        }
    }

    private function seedIndustries(): void
    {
        if (Industry::count() > 0) {
            return;
        }

        $items = [
            ['Plastic & Polymers', '/applications/plastic-polymers', 'uploads/2020/07/plastic_polymer.jpg'],
            ['Textiles', '/applications/textiles', 'uploads/2020/07/textiles.jpg'],
            ['Leather', '/applications/leather', 'uploads/2020/07/lather.jpg'],
            ['Petroleum & Lubricants', '/applications/petroleum-lubricants', 'uploads/2020/07/petroleum_and_lubricant.jpg'],
            ['Paper & Pulp', '/applications/paper-pulp', 'uploads/2020/07/paper_and_pulp.jpg'],
            ['Printing Inks', '/applications/printing-inks', 'uploads/2020/07/ink_industry.jpg'],
            ['Food Drug & Cosmetics', '/applications/food-drug-cosmetics', 'uploads/2020/07/food_drug_app-1.jpg'],
            ['Coatings', '/applications/coating', 'uploads/2020/07/coating_dyes.jpg'],
            ['Wood Stains', '/applications/wood-stains', 'uploads/2020/07/wood_stain_treatment.jpg'],
            ['Smoke Dyes', '/applications/smoke-dyes', 'uploads/2020/07/smoke-dyes.jpg'],
            ['Pigment Intermediates', '/applications/pigment-intermediates', 'uploads/applications/pigmanets_intermediates_app.jpg'],
            ['Wax', '/applications/wax', 'uploads/applications/wax.jpg'],
            ['Rubber', '/applications/rubber', 'uploads/applications/rubberq.jpg'],
            ['Glass', '/applications/glass', 'uploads/applications/glass.jpg'],
            ['Intermediates', '/applications/intermediates', 'uploads/applications/interm.jpg'],
        ];

        foreach ($items as $i => [$name, $url, $img]) {
            Industry::create([
                'name' => $name,
                'url' => $url,
                'image_url' => $img,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }

    private function seedDefaultSettings(): void
    {
        $defaults = [
            // Contact & General (only insert if missing)
            ['company_name', 'SD International', 'general'],
            ['phone', '+91 99206 69561', 'contact'],
            ['phone_alt', '+91 98204 54441', 'contact'],
            ['landline', '022 2683 6000 / 7000', 'contact'],
            ['whatsapp', '+919920669561', 'contact'],
            ['email', 'info@sdinternational.com', 'contact'],
            ['export_email', 'sales@sdinternational.com', 'contact'],
            ['corporate_address', '701, Ashok heights, Off Old Nagardas Road, Near Saraswati Towers, Gundavali Hill, Andheri East, Mumbai, Maharashtra, India. Pincode: 400069', 'contact'],
            // Appearance & Layout
            ['site_logo', '/uploads/2020/07/logo-180x55.png', 'appearance'],
            ['primary_color', '#64141f', 'appearance'],
            ['accent_color', '#951634', 'appearance'],
            ['topbar_bg_color', '#b48b4e', 'appearance'],
            ['footer_bg_color', '#64141f', 'appearance'],
            ['show_topbar', '1', 'appearance'],
            ['show_translate_widget', '1', 'appearance'],
            ['show_header_search', '1', 'appearance'],
            ['header_cta_text', 'Enquiry Now', 'appearance'],
            ['header_cta_url', '/contact/', 'appearance'],
            ['show_header_cta', '1', 'appearance'],
            ['show_footer_cta_bar', '1', 'appearance'],
            ['footer_cta_left_title', 'Join the community', 'appearance'],
            ['footer_cta_left_subtitle', 'Follow us and stay connected and updated.', 'appearance'],
            ['footer_cta_right_title', "We'd love to hear from you", 'appearance'],
            ['footer_cta_right_subtitle', "Fill out the form and we'll be in touch as soon as possible.", 'appearance'],
            ['footer_cta_button_text', 'Enquire Now', 'appearance'],
            ['footer_copyright_text', '© 2020 SD International. all right reserved | Designed & Marketed by <a href="https://newnessmarketing.com/"><b>Newness Marketing Technology</b></a>', 'appearance'],
            ['show_footer_social', '1', 'appearance'],
            ['show_whatsapp_float', '1', 'appearance'],
            // Frontend Catalog & Page Behavior
            ['products_grid_columns', '6', 'layout'],
            ['products_per_page', '24', 'layout'],
            ['blogs_per_page', '10', 'layout'],
            ['show_product_toc', '1', 'layout'],
            ['show_product_tds_button', '1', 'layout'],
            ['show_product_whatsapp_cta', '1', 'layout'],
            ['show_related_products', '1', 'layout'],
            ['show_industries_we_serve', '1', 'layout'],
            ['show_category_sidebar', '1', 'layout'],
            ['show_blog_dates', '1', 'layout'],
            ['custom_head_css', '', 'appearance'],
            ['custom_footer_scripts', '', 'appearance'],
        ];

        foreach ($defaults as [$key, $value, $group]) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('industries');
        Schema::dropIfExists('home_sections');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('navigation_items');
    }
};
