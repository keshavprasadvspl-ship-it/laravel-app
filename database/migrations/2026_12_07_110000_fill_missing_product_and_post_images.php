<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fill missing Solvent Blue 98 product image
        DB::table('products')
            ->where('slug', 'solvent-blue-98')
            ->where(function ($q) {
                $q->whereNull('image_url')->orWhere('image_url', '');
            })
            ->update(['image_url' => '/uploads/missing/solvent-blue-98.jpg']);

        // Fill missing featured images for the 5 Disperse Dyes blog articles
        $blogImages = [
            'the-characteristics-of-disperse-dyes' => '/uploads/missing/disperse-dyes-characteristics.jpg',
            'top-10-disperse-dyes-manufacturers-in-gujarat' => '/uploads/missing/disperse-dyes-gujarat.jpg',
            'top-10-disperse-dyes-manufacturers-in-surat' => '/uploads/missing/disperse-dyes-surat.jpg',
            'top-10-disperse-dyes-manufacturers-in-ahmedabad' => '/uploads/missing/disperse-dyes-ahmedabad.jpg',
            'top-10-disperse-dyes-manufacturers-in-vapi' => '/uploads/missing/disperse-dyes-vapi.jpg',
        ];

        foreach ($blogImages as $slug => $imageUrl) {
            DB::table('posts')
                ->where('slug', $slug)
                ->where(function ($q) {
                    $q->whereNull('image_url')->orWhere('image_url', '');
                })
                ->update(['image_url' => $imageUrl]);
        }
    }

    public function down(): void
    {
        // No-op: retain uploaded image references
    }
};
