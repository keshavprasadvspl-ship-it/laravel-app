<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Fill missing draft product image so 0 products have empty image_url
        DB::table('products')
            ->where('slug', 'basic-green-1-diamond-green-dyes-0633-03-04-2')
            ->where(function ($q) {
                $q->whereNull('image_url')->orWhere('image_url', '');
            })
            ->update(['image_url' => '/uploads/2020/09/BASIC-BLUE-GREEN-1.jpg']);

        // 2. Replace .avif blog images (served as text/plain) with converted .jpg images
        $avifToJpg = [
            'what-is-vat-dyeing-and-its-process' => '/uploads/missing/vat-dyeing-process.jpg',
            'what-is-solvent-dye-its-applications' => '/uploads/missing/solvent-dye-applications.jpg',
        ];
        foreach ($avifToJpg as $slug => $newImg) {
            $post = DB::table('posts')->where('slug', $slug)->first();
            if ($post) {
                DB::table('posts')->where('id', $post->id)->update(['image_url' => $newImg]);
                DB::table('seo_metas')
                    ->where('seoable_id', $post->id)
                    ->where('seoable_type', 'like', '%Post')
                    ->update(['og_image' => $newImg]);
            }
        }

        // 3. Fix metalfolder.com staging image URLs in pages.content (e.g., sd-international)
        DB::table('pages')
            ->where('content', 'like', '%metalfolder.com%')
            ->orderBy('id')
            ->chunkById(50, function ($rows) {
                foreach ($rows as $row) {
                    $updated = str_replace(
                        'https://metalfolder.com/temp/sdinternational/wp-content/uploads/',
                        '/uploads/',
                        $row->content
                    );
                    if ($updated !== $row->content) {
                        DB::table('pages')->where('id', $row->id)->update(['content' => $updated]);
                    }
                }
            });

        // 4. Standardize all "SD International" / "S D International" / "S & D International" to "SDInternational" across DB
        $pattern = '/\bS\s*(?:&amp;|&)?\s*D\s+International\b/i';
        $tables = [
            'products' => ['title', 'short_description', 'content'],
            'categories' => ['name', 'description'],
            'pages' => ['title', 'content'],
            'posts' => ['title', 'excerpt', 'content'],
            'seo_metas' => ['meta_title', 'meta_description'],
            'settings' => ['value'],
        ];

        // Also check optional brand column on products (driver-agnostic for SQLite & MySQL)
        if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'brand')) {
            $tables['products'][] = 'brand';
        }

        foreach ($tables as $table => $cols) {
            DB::table($table)->orderBy('id')->chunkById(200, function ($rows) use ($table, $cols, $pattern) {
                foreach ($rows as $row) {
                    $updates = [];
                    foreach ($cols as $col) {
                        $val = $row->{$col} ?? null;
                        if (is_string($val) && preg_match($pattern, $val)) {
                            $newVal = preg_replace($pattern, 'SDInternational', $val);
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
        // No-op: retain updated images and brand spacing
    }
};
