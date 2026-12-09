<?php

namespace App\Services;

use App\Models\Product;

/**
 * Extracts standardized chemical metadata from a Product's attributes, HTML tables, prose content, and title.
 */
class ProductMetadataExtractor
{
    /**
     * Check whether a candidate metadata value is empty or a placeholder (NA, N/A, 0, none).
     */
    public static function isMissing(?string $value, bool $zeroIsMissing = true): bool
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || preg_match('/^(?:n\/?a|none|null|-|–|no data available)$/i', $trimmed) === 1) {
            return true;
        }
        if ($zeroIsMissing && preg_match('/^0+(?:\.0+)?(?:\s*g\/mol)?$/i', $trimmed) === 1) {
            return true;
        }

        return false;
    }

    /**
     * Read a decoded, tag-free value from a product's attributes_json map.
     */
    public static function attrValue(array $attrs, string $key): string
    {
        $raw = $attrs[$key]['value'] ?? '';
        if (!is_string($raw)) {
            return '';
        }

        return trim(html_entity_decode(strip_tags($raw), ENT_QUOTES, 'UTF-8'));
    }

    /**
     * Extract key => value pairs from two-column HTML specification tables in product content.
     */
    public static function extractTableMap(string $html): array
    {
        $map = [];
        if ($html === '' || !preg_match_all('/<tr[^>]*>([\s\S]*?)<\/tr>/i', $html, $rows)) {
            return $map;
        }

        foreach ($rows[1] as $rowHtml) {
            if (preg_match_all('/<(?:th|td)[^>]*>([\s\S]*?)<\/(?:th|td)>/i', $rowHtml, $cells) && count($cells[1]) >= 2) {
                $key = strtolower(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($cells[1][0]), ENT_QUOTES, 'UTF-8'))));
                $key = rtrim($key, ':');
                $val = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($cells[1][1]), ENT_QUOTES, 'UTF-8')));
                if ($key !== '' && $val !== '') {
                    $map[$key] = $val;
                }
            }
        }

        return $map;
    }

    /**
     * Extract normalized chemical metadata fields with precedence: DB column -> attributes_json -> HTML table -> prose/title.
     */
    public static function extract(Product $product): array
    {
        $attrs = is_array($product->attributes_json) ? $product->attributes_json : [];
        $content = (string) ($product->content ?? '');
        $title = html_entity_decode((string) ($product->title ?? ''), ENT_QUOTES, 'UTF-8');
        $tableMap = self::extractTableMap($content);
        $plainContent = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<table[\s\S]*?<\/table>/i', ' ', $content)), ENT_QUOTES, 'UTF-8')));

        $pickFirst = function (array $candidates, bool $zeroIsMissing = true): string {
            foreach ($candidates as $cand) {
                $clean = trim((string) $cand);
                if (!self::isMissing($clean, $zeroIsMissing)) {
                    return $clean;
                }
            }

            return '';
        };

        // CAS Number
        $cas = $pickFirst([
            $product->cas_number,
            self::attrValue($attrs, 'cas-registry-number'),
            self::attrValue($attrs, 'cas-number'),
            $tableMap['cas number'] ?? '',
        ]);
        if ($cas === '') {
            if (preg_match('/\bCAS(?:\s+Registry)?\s+(?:no\.?|number)\s*(?:\bis\b|:)?\s*([0-9]{2,7}\s*-\s*[0-9]{2}\s*-\s*[0-9]+(?:\s*\/\s*[0-9]{2,7}\s*-\s*[0-9]{2}\s*-\s*[0-9]+)*)/i', $plainContent, $m)) {
                $cas = preg_replace('/\s+/', '', $m[1]);
            } elseif (preg_match('/\|\s*([0-9]{2,7}\s*-\s*[0-9]{2}\s*-\s*[0-9]+)\b/', $title, $m)) {
                $cas = preg_replace('/\s+/', '', $m[1]);
            }
        }

        // Colour Index
        $ci = $pickFirst([
            $product->ci_number,
            self::attrValue($attrs, 'c-i-number'),
        ]);
        if ($ci === '') {
            if (!self::isMissing($tableMap['c.i. number'] ?? '')) {
                $ci = trim($tableMap['c.i. number']);
                if (!self::isMissing($tableMap['c.i. name'] ?? '', false)) {
                    $ci = trim($tableMap['c.i. name']) . ' / ' . $ci;
                }
            } elseif (preg_match('/\bcolou?r\s+index(?:\s+number)?\s*(?:\bis\b|:)\s*([^.;\n]+?)(?=[.;\n]|$)/i', $plainContent, $m)) {
                if (!self::isMissing($m[1])) {
                    $ci = trim($m[1]);
                }
            } elseif (preg_match('/\bC\.?\s*I\.?\s+((?:Solvent|Acid|Basic|Direct|Disperse|Reactive|Vat|Pigment|Food)\s+[A-Za-z]+\s+[0-9]+(?::[0-9]+)?)/i', $plainContent, $m)) {
                $ci = trim($m[1]);
            }
        }

        // Molecular Formula
        $mf = $pickFirst([
            $product->molecular_formula,
            self::attrValue($attrs, 'molecular-formula'),
            $tableMap['chemical formula'] ?? '',
            $tableMap['molecular formula'] ?? '',
        ], false);
        if ($mf === '' && preg_match('/\bmolecular\s+formula\s*(?:\bis\b|:)\s*([^.;\n]+?)(?=[.;\n]|$)/i', $plainContent, $m)) {
            if (!self::isMissing($m[1], false)) {
                $mf = trim($m[1]);
            }
        }

        // Molecular Weight
        $mw = $pickFirst([
            $product->molecular_weight,
            self::attrValue($attrs, 'molecular-weight'),
            $tableMap['molecular weight'] ?? '',
        ]);
        if ($mw === '' && preg_match('/\bmolecular\s+weight(?:\s+of\s+[^.;\n]+?)?\s*(?:\bis\b|:)\s*([0-9]+(?:\.[0-9]+)?(?:\s*g\/mol)?)/i', $plainContent, $m)) {
            if (!self::isMissing($m[1])) {
                $mw = trim($m[1]);
            }
        }

        // Physical Appearance
        $appearance = $pickFirst([
            $product->physical_appearance,
            self::attrValue($attrs, 'physical-appearance'),
            self::attrValue($attrs, 'appearance'),
            $tableMap['physical appearance'] ?? '',
        ], false);
        if ($appearance === '' && preg_match('/\bphysical\s+appearance(?:\s+of\s+[^.;\n]+?\s+\bis\b|\s*:)\s*([^.;\n]+?)(?=[.;\n]|$)/i', $plainContent, $m)) {
            if (!self::isMissing($m[1], false)) {
                $appearance = trim($m[1]);
            }
        }

        // Synonyms / Relative Names
        $synonyms = $pickFirst([
            self::attrValue($attrs, 'commercial-name'),
            $product->relative_name,
        ], false);
        if ($synonyms === '' && preg_match('/\bsynonyms?(?:\s+of\s+[^.;\n]+?)?(?:\s+\b(?:is|are)\b|\s*:)\s*([^.;\n]+?)(?=[.;\n]|$)/i', $plainContent, $m)) {
            if (!self::isMissing($m[1], false)) {
                $synonyms = trim($m[1]);
            }
        }

        return [
            'cas_number' => $cas,
            'ci_number' => $ci,
            'molecular_formula' => $mf,
            'molecular_weight' => $mw,
            'physical_appearance' => $appearance,
            'relative_name' => $synonyms,
            'chemical_class' => $pickFirst([
                self::attrValue($attrs, 'chemical-name'),
                self::attrValue($attrs, 'sub-category'),
                $tableMap['chemical classification'] ?? '',
                $tableMap['chemical description'] ?? '',
                $tableMap['dye type'] ?? '',
            ], false),
            'ph_value' => $pickFirst([
                self::attrValue($attrs, 'ph-value'),
                $tableMap['ph'] ?? '',
                $tableMap['ph of aqueous extract'] ?? '',
            ], false),
            'solubility' => $pickFirst([
                self::attrValue($attrs, 'solubility'),
                self::attrValue($attrs, 'water-solubility'),
                $tableMap['water solubility'] ?? '',
            ], false),
        ];
    }
}
