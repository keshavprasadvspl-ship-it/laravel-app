<?php

namespace App\Services;

use App\Models\Category;

/**
 * Builds consistent titles, intro banners, and localized technical descriptions for country SEO categories.
 */
class CountryCategoryHelper
{
    public const COUNTRY_NAME_MAP = [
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
        'east-africa' => 'East Africa',
        'brazil' => 'Brazil',
        'peru' => 'Peru',
        'mexico' => 'Mexico',
        'honduras' => 'Honduras',
        'argentina' => 'Argentina',
        'vietnam' => 'Vietnam',
        'thailand' => 'Thailand',
        'korea' => 'Korea',
        'south-korea' => 'South Korea',
        'taiwan' => 'Taiwan',
        'china' => 'China',
        'india' => 'India',
        'netherlands' => 'Netherlands',
        'italy' => 'Italy',
        'germany' => 'Germany',
        'poland' => 'Poland',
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

    /**
     * Extract display country name from a category slug (falling back to title-cased slug suffix).
     */
    public static function extractCountryName(string $slug): string
    {
        if (preg_match('/-in-(.+)$/', $slug, $m)) {
            $countrySlug = preg_replace('/^the-/', '', $m[1]);
            $countrySlug = preg_replace('/-country-region$/', '', $countrySlug);
            return self::COUNTRY_NAME_MAP[$countrySlug] ?? ucwords(str_replace('-', ' ', $countrySlug));
        }

        return 'India';
    }

    /**
     * Convert a lowercase slug like "vat-dyes-manufacturer-in-burkina-faso" to a crisp display title.
     */
    public static function humanizeSlugTitle(string $slug): string
    {
        $country = self::extractCountryName($slug);
        $prefixPart = preg_replace('/-in-.+$/', '', $slug);

        $title = ucwords(str_replace('-', ' ', $prefixPart));
        $title = preg_replace('/\bVat\b/', 'VAT', $title);
        $title = preg_replace('/\bPu\b/', 'PU', $title);
        $title = preg_replace('/\bF D C\b/', 'F D & C', $title);
        $title = str_replace('Pigment Colour For Paints', 'Pigment/Colour for Paints', $title);
        $title = str_replace([' And ', ' For '], [' and ', ' for '], $title);

        return $title . ' in ' . $country;
    }

    /**
     * Build a complete, well-structured HTML description for a country category based on its base category.
     */
    public static function buildDescription(string $categoryName, string $countryName, Category $baseCategory): string
    {
        $baseName = trim($baseCategory->name);
        $topicLabel = trim(preg_replace('/\s+(?:Manufacturers?|Exporters?|Suppliers?|in\s+.*)$/i', '', $categoryName));
        if ($topicLabel === '') {
            $topicLabel = $baseName;
        }

        $intro = '<div class="row">'
            . '<div class="col-md-5"></div>'
            . '<div class="col-md-7"><p>SD International is one of the leading suppliers, and exporters of ' . e($topicLabel) . '. '
            . 'SD International offers ' . e($baseName) . ' well known for using superior purity chemicals from trusted vendors to meet International Industry standards. '
            . 'SD International is one of the leading ' . e($baseName) . ' exporters and suppliers of high grade and superior quality chemical products in ' . e($countryName) . ' to an industry-wide customer base.</p></div>'
            . '</div>';

        $baseDesc = trim((string) ($baseCategory->description ?? ''));
        if ($baseDesc === '') {
            return $intro;
        }

        // Remove base top .row banner and take from <h2> onward so properties & applications mirror the base category
        $body = preg_replace('/^[\s\S]*?<\/div>\s*<\/div>\s*/i', '', $baseDesc, 1);
        if (!str_contains($baseDesc, 'col-md-5')) {
            $body = $baseDesc;
        }

        return $intro . "\n" . trim($body);
    }
}
