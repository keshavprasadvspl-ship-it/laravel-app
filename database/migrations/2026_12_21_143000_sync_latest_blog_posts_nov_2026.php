<?php

use App\Models\Post;
use App\Models\SeoMeta;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $jsonPath = database_path('data/latest_posts_2026_11_30.json');
        if (!file_exists($jsonPath)) {
            return;
        }

        $items = json_decode(file_get_contents($jsonPath), true) ?: [];

        foreach ($items as $item) {
            if (empty($item['slug'])) {
                continue;
            }

            $post = Post::firstOrNew(['slug' => $item['slug']]);
            $post->timestamps = false;
            $post->wp_id = $item['wp_id'] ?? $post->wp_id;
            $post->title = $item['title'];
            $post->excerpt = $item['excerpt'] ?? '';
            $post->content = $item['content'] ?? '';
            $post->image_url = $item['image_url'] ?? $post->image_url;
            $post->created_at = $item['created_at'] ?? now();
            $post->updated_at = $item['updated_at'] ?? now();
            $post->save();

            SeoMeta::updateOrCreate(
                [
                    'seoable_type' => Post::class,
                    'seoable_id' => $post->id,
                ],
                [
                    'meta_title' => $item['meta_title'] ?? ($post->title . ' | SD International'),
                    'meta_description' => $item['meta_description'] ?? ($item['excerpt'] ?? ''),
                    'robots' => 'index,follow',
                    'og_image' => $post->image_url,
                ]
            );
        }
    }

    public function down(): void
    {
        $slugs = [
            'difference-between-disperse-dyes-and-food-dyes',
            'apprication-of-disperse-dye-on-polyester-fabric',
            'different-types-of-basic-dyes-and-their-uses',
            'why-basic-dyes-are-used-in-bacterial-staining',
        ];

        $ids = Post::whereIn('slug', $slugs)->pluck('id');
        if ($ids->isNotEmpty()) {
            SeoMeta::where('seoable_type', Post::class)->whereIn('seoable_id', $ids)->delete();
            Post::whereIn('id', $ids)->delete();
        }
    }
};
