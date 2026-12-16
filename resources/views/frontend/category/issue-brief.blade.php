@extends('web')
@section('title', $category->category . ' | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA')
@section('meta_description', 'ORCA')
@section('content')
    
<style>
    .shock-header .navbar .navbar-nav .nav-link {
        color: black !important;
    }
    /* ==============================
       CATEGORY TAG FILTERS
    ============================== */
    .category-tag-filters {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
    }
    .category-tag-filter {
        border: 1px solid #d5d5d5;
        background: transparent;
        color: #555;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all .25s ease;
    }
    .category-tag-filter:hover,
    .category-tag-filter.active {
        background: #16161b;
        border-color: #16161b;
        color: #fff;
    }
    /* Hide filtered and paginated articles */
    .issue-brief-article[hidden] {
        display: none !important;
    }
    /* No results */
    .category-no-results {
        display: none;
        text-align: center;
        padding: 45px 15px;
        color: #777;
    }
    /* =================================
    ISSUE BRIEF - EQUAL CARD HEIGHTS
    ================================= */
    /* Make every card fill its column */
    #issue-brief-articles .issue-brief-article {
        display: flex;
    }
    #issue-brief-articles .card {
        display: flex;
        width: 100%;
        height: 100%;
        min-height: 250px; /* Adjust as required */
    }
    /* Keep image dimensions consistent */
    #issue-brief-articles .image-wrapper {
        flex-shrink: 0;
    }
    /* Stretch card body */
    #issue-brief-articles .card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }
    /* Consistent title height */
    #issue-brief-articles .card-body .title {
        line-height: 1.4;
        min-height: 2.8em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 6;
    }
    /* Consistent subtitle height */
    #issue-brief-articles .card-body .description {
        min-height: 4.5em;
        max-height: 4.5em;
        overflow: hidden;
    }
    /* Keep metadata at the bottom */
    #issue-brief-articles .card-body .tag-cloud {
        margin-top: auto;
    }
    /* Responsive adjustments */
    @media (max-width: 767px) {
        #issue-brief-articles .card {
            min-height: 230px;
        }
    }
</style>
<!-- ==============================
     CATEGORY BANNER
