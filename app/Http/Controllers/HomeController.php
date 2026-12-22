<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\HomeSection;
use App\Models\Product;
use App\Models\Page;
use App\Models\Post;
use App\Services\SeoHelper;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('s') || $request->filled('search') || $request->filled('q')) {
            return app(ProductController::class)->index($request);
        }

        $page = Page::where('slug', 'home')->first();

        $seo = SeoHelper::generateTags($page, [
            'title' => setting('meta_title') ?: 'SD International - Vat dyes manufacturer in india, solvent dyes manufacturer in india, Disperse dyes, food colours, organic pigments, Naphthols, fast bases & salts manufacturer in india',
            'description' => setting('meta_description') ?: 'Vat dyes manufacturer in india, solvent dyes manufacturer in india, Disperse dyes, food colours, organic pigments, Naphthols, fast bases & salts manufacturer in india',
            'canonical' => url('/'),
        ]);

        $featuredCategories = Category::whereIn('slug', [
            'vat-dyes', 'basic-dyes', 'disperse-dyes', 'solvent-dyes',
            'reactive-dyes', 'acid-dyes', 'organic-pigments', 'f-d-c-colours',
            'direct-dyes', 'fast-colour-bases', 'fast-colour-salts', 'naphthols'
        ])->get();

        if ($featuredCategories->isEmpty()) {
            $featuredCategories = Category::where('parent_id', 0)->take(12)->get();
        }

        $featuredProducts = Product::where('status', 'publish')
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->take(8)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::where('status', 'publish')->take(8)->get();
        }

        $recentPosts = Post::where(function ($q) {
            $q->where('status', 'publish')->orWhereNull('status');
        })->latest()->take(3)->get();

        $heroSlides = HeroSlide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $homeSections = HomeSection::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        $schema = SeoHelper::organizationSchema();

        return view('pages.home', compact('page', 'seo', 'featuredCategories', 'featuredProducts', 'recentPosts', 'heroSlides', 'homeSections', 'schema'));
    }
}
