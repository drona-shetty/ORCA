<?php

namespace App\\View\\Composers;

use Illuminate\\View\\View;
use App\\Models\\Article;

class WebLayoutComposer
{
    public function compose(View $view)
    {
        $categoryIds = [23, 20, 18];

        // Load the latest approved article from each mega-menu category,
        // together with its category and author records in three queries.
        $articles = Article::with([
                'articleCategory:id,category,slug',
                'authors:id,name'
            ])
            ->whereIn('category', $categoryIds)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get([
                'id',
                'category',
                'read_time',
                'title',
                'slug',
                'subtitle',
                'title_image',
                'created_at'
            ])
            ->groupBy('category')
            ->map(function ($group) {
                return $group->first();
            })
            ->values();

        $articles->transform(function ($article) {
            $article->categoryData = $article->articleCategory;
            $article->authorData = $article->authors->first();

            return $article;
        });

        $events = Article::select('id', 'slug', 'title', 'created_at')
            ->where('category', 31)
            ->latest()
            ->take(3)
            ->get();

        $view->with([
            'layout_latest_articles' => $articles,
            'events' => $events
        ]);
    }
}
