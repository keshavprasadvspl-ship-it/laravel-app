<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Case-sensitive replacement so lowercase domains/URLs (sdinternational.com) are untouched
        $pattern = '/\bSDInternational\b/';
        $tables = [
            'products' => ['title', 'short_description', 'content'],
            'categories' => ['name', 'description'],
            'pages' => ['title', 'content'],
            'posts' => ['title', 'excerpt', 'content'],
            'seo_metas' => ['meta_title', 'meta_description'],
            'settings' => ['value'],
        ];

        if (Schema::hasColumn('products', 'brand')) {
            $tables['products'][] = 'brand';
        }

        foreach ($tables as $table => $cols) {
            DB::table($table)->orderBy('id')->chunkById(200, function ($rows) use ($table, $cols, $pattern) {
                foreach ($rows as $row) {
                    $updates = [];
                    foreach ($cols as $col) {
                        $val = $row->{$col} ?? null;
                        if (is_string($val) && preg_match($pattern, $val)) {
                            $newVal = preg_replace($pattern, 'SD International', $val);
                            if ($newVal !== $val) {
                                $updates[$col] = $newVal;
                            }
                        }
                    }
                    if (!empty($updates)) {
                        DB::table($table)->where('id', $row->id)->update($updates);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        // No-op
    }
};
