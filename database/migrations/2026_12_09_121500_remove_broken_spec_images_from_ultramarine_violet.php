<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $cleanShortDesc = <<<'HTML'
<p><strong>Ultra Marine voilet (Pigments Voilet 15)</strong> <span style="font-size: 16px;">produced by SD International, are synthetic inorganic pigments renowned for their deep violet hue. These pigments are widely utilized in a range of industries, including paints, coatings, plastics, and printing inks.</span></p>
<p>SD International’s Ultramarine Violet Pigment Violet 15 typically consists of a complex chemical composition, which may include various organic compounds designed to achieve the desired color intensity, stability, and dispersion characteristics. Similar to other ultramarine pigments, Ultramarine Violet Pigment Violet 15 offers excellent lightfastness, ensuring resistance to fading when exposed to light over extended periods. Additionally, these pigments often possess good chemical resistance and stability, making them suitable for diverse applications across different environments and conditions. Due to their intense violet color, Ultramarine Violet Pigment Violet 15 is frequently employed in the formulation of various products where vibrant and long-lasting violet shades are desired. Their versatility and durability make them a favored choice among manufacturers aiming to achieve distinct violet hues in their products.</p>
HTML;

        $product = DB::table('products')->where('slug', 'ultra-marine-voilet')->first();
        if ($product) {
            DB::table('products')->where('id', $product->id)->update([
                'short_description' => $cleanShortDesc,
                'updated_at' => now(),
            ]);

            DB::table('seo_metas')
                ->where('seoable_type', 'App\\Models\\Product')
                ->where('seoable_id', $product->id)
                ->update([
                    'meta_description' => 'Ultra Marine voilet (Pigment Violet 15) produced by SD International are synthetic inorganic pigments renowned for their deep violet hue, high thermal stability, and excellent lightfastness.',
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Clean-up migration
    }
};
