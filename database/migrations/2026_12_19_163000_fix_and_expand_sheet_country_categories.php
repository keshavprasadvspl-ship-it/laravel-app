<?php

use App\Models\Category;
use App\Services\CountryCategoryHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now()->toDateTimeString();

        // Map all 27 Google Sheet Column A prefixes to their base product category slug & display prefix
        $prefixConfig = [
            'vat-dyes-manufacturer-in' => ['base' => 'vat-dyes', 'label' => 'Vat Dyes Manufacturer'],
            'solvent-dyes-manufacturer-in' => ['base' => 'solvent-dyes', 'label' => 'Solvent Dyes Manufacturer'],
            'disperse-dyes-manufacturer-in' => ['base' => 'disperse-dyes', 'label' => 'Disperse Dyes Manufacturer'],
            'acid-dyes-manufacturers-in' => ['base' => 'acid-dyes', 'label' => 'Acid Dyes Manufacturers'],
            'direct-dyes-manufacturers-in' => ['base' => 'direct-dyes', 'label' => 'Direct Dyes Manufacturers'],
            'ultramarine-violet-pigment-manufacturers-in' => ['base' => 'ultra-marine-pigments', 'label' => 'Ultramarine Violet Pigment Manufacturers'],
            'basic-dyes-manufacturers-in' => ['base' => 'basic-dyes', 'label' => 'Basic Dyes Manufacturers'],
            'cationic-dyes-manufacturers-in' => ['base' => 'cationic-dyes', 'label' => 'Cationic Dyes Manufacturers'],
            'high-performance-pigments-manufacturers-in' => ['base' => 'high-performance-pigments', 'label' => 'High Performance Pigments Manufacturers'],
            'reactive-dyes-manufacturers-in' => ['base' => 'reactive-dyes', 'label' => 'Reactive Dyes Manufacturers'],
            'metal-complex-solvent-dyes-manufacturers-in' => ['base' => 'metal-complex-solvent-dyes', 'label' => 'Metal Complex Solvent Dyes Manufacturers'],
            'food-colours-dyes-manufacturers-in' => ['base' => 'f-d-c-colours', 'label' => 'Food Colours Dyes Manufacturers'],
            'organic-pigments-manufacturers-in' => ['base' => 'organic-pigments', 'label' => 'Organic Pigments Manufacturers'],
            'fluorescent-pigments-manufacturers-in' => ['base' => 'fluorescent-pigments', 'label' => 'Fluorescent Pigments Manufacturers'],
            'pu-foam-pigments-manufacturers-in' => ['base' => 'pu-foam-pigments', 'label' => 'PU Foam Pigments Manufacturers'],
            'dyeing-chemicals-auxiliaries-manufacturers-in' => ['base' => 'auxiliaries', 'label' => 'Dyeing Chemicals Auxiliaries Manufacturers'],
            'fast-colour-bases-manufacturers-in' => ['base' => 'fast-colour-bases', 'label' => 'Fast Colour Bases Manufacturers'],
            'ultramarine-blue-pigments-manufacturers-in' => ['base' => 'ultra-marine-pigments', 'label' => 'Ultramarine Blue Pigments Manufacturers'],
            'best-dyes-manufacturers-in' => ['base' => 'dyes', 'label' => 'Best Dyes Manufacturers'],
            'best-pigments-manufacturers-in' => ['base' => 'pigments', 'label' => 'Best Pigments Manufacturers'],
            'dyes-for-textiles-manufacturers-in' => ['base' => 'dyes', 'label' => 'Dyes for Textiles Manufacturers'],
            'dyes-for-plastics-manufacturers-in' => ['base' => 'solvent-dyes', 'label' => 'Dyes for Plastics Manufacturers'],
            'dyes-for-paper-pulp-manufacturers-in' => ['base' => 'dyes', 'label' => 'Dyes for Paper Pulp Manufacturers'],
            'dyes-for-leather-manufacturers-in' => ['base' => 'dyes', 'label' => 'Dyes for Leather Manufacturers'],
            'dyes-for-petroleum-and-lubricants-manufacturers-in' => ['base' => 'solvent-dyes', 'label' => 'Dyes for Petroleum and Lubricants Manufacturers'],
            'dyes-for-food-drugs-and-cosmetics-manufacturers-in' => ['base' => 'f-d-c-colours', 'label' => 'Dyes for Food Drugs and Cosmetics Manufacturers'],
            'pigment-colour-for-paints-manufacturers-in' => ['base' => 'pigments', 'label' => 'Pigment/Colour for Paints Manufacturers'],
        ];

        $baseCats = Category::whereIn('slug', array_unique(array_column($prefixConfig, 'base')))
            ->get()
            ->keyBy('slug');

        $resolveBase = function (string $slug) use ($prefixConfig, $baseCats): ?Category {
            foreach ($prefixConfig as $pref => $cfg) {
                if (str_starts_with($slug, $pref . '-')) {
                    return $baseCats->get($cfg['base']);
                }
            }
            $baseSlug = preg_replace('/-manufacturers?-(?:exporters-suppliers-)?in-.*$/', '', $slug);
            $baseSlug = preg_replace('/-manufacturer-.*$/', '', $baseSlug);
            $baseSlug = preg_replace('/-in-.*$/', '', $baseSlug);
            $alias = [
                'vat-dyes-manufacturers-exporters-suppliers' => 'vat-dyes',
                'dyes-for-the-plastics' => 'solvent-dyes',
                'best-dyes' => 'dyes',
            ][$baseSlug] ?? $baseSlug;

            return $baseCats->get($alias) ?? Category::where('slug', $alias)->first();
        };

        // 1. Fix lowercase slug-copied category names (e.g. vat-dyes-manufacturer-in-burkina-faso)
        $badNameCats = Category::where('slug', 'like', '%-in-%')
            ->whereRaw('name = slug')
            ->get();

        foreach ($badNameCats as $cat) {
            $newName = CountryCategoryHelper::humanizeSlugTitle($cat->slug);
            DB::table('categories')->where('id', $cat->id)->update([
                'name' => $newName,
                'updated_at' => $now,
            ]);
            DB::table('seo_metas')
                ->where('seoable_type', Category::class)
                ->where('seoable_id', $cat->id)
                ->update([
                    'meta_title' => "{$newName} | SD International",
                    'updated_at' => $now,
                ]);
        }

        // 2. Backfill descriptions & parent links for all existing empty-description -in- categories
        $emptyDescCats = Category::where('slug', 'like', '%-in-%')
            ->where(function ($q) {
                $q->whereNull('description')->orWhere('description', '');
            })
            ->get();

        foreach ($emptyDescCats as $cat) {
            $base = $resolveBase($cat->slug);
            if (!$base) {
                continue;
            }
            $countryName = CountryCategoryHelper::extractCountryName($cat->slug);
            $desc = CountryCategoryHelper::buildDescription($cat->name, $countryName, $base);
            $updates = [
                'description' => $desc,
                'updated_at' => $now,
            ];
            if (empty($cat->image_url) && !empty($base->image_url)) {
                $updates['image_url'] = $base->image_url;
            }
            DB::table('categories')->where('id', $cat->id)->update($updates);
        }

        // 3. Expand all missing (Sheet Keyword x Country) combinations
        $existingSlugs = Category::pluck('slug')->flip();

        $allSheetCountries = [
            // Existing 38 sheet targets
            'west-africa' => 'West Africa',
            'nigeria' => 'Nigeria',
            'ghana' => 'Ghana',
            'niger' => 'Niger',
            'cote-divoire' => "Côte d'Ivoire",
            'mali' => 'Mali',
            'burkina-faso' => 'Burkina Faso',
            'senegal' => 'Senegal',
            'guinea' => 'Guinea',
            'benin' => 'Benin',
            'togo' => 'Togo',
            'sierra-leone' => 'Sierra Leone',
            'liberia' => 'Liberia',
            'mauritania' => 'Mauritania',
            'gambia' => 'Gambia',
            'guinea-bissau' => 'Guinea-Bissau',
            'cabo-verde' => 'Cabo Verde',
            'saint-helena' => 'Saint Helena',
            'algeria' => 'Algeria',
            'kenya' => 'Kenya',
            'ethiopia' => 'Ethiopia',
            'tanzania' => 'Tanzania',
            'somalia' => 'Somalia',
            'egypt' => 'Egypt',
            'brazil' => 'Brazil',
            'peru' => 'Peru',
            'mexico' => 'Mexico',
            'honduras' => 'Honduras',
            'argentina' => 'Argentina',
            'vietnam' => 'Vietnam',
            'thailand' => 'Thailand',
            'korea' => 'Korea',
            'taiwan' => 'Taiwan',
            'netherlands' => 'Netherlands',
            'italy' => 'Italy',
            'germany' => 'Germany',
            'poland' => 'Poland',
            'india' => 'India',
            // Sheet Column AC & Column AD additions
            'china' => 'China',
            'east-africa' => 'East Africa',
            'spain' => 'Spain',
            'austria' => 'Austria',
            'belgium' => 'Belgium',
            'bulgaria' => 'Bulgaria',
            'croatia' => 'Croatia',
            'cyprus' => 'Cyprus',
            'czech-republic' => 'Czech Republic',
            'denmark' => 'Denmark',
            'estonia' => 'Estonia',
            'finland' => 'Finland',
            'france' => 'France',
            'greece' => 'Greece',
            'hungary' => 'Hungary',
            'ireland' => 'Ireland',
            'latvia' => 'Latvia',
            'lithuania' => 'Lithuania',
            'luxembourg' => 'Luxembourg',
            'malta' => 'Malta',
            'portugal' => 'Portugal',
            'romania' => 'Romania',
            'slovakia' => 'Slovakia',
            'slovenia' => 'Slovenia',
            'sweden' => 'Sweden',
        ];

        // Avoid duplicate Vat Dyes entries where Sheet already uses long slug form
        $skipExistingAlt = [
            'vat-dyes-manufacturer-in-ghana' => 'vat-dyes-manufacturers-exporters-suppliers-in-ghana',
            'vat-dyes-manufacturer-in-niger' => 'vat-dyes-manufacturers-exporters-suppliers-in-niger',
            'vat-dyes-manufacturer-in-cote-divoire' => 'vat-dyes-manufacturers-exporters-suppliers-in-cote-divoire',
        ];

        $toInsertCats = [];
        foreach ($prefixConfig as $pref => $cfg) {
            $base = $baseCats->get($cfg['base']);
            if (!$base) {
                continue;
            }
            $baseImg = $base->image_url ?: (
                $base->slug === 'solvent-dyes' ? '/uploads/2026/12/solvent-dyes-featured.jpg' : ''
            );

            foreach ($allSheetCountries as $cSlug => $cName) {
                $slug = "{$pref}-{$cSlug}";
                if (isset($existingSlugs[$slug])) {
                    continue;
                }
                if (isset($skipExistingAlt[$slug]) && isset($existingSlugs[$skipExistingAlt[$slug]])) {
                    continue;
                }

                $name = "{$cfg['label']} in {$cName}";
                $desc = CountryCategoryHelper::buildDescription($name, $cName, $base);

                $toInsertCats[] = [
                    'name' => $name,
                    'slug' => $slug,
                    'parent_id' => 0,
                    'description' => $desc,
                    'image_url' => $baseImg,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $existingSlugs[$slug] = true;
            }
        }

        foreach (array_chunk($toInsertCats, 100) as $chunk) {
            DB::table('categories')->insert($chunk);
        }

        if (!empty($toInsertCats)) {
            $insertedSlugs = array_column($toInsertCats, 'slug');
            $inserted = [];
            foreach (array_chunk($insertedSlugs, 200) as $slugChunk) {
                foreach (Category::whereIn('slug', $slugChunk)->get(['id', 'name', 'slug']) as $c) {
                    $inserted[] = $c;
                }
            }

            $seoRows = [];
            foreach ($inserted as $c) {
                $seoRows[] = [
                    'seoable_type' => Category::class,
                    'seoable_id' => $c->id,
                    'meta_title' => "{$c->name} | SD International",
                    'meta_description' => "SD International is a premier global exporter and supplier of {$c->name}. View top industrial grades, TDS, and specifications.",
                    'canonical_url' => '/' . $c->slug . '/',
                    'robots' => 'index,follow',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($seoRows, 100) as $seoChunk) {
                DB::table('seo_metas')->insert($seoChunk);
            }
        }
    }

    public function down(): void
    {
        // Additive country SEO data migration
    }
};
