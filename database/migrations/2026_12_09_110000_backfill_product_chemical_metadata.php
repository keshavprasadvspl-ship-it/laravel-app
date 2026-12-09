<?php

use App\Models\Product;
use App\Services\ProductMetadataExtractor;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $cols = ['cas_number', 'ci_number', 'molecular_formula', 'molecular_weight', 'physical_appearance', 'relative_name'];

        Product::orderBy('id')->chunkById(100, function ($products) use ($cols) {
            foreach ($products as $product) {
                $extracted = ProductMetadataExtractor::extract($product);
                $updates = [];

                foreach ($cols as $col) {
                    $zeroIsMissing = in_array($col, ['cas_number', 'ci_number', 'molecular_weight'], true);
                    if (ProductMetadataExtractor::isMissing($product->{$col}, $zeroIsMissing) && $extracted[$col] !== '') {
                        $updates[$col] = mb_substr($extracted[$col], 0, 255);
                    }
                }

                if (!empty($updates)) {
                    $product->update($updates);
                }
            }
        });
    }

    public function down(): void
    {
        // Non-destructive backfill
    }
};
