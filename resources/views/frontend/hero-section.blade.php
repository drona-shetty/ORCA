{{-- Homepage hero: featured article with a compact latest-research rail --}}
<section class="orca-home-hero">
    <div class="orca-hero-container{{ isset($homepageVideos) && $homepageVideos->isNotEmpty() ? ' has-homepage-videos' : '' }}">
        <div class="hero-featured">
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

        @if(isset($homepageVideos) && $homepageVideos->isNotEmpty())
            <aside class="hero-videos">
                <div class="hero-section-heading">
                    <h2>Videos</h2>
                </div>
                <div class="hero-video-list">
                    @foreach($homepageVideos as $video)
                        <article class="hero-video-item">
                            @if($video->source_type === 'upload' && $video->video_src)
                                <div class="hero-video-frame hero-video-player">
                                    <video controls preload="none" poster="{{ $video->thumbnail_src }}">
                                        <source src="{{ $video->video_src }}">
                                        Your browser does not support the video element.
                                    </video>
                                </div>
                            @else
                                <a class="hero-video-frame" href="{{ $video->video_src }}" target="_blank" rel="noopener noreferrer" aria-label="Watch {{ $video->title }}">
                                    @if($video->thumbnail_src)
                                        <img src="{{ $video->thumbnail_src }}" alt="{{ $video->title }}" loading="lazy" decoding="async">
                                    @else
                                        <span class="hero-video-placeholder"><i class="fas fa-play-circle"></i></span>
                                    @endif
                                    <span class="hero-video-play"><i class="fas fa-play"></i></span>
                                </a>
                            @endif
                            <h3 class="hero-video-title">
                                @if($video->source_type === 'upload')
                                    {{ $video->title }}
                                @else
                                    <a href="{{ $video->video_src }}" target="_blank" rel="noopener noreferrer">{{ $video->title }}</a>
                                @endif
                            </h3>
                        </article>
                    @endforeach
                </div>
            </aside>
        @endif
    </div>
</section>