============================== -->
<section class="shock-section has-holder pb-2 pt-2">
    <div class="container max-w-75">
        <!-- Intro -->
        <div class="basic-intro text-center">
            <h1 class="title black">
                <span class="text-1 d-block text-style-2" style="font-family: "Montserrat", sans-serif;">
                    {{ $category->category }}
                </span>
            </h1>
            <div class="description gray">
                <p>{{ $category->title }}</p>
                <p>
                    (Views mentioned in the {{ $category->category }}
                    belong to the author(s) alone.)
                </p>
            </div>
            @if(count($articles) < 1)
                <span>0 posts</span>
            @endif
            <!-- Tag Filters -->
            @if(isset($opinionTags) && $opinionTags->isNotEmpty())
                <div class="category-tag-filters"
                     id="issue-brief-tag-filters">
                    <button type="button"
                        class="category-tag-filter active"
                        data-filter="all">
                        All Articles
                    </button>
                    @foreach($opinionTags as $tag)
                        <button type="button"
                            class="category-tag-filter"
                            data-filter="{{ $tag->id }}">
                            {{ $tag->tag }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
<!-- ==============================
     ISSUE BRIEF ARTICLES
============================== -->
<section class="shock-section pb-5 gray-10">
    <div class="container">
        <div id="issue-brief-articles"
             class="row g-5"
             data-display="6"
             data-columns="2">
            @foreach ($articles as $article)
                @php
                    // Retrieve serialized article tags
                    $articleTagIds = $article->articleTags->pluck('id')->all();
                    $articleTagIds = is_array($articleTagIds)
                        ? array_map('strval', $articleTagIds)
                        : [];
                @endphp
                <div class="col-12 col-md-6 load-more-item-3 issue-brief-article"
                     data-tags='@json($articleTagIds)'>
                    <div class="card has-image has-metadata is-horizontal shadow parent">
                        <!-- Label -->
                        <span class="label-vertical to-bottom-right-out">
                            <span class="label-line gray"></span>
                            <?php
                                $author = $article->authors->first();
                                
                                $author_meta = $author ? $author->meta : null;
                            ?>
                            @if ($author)
                                @if ($author_meta && $author_meta->slug)
                                    <a href="{{ url('author/' . $author_meta->slug) }}">
                                        <span class="label-text gray">
                                            <i class="icon fas fa-user-circle"></i>
                                            {{ $author->name }}
                                        </span>
                                    </a>
                                @else
                                    <span class="label-text gray">
                                        <i class="icon fas fa-user-circle"></i>
                                        {{ $author->name }}
                                    </span>
                                @endif
                            @else
                                <span class="label-text gray">ORCA Research Team</span>
                            @endif
                        </span>
                        <!-- Image -->
                        <div class="image-wrapper hover-scale">
                            <x-webp-image
                                src="{{ asset('images/article/' . $article->title_image) }}"
                                alt="Image name"
                                class="image" />
                        </div>
                        <!-- Body -->
                        <div class="card-body bg-color white">
                            <h3 class="title text-style-11 black">
                                {{ $article->title }}
                            </h3>
                            <p class="description line-clamp-3">
                                @if ($article->subtitle != null)
                                    {{ $article->subtitle }}
                                @endif
                            </p>
                            <hr class="gray-25">
                            <!-- Tag Cloud -->
                            <div class="tag-cloud">
                                <a href="#" class="link">
                                    <span class="badge outline gray-50 primary-hover">
                                        <span class="badge-text gray white-hover">
                                            <?= date_format(date_create($article->created_at), 'F j, Y') ?>
                                        </span>
                                    </span>
                                </a>
                                <a href="{{ url('category/' . $category->slug) }}"
                                   class="link">
                                    <span class="badge outline gray-50 primary-hover">
                                        <span class="badge-text gray white-hover">
                                            {{ $category->category }}
                                        </span>
                                    </span>
                                </a>
                            </div>
                        </div>
                        <!-- Link -->
                        <a href="{{ $article->frontend_url }}"
                           class="full-link"></a>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- ==============================
             NO RESULTS MESSAGE
        =============================== -->
        <div class="category-no-results" id="issue-brief-no-results">
            <i class="fa-solid fa-filter-circle-xmark fa-2x mb-3"></i>
            <h4>No articles found</h4>
            <p>
                There are no articles available under this tag.
            </p>
        </div>
        <!-- ==============================
             LOAD MORE BUTTON
        =============================== -->
        <div class="mt-4 text-center"
             id="issue-brief-load-more-wrapper">
            <button id="issue-brief-load-more"
                class="button shadow black primary-hover button-collision">
                <span class="button-text white white-hover">
                    Load more
                </span>
                <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
            </button>
        </div>
    </div>
</section>
<!-- ==============================
     TAG FILTER & LOAD MORE SCRIPT
============================== -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('issue-brief-articles');
        if (!container) return;
        const articles = Array.from(
            container.querySelectorAll('.issue-brief-article')
        );
        const filterButtons = document.querySelectorAll(
            '#issue-brief-tag-filters .category-tag-filter'
        );
        const loadMoreButton = document.getElementById(
            'issue-brief-load-more'
        );
        const loadMoreWrapper = document.getElementById(
            'issue-brief-load-more-wrapper'
        );
        const noResults = document.getElementById(
            'issue-brief-no-results'
        );
        const itemsPerPage = 6;
        let activeFilter = 'all';
        let visibleCount = itemsPerPage;
        let filteredArticles = articles;
        // ==============================
        // FILTER ARTICLES
        // ==============================
        function filterArticles(filter) {
            activeFilter = filter;
            visibleCount = itemsPerPage;
            filteredArticles = articles.filter(function (article) {
                let tags = [];
                try {
                    tags = JSON.parse(article.dataset.tags || '[]');
                } catch (error) {
                    tags = [];
                }
                return filter === 'all' ||
                    tags.includes(String(filter));
            });
            updateArticles();
        }
        // ==============================
        // UPDATE ARTICLE VISIBILITY
        // ==============================
        function updateArticles() {
            const visibleArticles = new Set(
                filteredArticles.slice(0, visibleCount)
            );
            articles.forEach(function (article) {
                article.hidden = !visibleArticles.has(article);
            });
            // No results
            noResults.style.display =
                filteredArticles.length === 0 ? 'block' : 'none';
            // Load more button
            loadMoreWrapper.style.display =
                filteredArticles.length > visibleCount ? 'block' : 'none';
        }
        // ==============================
        // FILTER BUTTON EVENTS
        // ==============================
        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                filterButtons.forEach(function (item) {
                    item.classList.remove('active');
                });
                button.classList.add('active');
                filterArticles(button.dataset.filter);
            });
        });
        // ==============================
        // LOAD MORE
        // ==============================
        loadMoreButton.addEventListener('click', function () {
            visibleCount += itemsPerPage;
            updateArticles();
        });
        // ==============================
        // INITIAL DISPLAY
        // ==============================
        filterArticles('all');
    });
</script>
@endsection
