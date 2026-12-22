{{-- Homepage hero: featured article with a compact latest-research rail --}}
<section class="orca-home-hero">
    <div class="orca-hero-container">
        <div class="hero-featured">
            <div class="hero-section-heading">
                <h2>Featured</h2>
                <span class="hero-heading-line"></span>
            </div>

            @if($featuredArticle)
                <article class="hero-featured-story">
                    <a href="{{ $featuredArticle->frontend_url }}" class="hero-featured-image">
                        <img
                            src="{{ orcaImage('images/article/' . $featuredArticle->title_image, 'original') }}"
                            alt="{{ $featuredArticle->title }}"
                            fetchpriority="high"
                            decoding="async">
                    </a>
                    <div class="hero-featured-copy">
                        @if($featuredArticle->articleCategory)
                            <a class="hero-category" href="{{ url('/category/' . $featuredArticle->articleCategory->slug) }}">
                                {{ $featuredArticle->articleCategory->category }}
                            </a>
                        @endif
                        <h1 class="featured-title">
                            <a href="{{ $featuredArticle->frontend_url }}">{{ $featuredArticle->title }}</a>
                        </h1>
                        @if($featuredArticle->subtitle)
                            <p class="featured-subtitle">{{ $featuredArticle->subtitle }}</p>
                        @endif
                        <div class="featured-meta">
                            <span>{{ $featuredArticle->created_at->format('d M Y') }}</span>
                            @if($featuredArticle->authors->isNotEmpty())
                                <span class="hero-meta-divider"></span>
                                @if($featuredArticle->authors->isNotEmpty())
                                <span class="hero-meta-authors">
                                    @foreach($featuredArticle->authors as $author)
                                        @if($author->meta && $author->meta->slug)
                                            <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                        @else
                                            {{ $author->name }}@if(!$loop->last), @endif
                                        @endif
                                    @endforeach
                                </span>
                            @endif
                            @endif
                        </div>
                    </div>
                </article>
            @else
                <div class="hero-empty">No featured article selected.</div>
            @endif
        </div>

        <aside class="hero-latest">
            <div class="hero-section-heading">
                <h2>Latest Research</h2>
            </div>
            @forelse($latestCategoryArticles as $article)
                <article class="hero-latest-item">
                    <a class="hero-latest-image" href="{{ $article->frontend_url }}" tabindex="-1" aria-hidden="true">
                        <img
                            src="{{ orcaImage('images/article/' . $article->title_image, 'thumbnail') }}"
                            alt=""
                            loading="lazy"
                            decoding="async">
                    </a>
                    <div class="hero-latest-copy">
                        <h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3>
                        <div class="hero-latest-meta">
                        <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d.m.Y') }}</time>
                        @if($article->authors->isNotEmpty())
                            <span class="hero-meta-divider"></span>
                            @if($article->authors->isNotEmpty())
                                <span class="hero-meta-authors">
                                    @foreach($article->authors as $author)
                                        @if($author->meta && $author->meta->slug)
                                            <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                        @else
                                            {{ $author->name }}@if(!$loop->last), @endif
                                        @endif
                                    @endforeach
                                </span>
                            @endif
                        @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="hero-empty">No latest research available.</div>
            @endforelse
        </aside>
    </div>
</section>