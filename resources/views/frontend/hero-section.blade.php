<section class="orca-home-hero pt-6">
    <div class="orca-hero-container">
        {{-- ==========================================
             SECTION 1: FEATURED ARTICLE
        =========================================== --}}
        <div class="hero-featured">
            <div class="hero-section-heading">
                <div>
                    <span class="hero-section-eyebrow">Explore</span>
                    <h2>Featured</h2>
                </div>
                <span class="hero-heading-line"></span>
            </div>
            @if($featuredArticle)
                <a href="{{ url('/article/' . $featuredArticle->slug) }}"
                   class="featured-article-link">
                    <div class="featured-image-wrapper">
                        <img
                            src="{{ asset('images/article/' . $featuredArticle->title_image) }}"
                            alt="{{ $featuredArticle->title }}"
                            class="featured-image"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </div>
                    <div class="featured-content">
                        @if($featuredArticle->articleCategory)
                            <span class="hero-category">
                                {{ $featuredArticle->articleCategory->category }}
                            </span>
                        @endif
                        <h1 class="featured-title">
                            {{ $featuredArticle->title }}
                        </h1>
                        @if($featuredArticle->subtitle)
                            <p class="featured-subtitle">
                                {{ $featuredArticle->subtitle }}
                            </p>
                        @endif
                        <div class="featured-meta">
                            <span>
                                {{ $featuredArticle->created_at->format('d M Y') }}
                            </span>
                            @if($featuredArticle->read_time)
                                <span class="meta-divider"></span>
                                <span>{{ $featuredArticle->read_time }} min read</span>
                            @endif
                            <span class="featured-read-more">
                                Read Article
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @else
                <div class="hero-empty">
                    No featured article selected.
                </div>
            @endif
        </div>

        {{-- ==========================================
             SECTION 2: LATEST ARTICLES
        =========================================== --}}
        <div class="hero-latest">
            <div class="hero-section-heading">
                <div>
                    <span class="hero-section-eyebrow">Explore</span>
                    <h2>Latest Research</h2>
                </div>
                <span class="hero-heading-line"></span>
            </div>
            <div class="latest-articles-list">
                @forelse($latestCategoryArticles as $index => $article)
                    <article class="latest-article-card">
                        <a href="{{ url('/article/' . $article->slug) }}"
                           class="latest-article-link">
                            <div class="latest-article-image">
                                <img
                                    src="{{ asset('images/article/' . $article->title_image) }}"
                                    alt="{{ $article->title }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                            <div class="latest-article-content">
                                <span class="latest-article-number">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3>{{ $article->title }}</h3>
                                <span class="latest-article-date">
                                    {{ $article->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="hero-empty">
                        No articles available.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ==========================================
             SECTION 3: ORCA VIDEOS
        =========================================== --}}
        <div class="hero-videos">
            <div class="hero-section-heading">
                <div>
                    <span class="hero-section-eyebrow">Watch & Listen</span>
                    <h2>ORCA Videos</h2>
                </div>
                <span class="hero-heading-line"></span>
            </div>
            <div class="hero-video-list">
                @forelse($heroVideos->take(2) as $video)
                    <div class="hero-video-item">
                        <div class="hero-video-frame">
                            <iframe
                                src="{{ $video->embed_url }}"
                                title="{{ $video->title }}"
                                loading="lazy"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>
                        <h3 class="hero-video-title">
                            {{ $video->title }}
                        </h3>
                    </div>
                @empty
                    <div class="hero-empty">
                        No videos available.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>