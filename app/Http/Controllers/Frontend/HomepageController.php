<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Orcafile;
use App\Models\HomepageContentSetting;
use App\Models\HomepageVideo;
use Illuminate\Support\Facades\Cache;

class HomepageController extends Controller
{
    public function index()
    {
        // Hero slider category 23
        $sliderPrimary = Article::with('articleCategory')
            ->where('category', 23)
            ->where('status', 'approved')
            ->latest()
            ->take(3)
            ->get();

        // Secondary slider category 38
        $sliderSecondary = Article::with('articleCategory')
            ->where('category', 38)
            ->where('status', 'approved')
            ->latest()
            ->take(2)
            ->get();

        // Mixed categories single latest each
        $mixedCategories = [18, 22, 21, 36, 27, 26, 35];

        $mixedSlides = collect();

        foreach ($mixedCategories as $catId) {
            $article = Article::with('articleCategory')
                ->where('category', $catId)
                ->where('status', 'approved')
                ->latest()
                ->first();

            if ($article) {
                $mixedSlides->push($article);
            }
        }

        // Latest publications section
        $publicationCategories = [18, 21, 22, 23];

        $latestPublications = collect();

        foreach ($publicationCategories as $catId) {
            $article = Article::with('articleCategory')
                ->where('category', $catId)
                ->where('status', 'approved')
                ->latest()
                ->first();

            if ($article) {
                $latestPublications->push($article);
            }
        }

        return view('frontend.home', compact(
            'sliderPrimary',
            'sliderSecondary',
            'mixedSlides',
            'latestPublications'
        ));
    }

    public function homepage()
    {
        // ==========================================
        // COMMON ARTICLE COLUMNS
        // ==========================================
        // Excludes full article content.
        // Add other columns only when required by Blade.
        $articleColumns = [
            'id',
            'category',
            'title',
            'subtitle',
            'slug',
            'title_image',
            'read_time',
            'created_at',
            'updated_at',
        ];
        
        // ==========================================
        // 1. FEATURED ARTICLE
        // ==========================================
        $homepageSettings = HomepageContentSetting::find(1);

        // Homepage video picks are managed from the admin homepage settings.
        $homepageVideoIds = $homepageSettings
            ? array_values(array_filter([
                $homepageSettings->video_one_id,
                $homepageSettings->video_two_id,
            ]))
            : [];

        $homepageVideoRecords = HomepageVideo::where('is_active', true)
            ->whereIn('id', $homepageVideoIds)
            ->get()
            ->keyBy('id');

        $homepageVideos = collect($homepageVideoIds)
            ->map(function ($id) use ($homepageVideoRecords) {
                return $homepageVideoRecords->get($id);
            })
            ->filter()
            ->values();

        $featuredArticle = $homepageSettings && $homepageSettings->featured_article_id
            ? Article::select($articleColumns)
                ->with(['articleCategory:id,category,slug', 'authors:id,name'])
                ->where('id', $homepageSettings->featured_article_id)
                ->where('status', 'approved')
                ->first()
            : null;

        // ==========================================
        // 2. LATEST ARTICLES
        // ==========================================
        $latestCategoryArticles = Article::select($articleColumns)
            ->with([
                'articleCategory:id,category,slug',
                'authors:id,name',
            ])
            ->where('status', 'approved')
            ->where('category', 23)
            ->when($featuredArticle, function ($query) use ($featuredArticle) {
                $query->where('id', '!=', $featuredArticle->id);
            })
            ->orderByDesc('updated_at')
            ->take(4)
            ->get();

        // ==========================================\n        // 3. EDITORIAL CAROUSEL ARTICLES
        // ==========================================
        // Latest 5 articles from category 38
        $category38Articles = Article::select($articleColumns)
            ->with([
                'articleCategory:id,category,slug',
            ])
            ->where('status', 'approved')
            ->where('category', 38)
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Latest 5 articles from category 27
        $category27Articles = Article::select($articleColumns)
            ->with([
                'articleCategory:id,category,slug',
            ])
            ->where('status', 'approved')
            ->where('category', 27)
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Combine and sort all 10 articles
        $carouselArticles = $category38Articles
            ->merge($category27Articles)
            ->sortByDesc('updated_at')
            ->values();

        // ==========================================
        // 5. CICM LATEST ARTICLE
        // ==========================================
        $cicmArticle = Article::with(['authors:id,name', 'articleCategory:id,category,slug'])->select($articleColumns)
            ->where('status', 'approved')
            ->where('category', 20)
            ->latest('updated_at')
            ->first();

        // ==========================================
        // Latest CICM publications from the previous seven days.
        $latestCicmArticles = Article::select($articleColumns)
            ->with(['articleCategory:id,category,slug'])
            ->where('status', 'approved')
            ->where('category', 20)
            ->where('created_at', '>=', now()->subDays(7))
            ->latest('created_at')
            ->take(6)
            ->get();

        // 6. LATEST PODCAST
        // ==========================================
        $latestPodcast = Orcafile::latest('created_at')
            ->first();

        // ==========================================
        // 7. SECOND FEATURED ARTICLE
        // ==========================================
        $secondaryFeaturedArticle = $homepageSettings && $homepageSettings->spotlight_article_id
            ? Article::select($articleColumns)
                ->with(['articleCategory:id,category,slug', 'authors:id,name'])
                ->where('id', $homepageSettings->spotlight_article_id)
                ->where('status', 'approved')
                ->first()
            : null;

        // ==========================================
        // 8. LATEST PUBLICATIONS
        // ==========================================
        $latestPublications = Article::select($articleColumns)
            ->with([
                'articleCategory:id,category,slug',
                'authors:id,name',
            ])
            ->where('status', 'approved')
            ->whereIn('category', [36, 22, 21])
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        // ==========================================
        // 9. LATEST ISSUE BRIEFS
        // ==========================================
        $latestIssueBriefs = Article::select($articleColumns)
            ->with([
                'articleCategory:id,category,slug',
                'authors:id,name',
            ])
            ->where('status', 'approved')
            ->where('category', 18)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // ==========================================
        // 10. RETURN HOMEPAGE
        // ==========================================
        return view('new', compact(
            'featuredArticle',
            'latestCategoryArticles',
            'carouselArticles',
            'cicmArticle',
            'latestCicmArticles',
            'latestPodcast',
            'secondaryFeaturedArticle',
            'latestPublications',
            'latestIssueBriefs',
            'homepageVideos'
        ));
    }
}
