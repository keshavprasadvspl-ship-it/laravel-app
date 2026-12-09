<?php

namespace App\Services;

/**
 * Shared HTML content formatting helpers for products and category descriptions.
 */
class ContentFormatter
{
    /**
     * Format Properties and Applications sections as HTML unordered bullet lists (<ul><li>...</li></ul>)
     * across products and categories while preserving existing lists, tables, and chemical abbreviations.
     */
    public static function formatPropertiesAndApplicationsAsLists(string $html): string
    {
        if (trim($html) === '') {
            return $html;
        }

        // Fix known missing space typo from imported WP content ("PowderSolvent" -> "Powder Solvent")
        $html = str_replace('PowderSolvent', 'Powder Solvent', $html);

        // Normalize orphaned heading closers like "<b>Applications of ...</b></h3>" into valid <h3>...</h3>
        $html = preg_replace(
            '/(?<!<h[1-6]>)\s*<(?:b|strong)[^>]*>([^<]*(?:properties|applications?)[^<]*)<\/(?:b|strong)>\s*<\/h([1-6])>/i',
            '<h$2>$1</h$2>',
            $html
        );

        // 1. Convert inline <p><strong>Properties/Applications ...:</strong><br/>text...</p> blocks
        // into a clean heading + standalone body paragraph so step 2 converts them uniformly
        $html = preg_replace_callback(
            '/<p[^>]*>\s*(?:<span[^>]*>\s*)?<(b|strong)[^>]*>([^<]*(?:properties|applications?)[^<]*)<\/\1>\s*(?:<\/span>\s*)?(?:<br\s*\/?>\s*)+([\s\S]*?)<\/p>/i',
            function ($m) {
                $headingText = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($m[2]), ENT_QUOTES, 'UTF-8')));
                $rest = trim($m[3]);
                if ($rest === '') {
                    return $m[0];
                }

                return '<p class="category-properties-title"><strong>' . e($headingText) . "</strong></p>\n<p>" . $rest . '</p>';
            },
            $html
        );

        // 2. Convert both <h1..6>Properties/Applications</h1..6> and bold <p><b>Properties/Applications</b></p> sections
        $sectionPattern = '/('
            . '<(h[1-6])[^>]*>([\s\S]*?)<\/\2>'
            . '|'
            . '<p[^>]*>\s*(?:<span[^>]*>\s*)?<(b|strong)[^>]*>([\s\S]*?)<\/\4>\s*(?:<\/span>\s*)?<\/p>'
            . ')([\s\S]*?)(?=<h[1-6]\b|<p[^>]*>\s*(?:<span[^>]*>\s*)?<(?:b|strong)[^>]*>[^<]*(?:properties|applications?|these\s+colour|these\s+color|widely\s+used)[^<]*<\/(?:b|strong)>|<\/div>|$)/i';

        return preg_replace_callback($sectionPattern, function ($m) {
            $headingHtml = $m[1];
            $rawHeading = $m[3] !== '' ? $m[3] : $m[5];
            $headingText = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($rawHeading, ENT_QUOTES, 'UTF-8'))));
            $body = $m[6];

            if (!preg_match('/\b(?:properties|applications?)\b/i', $headingText)) {
                return $m[0];
            }

            // Skip empty sections, tables, or sections that already start directly with a <ul>/<ol>
            if (trim($body) === '' || preg_match('/^\s*(?:<p[^>]*>\s*<\/p>\s*)*<(?:ul|ol|table)\b/i', $body)) {
                return $m[0];
            }

            // Do not flatten sections containing embedded HTML tables
            if (preg_match('/<table\b/i', $body)) {
                return $m[0];
            }

            // If body already contains a trailing <ul>/<ol> (e.g. Fast Colour Bases / Salts),
            // convert only the prose portion before the lead-in list
            $trailingList = '';
            if (preg_match('/^([\s\S]*?)((?:<p[^>]*>\s*(?:<span[^>]*>\s*)?(?:<(?:b|strong)[^>]*>)?[^<]*:\s*(?:<\/(?:b|strong)>)?\s*(?:<\/span>)?\s*<\/p>\s*)?<(?:ul|ol)\b[\s\S]*)$/i', $body, $splitM)) {
                $body = $splitM[1];
                $trailingList = "\n" . trim($splitM[2]);
            }

            $items = self::splitSectionIntoBulletItems($body);
            if (empty($items)) {
                return $m[0];
            }

            $listHtml = "\n<ul>\n";
            foreach ($items as $item) {
                $listHtml .= '<li>' . $item . "</li>\n";
            }
            $listHtml .= "</ul>" . $trailingList . "\n";

            return $headingHtml . $listHtml;
        }, $html);
    }

    /**
     * Split prose paragraphs / <br>-separated lines into clean bullet list items.
     * Handles both newline-separated lines and inline multi-sentence prose without breaking abbreviations.
     */
    public static function splitSectionIntoBulletItems(string $body): array
    {
        $chunks = preg_split('/(?:<\/?p[^>]*>|<br\s*\/?>|\r?\n)+/i', $body);
        $items = [];

        $abbrPattern = '/\b(C\.I|e\.g|i\.e|approx|conc|deg|min|max|wt|vol|sp|gr|No|Dr|St|Ltd|Inc|U\.S|U\.K|vs|etc)\./i';

        foreach ($chunks as $chunk) {
            $chunk = trim(preg_replace('/\s+/u', ' ', $chunk));
            $plainCheck = trim(str_replace("\xc2\xa0", '', strip_tags(html_entity_decode($chunk, ENT_QUOTES, 'UTF-8'))));
            if ($plainCheck === '') {
                continue;
            }

            // Preserve sentence-ending "etc." before a new capitalized sentence, while masking mid-sentence "etc."
            $masked = preg_replace('/\betc\.\s+(?=[A-Z])/', 'etc__SENTEND__ ', $chunk);

            // Temporarily mask dots in common abbreviations and decimal numbers
            $masked = preg_replace_callback($abbrPattern, fn ($am) => str_replace('.', '__DOT__', $am[0]), $masked);
            $masked = preg_replace('/(?<=\d)\.(?=\d)/', '__DOT__', $masked);

            // Normalize missing spaces after sentence-ending periods (e.g. "1.for" or "5-7.For") while preserving "."
            $masked = preg_replace('/(?<=\d)\.\s*for\b/', '. For', $masked);
            $masked = preg_replace('/(?<=[a-z0-9\)])\.(?=[A-Z][a-z])/', '. ', $masked);

            // Split on sentence boundaries before capital letters (allowing inline <span>/<b> wrappers)
            $sentences = preg_split('/(?<=[.!?]|__SENTEND__)\s+(?=(?:<[^>]+>\s*)*[A-Z])/', $masked);

            foreach ($sentences as $sentence) {
                $sentence = str_replace(['__DOT__', '__SENTEND__'], '.', trim($sentence));
                // Strip stray formatting spans that can span across split sentences
                $sentence = trim(strip_tags($sentence, '<a><strong><b><em><i><sub><sup>'));
                $sentencePlain = trim(str_replace("\xc2\xa0", '', strip_tags(html_entity_decode($sentence, ENT_QUOTES, 'UTF-8'))));
                if ($sentencePlain !== '') {
                    $items[] = $sentence;
                }
            }
        }

        return $items;
    }
}
