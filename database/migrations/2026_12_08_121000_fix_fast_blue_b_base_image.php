<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $newImg = '/uploads/missing/fast-blue-b-base-dyes.jpg';

        $product = DB::table('products')->where('slug', 'fast-blue-b-base-dyes')->first();
        if ($product) {
            DB::table('products')->where('id', $product->id)->update(['image_url' => $newImg]);
            DB::table('seo_metas')
                ->where('seoable_id', $product->id)
                ->where('seoable_type', 'like', '%Product')
                ->update(['og_image' => $newImg]);
        }
    }

    public function down(): void
    {
        // No-op
    }
};
