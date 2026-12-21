@extends('web')
@section('title', $category->category . ' | Organisation for Research on China and Asia')
@section('meta_keywords', $category->category . ', ORCA research, China analysis, Asia geopolitics, India China
    relations')
@section('meta_description', 'Explore ' . $category->category . ' articles by ORCA covering China, Asia, and
    geopolitical developments.')
@section('content')    
    <style>
        /* =========================================
        1. HEADER
        ========================================= */
        .shock-header .navbar .navbar-nav .nav-link {
            color: black !important;
        }

        /* =========================================
        2. OPINION TAG FILTER
        ========================================= */
        .opinion-filter-wrapper {
            display: flex;
            justify-content: center;
            width: 100%;
            margin-bottom: 15px;
        }
        .opinion-filter-tabs {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }
        .opinion-filter-btn {
            padding: 9px 20px;
            border: 1px solid #dce1e6;
            background: transparent;
            color: #172638;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .opinion-filter-btn:hover,
        .opinion-filter-btn.active {
            background: #172638;
            border-color: #172638;
            color: #fff;
        }
        .opinion-filter-btn:focus-visible {
            outline: 2px solid #172638;
            outline-offset: 3px;
        }

        /* =========================================
        3. ARTICLE LIST & CARD
        ========================================= */
        .opinion-articles-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }
        .opinion-article {
            position: relative;
            display: grid;
            height: 320px;
            min-height: 320px;
            max-height: 320px;
            background: #fff;
            border: 1px solid #e8e8e8;
            overflow: hidden;
            transition: box-shadow 0.3s ease,
                        transform 0.3s ease,
                        height 0.35s ease;
        }
        
        .opinion-article[hidden] {
            display: none !important;
        }
        .opinion-article:hover {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.09);
            transform: translateY(-3px);
        }
        .opinion-article.image-left {
            background: antiquewhite;
        }
        /* =========================================
        4. ARTICLE IMAGE
        ========================================= */
        .opinion-card-image {
            position: relative;
            height: 360px;
            min-height: 360px;
            max-height: 360px;
            overflow: hidden;
        }
        .opinion-card-image img {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 360px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .opinion-article:hover .opinion-card-image img {
            transform: scale(1.04);
        }

        /* =========================================
        5. ALTERNATING IMAGE POSITIONS
        Odd  : Image LEFT
        Even : Image RIGHT
        ========================================= */
        .opinion-article.image-left .opinion-card-image {
            grid-column: 1;
            grid-row: 1;
        }
        .opinion-article.image-left .opinion-card-content {
            grid-column: 2;
            grid-row: 1;
        }
        .opinion-article.image-right .opinion-card-image {
            grid-column: 2;
            grid-row: 1;
        }
        .opinion-article.image-right .opinion-card-content {
            grid-column: 1;
            grid-row: 1;
        }

        /* =========================================
        6. ARTICLE CONTENT
        ========================================= */
        .opinion-card-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: start;
            height: 360px;
            min-height: 0;
            max-height: 360px;
            padding: 25px 35px;
            overflow: visible;
        }

        /* Category */
        .opinion-card-category {
            display: inline-block;
            flex-shrink: 0;
            margin-bottom: 15px;
            padding: 6px 13px;
            background: #172638;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
        }
        .opinion-card-category:hover {
            background: #344c65;
            color: #fff;
        }

        /* Title */
        .opinion-card-title {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            margin-bottom: 12px;
            color: #172638;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.35;
        }

        /* Subtitle */
        .opinion-card-subtitle {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
            margin-bottom: 12px;
            color: #000;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.6;
        }

        /* Synopsis */
        .opinion-card-synopsis {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
            overflow: hidden;
            margin-bottom: 12px;
            color: #777;
            font-size: 14px;
            line-height: 1.8;
        }

        /* =========================================
        7. ARTICLE METADATA
        ========================================= */
        .opinion-card-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
            width: 100%;
            margin-top: 0;
            padding-top: 15px;
            border-top: 1px solid #eaeaea;
            flex-shrink: 0;
        }
        .opinion-card-author,
        .opinion-card-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #888;
            font-size: 14px;
        }
        .opinion-card-author i,
        .opinion-card-date i {
            color: #172638;
        }
        .opinion-card-author a {
            position: relative;
            z-index: 3;
            color: #000;
            text-decoration: none;
        }
        .opinion-card-author a:hover {
            color: #000;
        }

        /* =========================================
        8. READ MORE
        ========================================= */
        .opinion-card-read-more {
            position: relative;
            z-index: 3;
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            gap: 10px;
            color: #000;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-decoration: none;
            text-transform: uppercase;
        }
        .opinion-card-read-more i {
            transition: transform 0.25s ease;
        }
        .opinion-card:hover .opinion-card-read-more i {
            transform: translateX(5px);
        }

        /* =========================================
        9. FULL CARD LINK
        ========================================= */
        .opinion-card-full-link {
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        /* =========================================
        10. HOVER - SHOW FULL CONTENT
        ========================================= */
        @media (min-width: 768px) {
            .opinion-article:hover {
                height: auto;
                min-height: 360px;
                max-height: none;
                overflow: visible;
                z-index: 5;
            }
            .opinion-article:hover .opinion-card-image,
            .opinion-article:hover .opinion-card-content {
                height: auto;
                max-height: none;
            }
            .opinion-article:hover .opinion-card-image img {
                height: 100%;
                min-height: 360px;
            }
            .opinion-article:hover .opinion-card-title,
            .opinion-article:hover .opinion-card-subtitle,
            .opinion-article:hover .opinion-card-synopsis {
                display: block;
                -webkit-line-clamp: unset;
                overflow: visible;
            }
            .opinion-article.image-left {
                grid-template-columns: 40% 60%;
            }
            .opinion-article.image-right {
                grid-template-columns: 60% 40%;
            }
        }

        /* =========================================
        11. NO RESULTS
        ========================================= */
        .opinion-no-results {
            display: none;
            padding: 45px 15px;
            color: #777;
            font-size: 16px;
            text-align: center;
        }
        .opinion-no-results.show {
            display: block;
        }

        /* =========================================
        12. INFINITE SCROLL
        ========================================= */
        #opinion-scroll-trigger {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 50px;
        }
        #opinion-scroll-trigger[hidden] {
            display: none !important;
        }
        .opinion-loading-spinner {
            color: #777;
            font-size: 14px;
        }
        .opinion-loading-spinner .spinner-border {
            width: 20px;
            height: 20px;
        }

        /* =========================================
        13. TABLET RESPONSIVE
        ========================================= */
        @media (min-width: 768px) and (max-width: 991px) {
            .opinion-card-content {
                padding: 25px;
            }
            .opinion-card-title {
                font-size: 21px;
            }
            .opinion-card-synopsis {
                -webkit-line-clamp: 3;
            }
        }

        /* =========================================
        14. MOBILE RESPONSIVE
        ========================================= */
        @media (max-width: 767px) {
            /* Filter */
            .opinion-filter-tabs {
                gap: 8px;
            }
            .opinion-filter-btn {
                padding: 8px 15px;
                font-size: 13px;
            }
            /* Card */
            .opinion-articles-list {
                gap: 20px;
            }
            .opinion-article {
                display: grid;
                grid-template-columns: 1fr;
                height: auto;
                min-height: 0;
                max-height: none;
            }
            /* Image always on top */
            .opinion-article.image-left .opinion-card-image,
            .opinion-article.image-right .opinion-card-image {
                grid-column: 1;
                grid-row: 1;
            }
            .opinion-article.image-left .opinion-card-content,
            .opinion-article.image-right .opinion-card-content {
                grid-column: 1;
                grid-row: 2;
            }
            .opinion-card-image,
            .opinion-card-image img {
                width: 100%;
                height: 230px;
                min-height: 230px;
                max-height: 230px;
            }
            /* Content */
            .opinion-card-content {
                height: auto;
                min-height: 0;
                max-height: none;
                padding: 25px 22px;
            }
            .opinion-card-title {
                font-size: 21px;
            }
            .opinion-card-footer {
                gap: 12px;
            }
        }

        /* =========================================
        15. REDUCED MOTION
        ========================================= */
        @media (prefers-reduced-motion: reduce) {
            .opinion-article,
            .opinion-card-image img,
            .opinion-card-read-more i {
                transition: none;
            }
        }
    </style>
    <!-- =========================================
        SEO HIDDEN CONTENT
    ========================================= -->
    <p class="sr-only">
        Browse {{ $category->category }} articles by ORCA focusing on
        China, Asia, and India-China relations.
    </p>
    <!-- =========================================
        BANNER
    ========================================= -->
    <section class="pt-8 shock-section pb-2">
        <div class="container max-w-75">
            <div class="basic-intro text-center">
                <h1 class="title black">
                    <span class="text-1 d-block text-style-2" style="font-family: Monserat;">
                        {{ $category->category }}
                    </span>
                </h1>
                <div class="description gray">
                    <p>Concise perspectives by scholars on China's politics, power and influence across Asia and beyond.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================
        TAG FILTER
    ========================================= -->
    <section class="shock-section">
        <div class="container">
            <div class="opinion-filter-wrapper">
                <div class="opinion-filter-tabs"
                    role="group"
                    aria-label="Filter opinion pieces by topic">
                    <!-- All Articles -->
                    <button type="button"
                        class="opinion-filter-btn active"
                        data-filter="all"
                        aria-pressed="true">
                        All Opinion Pieces
                    </button>
                    <!-- Individual Tags -->
                    @foreach($opinionTags as $tag)
                        <button type="button"
                            class="opinion-filter-btn"
                            data-filter="{{ $tag->id }}"
                            aria-pressed="false">
                            {{ $tag->tag }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================
        OPINION ARTICLES
    ========================================= -->
    <section class="shock-section pt-4 pb-5">
        <div class="container">
            <div id="opinion-articles-grid" class="opinion-articles-list">
                @foreach($articles as $index => $article)
                    @php
                        // Article Tags
                        $articleTagIds = @unserialize($article->tags);
                        if (!is_array($articleTagIds)) {
                            $articleTagIds = [];
                        }
                        $articleTagIds = array_map('intval', $articleTagIds);
                        // Authors
                        $authorIds = @unserialize($article->author_id);

                        // Handle both old single-author and multiple-author records
                        if (!is_array($authorIds)) {
                            $authorIds = !empty($authorIds) ? [$authorIds] : [];
                        }

                        $authors = App\Models\User::whereIn('id', $authorIds)->get();

                        $authorMetas = App\Models\UserMeta::whereIn(
                            'user_id',
                            $authors->pluck('id')
                        )->get()->keyBy('user_id');
                    @endphp
                    <article
                        class="opinion-article {{ $index % 2 === 0 ? 'image-left' : 'image-right' }}"
                        data-tags="{{ implode(',', $articleTagIds) }}"
                        itemscope
                        itemtype="https://schema.org/Article">
                        <!-- =================================
                            ARTICLE IMAGE
                        ================================== -->
                        <div class="opinion-card-image">
                            <img
                                src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}"
                                class="image"
                                alt="{{ $article->title }}"
                                loading="lazy" />
                        </div>
                        <!-- =================================
                            ARTICLE CONTENT
                        ================================== -->
                        <div class="opinion-card-content">
                            <!-- Article Title -->
                             <a href="{{ url('article/' . $article->id) }}/{{ $article->slug }}"
                                class="opinion-card-read-more"
                                aria-label="Read {{ $article->title }}">
                                <h2 class="opinion-card-title"
                                    itemprop="headline">
                                    {{ $article->title }}
                                </h2>
                            </a>
                            <!-- Subtitle -->
                            @if($article->subtitle)
                                <h4 class="opinion-card-subtitle"
                                    itemprop="description">
                                    {{ $article->subtitle }}
                                </h4>
                            @endif
                            <!-- Article Synopsis -->
                            @if(!empty($article->introduction))
                                <p class="opinion-card-synopsis">
                                    {{ $article->introduction }}
                                </p>
                            @endif
                            <!-- =================================
                                AUTHOR AND DATE
                            ================================== -->
                            <div class="opinion-card-footer">
                                <!-- Author -->
                                @foreach ($authors as $author)
                                    @php
                                        $author_meta = $authorMetas->get($author->id);
                                    @endphp
                                    <div class="opinion-card-author"
                                        itemprop="author"
                                        itemscope
                                        itemtype="https://schema.org/Person">
                                        <i class="fa-solid fa-user"></i>
                                        <a href="{{ $author_meta ? url('author/' . $author_meta->slug) : '#' }}">
                                            <span itemprop="name">
                                                {{ $author->name }}
                                            </span>
                                        </a>
                                    </div>
                                @endforeach
                                <!-- Publication Date -->
                                <div class="opinion-card-date">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    <time
                                        itemprop="datePublished"
                                        datetime="{{ date('c', strtotime($article->created_at)) }}">
                                        {{ date_format(date_create($article->created_at), 'F j, Y') }}
                                    </time>
                                </div>
                            </div>
                        </div>
                        <!-- =================================
                            FULL CARD LINK
                        ================================== -->
                        <a href="{{ url('article/' . $article->id) }}/{{ $article->slug }}"
                            class="opinion-card-full-link"
                            aria-label="Read {{ $article->title }}">
                        </a>
                        <!-- =================================
                            SEO METADATA
                        ================================== -->
                        <meta itemprop="image"
                            content="{{ asset('images/article/' . $article->title_image) }}">
                        <meta itemprop="mainEntityOfPage"
                            content="{{ url('article/' . $article->id) }}/{{ $article->slug }}">
                    </article>
                @endforeach
            </div>
            <!-- =========================================
                NO RESULTS MESSAGE
            ========================================= -->
            <div id="opinion-no-results" class="opinion-no-results">
                <i class="fa-solid fa-newspaper fa-2x mb-3"></i>
                <p>
                    No opinion pieces found under this topic.
                </p>
            </div>
            <!-- =========================================
                INFINITE SCROLL TRIGGER
            ========================================= -->
            <div id="opinion-scroll-trigger"
                class="text-center py-4">
                <div class="opinion-loading-spinner" hidden>
                    <span class="spinner-border spinner-border-sm"></span>
                    <span class="ms-2">
                        Loading more articles...
                    </span>
                </div>
            </div>
        </div>
    </section>
    <!-- =========================================
        OPINION FILTER & INFINITE SCROLL JS
    ========================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const articleGrid = document.getElementById('opinion-articles-grid');
            if (!articleGrid) return;
            const articles = Array.from(
                articleGrid.querySelectorAll('.opinion-article')
            );
            const filterButtons = document.querySelectorAll(
                '.opinion-filter-btn'
            );
            const scrollTrigger = document.getElementById(
                'opinion-scroll-trigger'
            );
            const noResults = document.getElementById(
                'opinion-no-results'
            );
            const spinner = scrollTrigger
                ? scrollTrigger.querySelector('.opinion-loading-spinner')
                : null;
            /* =========================================
            CONFIGURATION
            ========================================= */
            const articlesPerPage = 9;
            let activeFilter = 'all';
            let visibleCount = articlesPerPage;
            let filteredArticles = [...articles];
            let isLoading = false;
            /* =========================================
            FILTER ARTICLES BY TAG
            ========================================= */
            function getFilteredArticles(filter) {
                if (filter === 'all') {
                    return [...articles];
                }
                return articles.filter(function (article) {
                    const tags = (article.dataset.tags || '')
                        .split(',')
                        .filter(Boolean)
                        .map(Number);
                    return tags.includes(Number(filter));
                });
            }
            /* =========================================
            UPDATE SCROLL TRIGGER
            ========================================= */
            function updateScrollTrigger() {
                if (!scrollTrigger) return;
                const hasMoreArticles =
                    filteredArticles.length > visibleCount;
                scrollTrigger.hidden = !hasMoreArticles;
                if (spinner) {
                    spinner.hidden = true;
                }
            }
            /* =========================================
            RENDER ARTICLES
            ========================================= */
            function renderArticles() {
                const visibleArticles = new Set(
                    filteredArticles.slice(0, visibleCount)
                );
                articles.forEach(function (article) {
                    article.hidden = !visibleArticles.has(article);
                });
                // No Results Message
                if (noResults) {
                    noResults.classList.toggle(
                        'show',
                        filteredArticles.length === 0
                    );
                }
                updateScrollTrigger();
            }
            /* =========================================
            LOAD MORE ARTICLES
            ========================================= */
            function loadMoreArticles() {
                if (isLoading) return;
                if (visibleCount >= filteredArticles.length) {
                    updateScrollTrigger();
                    return;
                }
                isLoading = true;
                if (spinner) {
                    spinner.hidden = false;
                }
                // Display next batch
                visibleCount = Math.min(
                    visibleCount + articlesPerPage,
                    filteredArticles.length
                );
                renderArticles();
                isLoading = false;
            }
            /* =========================================
            APPLY SELECTED FILTER
            ========================================= */
            function applyFilter(filter) {
                activeFilter = filter;
                // Reset pagination
                visibleCount = articlesPerPage;
                // Get filtered articles
                filteredArticles = getFilteredArticles(activeFilter);
                // Update active buttons
                filterButtons.forEach(function (button) {
                    const isActive =
                        button.dataset.filter === activeFilter;
                    button.classList.toggle('active', isActive);
                    button.setAttribute(
                        'aria-pressed',
                        isActive ? 'true' : 'false'
                    );
                });
                // Render filtered articles
                renderArticles();
            }
            /* =========================================
            FILTER BUTTON EVENTS
            ========================================= */
            filterButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    applyFilter(this.dataset.filter);
                });
            });
            /* =========================================
            INFINITE SCROLL
            ========================================= */
            if ('IntersectionObserver' in window && scrollTrigger) {
                const observer = new IntersectionObserver(
                    function (entries) {
                        entries.forEach(function (entry) {
                            if (
                                entry.isIntersecting &&
                                visibleCount < filteredArticles.length
                            ) {
                                loadMoreArticles();
                            }
                        });
                    },
                    {
                        root: null,
                        rootMargin: '300px',
                        threshold: 0
                    }
                );
                observer.observe(scrollTrigger);
            }
            /* =========================================
            INITIAL DISPLAY
            ========================================= */
            applyFilter('all');
        });
    </script>
    <!-- =========================================
        CATEGORY SCHEMA
    ========================================= -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            "name": "{{ $category->category }}",
            "description": "{{ $category->title }}",
            "url": "{{ url()->current() }}"
        }
    </script>
@endsection
