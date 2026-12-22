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
                <a href="{{ $featuredArticle->frontend_url }}"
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
            @if($latestCategoryArticles->isNotEmpty())
                @php
                    $leadResearchArticle = $latestCategoryArticles->first();
                    $supportingResearchArticles = $latestCategoryArticles->slice(1);
                @endphp
                <div class="latest-research-layout">
                    <article class="latest-research-lead">
                        <a href="{{ $leadResearchArticle->frontend_url }}" class="latest-research-lead-link">
                            <div class="latest-research-lead-image">
                                <img src="{{ orcaImage('images/article/' . $leadResearchArticle->title_image, 'card') }}"
                                     alt="{{ $leadResearchArticle->title }}"
                                     loading="lazy" decoding="async">
                            </div>
                            <div class="latest-research-lead-copy">
                                <span class="latest-research-kicker">Latest perspective</span>
                                <h3>{{ $leadResearchArticle->title }}</h3>
                                @if($leadResearchArticle->subtitle)
                                    <p>{{ $leadResearchArticle->subtitle }}</p>
                                @endif
                                <span class="latest-research-date">{{ $leadResearchArticle->created_at->format('d M Y') }}</span>
                            </div>
                        </a>
                    </article>
                    <div class="latest-research-supporting">
                        @foreach($supportingResearchArticles as $index => $article)
                            <article class="latest-research-item">
                                <a href="{{ $article->frontend_url }}" class="latest-research-item-link">
                                    <span class="latest-research-number">{{ str_pad($index + 2, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="latest-research-item-copy">
                                        @if($article->articleCategory)
                                            <span class="latest-research-item-category">{{ $article->articleCategory->category }}</span>
                                        @endif
                                        <h4>{{ $article->title }}</h4>
                                        <span class="latest-research-date">{{ $article->created_at->format('d M Y') }}</span>
                                    </div>
                                    <span class="latest-research-arrow"><i class="fas fa-arrow-right"></i></span>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="hero-empty">No articles available.</div>
            @endif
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
                        <a class="hero-video-frame" href="{{ url('/pages/gcns2026') }}" aria-label="Explore {{ $video->title }} on the GCNS conference page">
                            @if ($video->thumbnail_src)
                                <img src="{{ $video->thumbnail_src }}" alt="{{ $video->title }}" loading="lazy" decoding="async">
                            @else
                                <span class="hero-video-placeholder"><i class="fas fa-play-circle"></i></span>
                            @endif
                            <span class="hero-video-play"><i class="fas fa-play"></i></span>
                        </a>
                        <h3 class="hero-video-title">
                            <a href="{{ url('/pages/gcns2026') }}">{{ $video->title }}</a>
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