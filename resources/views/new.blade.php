@extends('web')
@section('title', 'ORCA | Organisation for Research on China and Asia')
@section('meta_keywords',
    'ORCA, Organisation for Research on China and Asia, China, research on china, orca india,
    orcasia, #china')
@section('meta_description',
    'With assessments based on real-time, ground level chatter in/on/from #China, ORCA seeks to
    add new levels of research insight to how China perceives the world.')
@section('content')
    <meta property="og:image" name="thumbnail" content="http://orcasia.org/images/orcadesign.png" />
    <?php
    if (Auth::check()) {
        $user_meta = App\Models\UserMeta::where('user_id', Auth::user()->id)->first();
    } ?>
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/homepage.css') }}" />
    <!-- Hero Section -->
    @include('frontend.hero-section')

    <!-- Report Section -->
    <section class="orca-editorial-section">
        <div class="editorial-container">
            {{-- Section heading --}}
            <div class="editorial-heading">
                <div>
                    <span class="editorial-eyebrow">
                        Explore Our Research
                    </span>
                    <h2>Perspectives & Analysis</h2>
                    <p>
                        Discover our latest research and perspectives
                        on China and Asia.
                    </p>
                </div>
            </div>

            {{-- Swiper --}}
            <div class="editorial-carousel-stage">
                <div class="swiper orca-editorial-swiper">
                <div class="swiper-wrapper">
                    @foreach($carouselArticles as $article)
                        <div class="swiper-slide">
                            <a href="{{ $article->frontend_url }}"
                               class="editorial-poster"
                               aria-label="{{ $article->title }}">
                                <div class="editorial-poster-copy">
                                    @if($article->articleCategory)
                                        <span class="editorial-poster-category">{{ $article->articleCategory->category }}</span>
                                    @else
                                        <span class="editorial-poster-category">ORCA Perspectives</span>
                                    @endif
                                    <h3>{{ $article->title }}</h3>
                                    @if($article->subtitle)
                                        <p>{{ $article->subtitle }}</p>
                                    @endif
                                    <div class="editorial-poster-meta">
                                        <span>{{ $article->created_at->format('d M Y') }}</span>
                                        @if($article->read_time)
                                            <span>{{ $article->read_time }} min read</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="editorial-poster-image">
                                    <img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}"
                                         alt="{{ $article->title }}"
                                         loading="lazy"
                                         decoding="async">
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="editorial-navigation">
                    <button type="button" class="editorial-prev" aria-label="Previous articles"><i class="fas fa-arrow-left"></i></button>
                    <button type="button" class="editorial-next" aria-label="Next articles"><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            {{-- Carousel progress --}}
            <div class="editorial-bottom">
                <div class="editorial-pagination"></div>
            </div>
        </div>
    </section>

    <!-- CICM Podcast Section -->
    <section class="orca-cicm-podcast-section">
        <div class="cicm-podcast-container">
            <div class="cicm-podcast-grid">
                {{-- ======================================
                    LEFT: CICM LATEST ARTICLE
                ======================================= --}}
                <div class="cicm-feature">
                    <div class="cicm-podcast-heading">
                        <div>
                            <h2>CICM</h2>
                        </div>
                        <span class="section-heading-line"></span>
                    </div>
                    @if($cicmArticle)
                        <a href="{{ $cicmArticle->frontend_url }}"
                        class="cicm-article-link">
                            <div class="cicm-article-image">
                                <img
                                    src="{{ orcaImage('images/article/' . $cicmArticle->title_image, 'card') }}"
                                    alt="{{ $cicmArticle->title }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </div>
                            <div class="cicm-article-content">
                                <span class="cicm-category-label">
                                    China-India Centre for Management
                                </span>
                                <h3>{{ $cicmArticle->title }}</h3>
                                @if($cicmArticle->subtitle)
                                    <p>{{ $cicmArticle->subtitle }}</p>
                                @endif
                                <div class="cicm-article-meta">
                                    {{ $cicmArticle->created_at->format('d M Y') }}
                                    @if($cicmArticle->read_time)
                                        <span class="meta-dot"></span>
                                        {{ $cicmArticle->read_time }} min read
                                    @endif
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="cicm-empty">
                            No CICM articles available.
                        </div>
                    @endif
                    <a href="{{ url('/pages/cicm') }}"
                    class="cicm-explore-button">
                        Explore CICM
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                {{-- ======================================
                    RIGHT: LATEST PODCAST
                ======================================= --}}
                <div class="podcast-feature">
                    <div class="cicm-podcast-heading">
                        <div>
                            <h2>ORCA Files Podcast</h2>
                        </div>
                        <span class="section-heading-line"></span>
                    </div>
                    @if($latestPodcast)
                        <div class="podcast-content">
                            <div class="podcast-embed">
                                <iframe
                                    src="{{ $latestPodcast->embed_code }}"
                                    width="100%"
                                    height="250"
                                    loading="lazy"
                                    style="border-radius: 12px;"
                                    frameborder="0"
                                    allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                                    title="{{ $latestPodcast->title }}">
                                </iframe>
                            </div>
                            
                            <div class="podcast-intro">
                                <span class="podcast-label">
                                    Latest Episode
                                </span>
                                <h3>{{ $latestPodcast->title }}</h3>
                                @if($latestPodcast->description)
                                    <p>{{ $latestPodcast->description }}</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="podcast-empty">
                            No podcast episodes available.
                        </div>
                    @endif
                    <a href="{{ url('/orcafiles') }}"
                    class="cicm-explore-button">
                        Explore All Episodes
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Publications: editorial lead story and supporting research -->
    <section class="orca-latest-editorial-section">
        <div class="container">
            <div class="orca-editorial-section-heading">
                <h2>Latest</h2>
            </div>

            @if($latestPublications->isNotEmpty())
                @php
                    $latestLead = $latestPublications->get(0);
                    $latestSecondary = $latestPublications->get(1);
                    $latestSideArticles = $latestPublications->slice(2, 2);
                @endphp
                <div class="orca-latest-editorial-grid">
                    @if($latestLead)
                        <article class="latest-editorial-lead">
                            <h3><a href="{{ $latestLead->frontend_url }}">{{ $latestLead->title }}</a></h3>
                            <div class="latest-editorial-meta">
                                <time datetime="{{ $latestLead->created_at->toDateString() }}">{{ $latestLead->created_at->format('m.d.Y') }}</time>
                                @if($latestLead->authors->isNotEmpty())
                                    <span>@foreach($latestLead->authors as $author)
                                            @if($author->meta && $author->meta->slug)
                                                <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                            @else
                                                {{ $author->name }}@if(!$loop->last), @endif
                                            @endif
                                        @endforeach</span>
                                @endif
                            </div>
                            <a class="latest-editorial-image" href="{{ $latestLead->frontend_url }}">
                                @if($latestLead->articleCategory)
                                    <span class="latest-editorial-category">{{ $latestLead->articleCategory->category }}</span>
                                @endif
                                <img src="{{ orcaImage('images/article/' . $latestLead->title_image, 'original') }}" alt="{{ $latestLead->title }}" loading="lazy" decoding="async">
                            </a>
                        </article>
                    @endif

                    @if($latestSecondary)
                        <article class="latest-editorial-secondary">
                            <h3><a href="{{ $latestSecondary->frontend_url }}">{{ $latestSecondary->title }}</a></h3>
                            <div class="latest-editorial-meta">
                                <time datetime="{{ $latestSecondary->created_at->toDateString() }}">{{ $latestSecondary->created_at->format('m.d.Y') }}</time>
                                @if($latestSecondary->authors->isNotEmpty())
                                    <span>@foreach($latestSecondary->authors as $author)
                                            @if($author->meta && $author->meta->slug)
                                                <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                            @else
                                                {{ $author->name }}@if(!$loop->last), @endif
                                            @endif
                                        @endforeach</span>
                                @endif
                            </div>
                            <a class="latest-editorial-image" href="{{ $latestSecondary->frontend_url }}">
                                @if($latestSecondary->articleCategory)
                                    <span class="latest-editorial-category">{{ $latestSecondary->articleCategory->category }}</span>
                                @endif
                                <img src="{{ orcaImage('images/article/' . $latestSecondary->title_image, 'original') }}" alt="{{ $latestSecondary->title }}" loading="lazy" decoding="async">
                            </a>
                        </article>
                    @endif

                    <div class="latest-editorial-list">
                        @foreach($latestSideArticles as $article)
                            <article class="latest-editorial-list-item">
                                <a class="latest-editorial-list-image" href="{{ $article->frontend_url }}">
                                    @if($article->articleCategory)
                                        <span class="latest-editorial-category">{{ $article->articleCategory->category }}</span>
                                    @endif
                                    <img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                                </a>
                                <div class="latest-editorial-list-copy">
                                    <h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3>
                                    <div class="latest-editorial-meta">
                                        <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('m.d.Y') }}</time>
                                        @if($article->authors->isNotEmpty())
                                            <span>@foreach($article->authors as $author)
                                            @if($author->meta && $author->meta->slug)
                                                <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                            @else
                                                {{ $author->name }}@if(!$loop->last), @endif
                                            @endif
                                        @endforeach</span>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="latest-editorial-empty">No publications available at the moment.</p>
            @endif
        </div>
    </section>

    <!-- Secondary Featured Article -->
    <section class="orca-secondary-feature">
        <div class="secondary-feature-container">
            @if($secondaryFeaturedArticle)
                <div class="secondary-feature-grid">
                    {{-- LEFT: ARTICLE IMAGE --}}
                    <div class="secondary-feature-image">
                        <a href="{{ $secondaryFeaturedArticle->frontend_url }}">
                            <img
                                src="{{ orcaImage('images/article/' . $secondaryFeaturedArticle->title_image, 'original') }}"
                                alt="{{ $secondaryFeaturedArticle->title }}"
                                loading="lazy"
                                decoding="async"
                            >
                            <span class="secondary-feature-label">
                                <span></span>
                                Editor's Pick
                            </span>
                        </a>
                    </div>

                    {{-- RIGHT: ARTICLE DETAILS --}}
                    <div class="secondary-feature-content">
                        <span class="secondary-feature-eyebrow">
                            Featured Perspective
                        </span>
                        @if($secondaryFeaturedArticle->articleCategory)
                            <a href="{{ url('/category/' . $secondaryFeaturedArticle->articleCategory->slug) }}">
                                <span class="secondary-feature-category">
                                    {{ $secondaryFeaturedArticle->articleCategory->category }}
                                </span>
                            </a>
                        @endif
                        <h2><a style="color: black;" href="{{ $secondaryFeaturedArticle->frontend_url }}">
                            {{ $secondaryFeaturedArticle->title }}
                        </a></h2>
                        @if($secondaryFeaturedArticle->subtitle)
                            <p class="secondary-feature-description">
                                {{ $secondaryFeaturedArticle->subtitle }}
                            </p>
                        @endif
                        <div class="secondary-feature-meta">
                            <span>
                                <i class="far fa-calendar-alt"></i>
                                {{ $secondaryFeaturedArticle->created_at->format('d M Y') }}
                            </span>
                            @if($secondaryFeaturedArticle->read_time)
                                <span>
                                    <i class="far fa-clock"></i>
                                    {{ $secondaryFeaturedArticle->read_time }} min read
                                </span>
                            @endif
                        </div>
                        <a href="{{ $secondaryFeaturedArticle->frontend_url }}"
                        class="secondary-feature-button">
                            Read Full Article
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Issue Briefs: three-column editorial feature layout -->
    <section class="orca-issue-briefs-editorial">
        <div class="container">
            <div class="orca-editorial-section-heading">
                <h2>Issue Briefs</h2>
            </div>

            @if($latestIssueBriefs->isNotEmpty())
                @php
                    $issueLeft = $latestIssueBriefs->slice(0, 2);
                    $issueFeature = $latestIssueBriefs->get(2);
                    $issueRight = $latestIssueBriefs->slice(3, 2);
                @endphp
                <div class="issue-briefs-editorial-grid">
                    <div class="issue-briefs-side issue-briefs-left">
                        @foreach($issueLeft as $article)
                            <article class="issue-brief-side-card">
                                <a class="issue-brief-side-image" href="{{ $article->frontend_url }}">
                                    <img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                                </a>
                                @if($article->articleCategory)
                                    <span class="issue-brief-kicker">{{ $article->articleCategory->category }}</span>
                                @endif
                                <h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3>
                                <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('M d, Y') }}</time>
                                @if($article->authors->isNotEmpty())
                                    <span class="issue-brief-authors">
                                        @foreach($article->authors as $author)
                                            @if($author->meta && $author->meta->slug)
                                                <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                            @else
                                                {{ $author->name }}@if(!$loop->last), @endif
                                            @endif
                                        @endforeach
                                    </span>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    @if($issueFeature)
                        <article class="issue-brief-feature">
                            <a class="issue-brief-feature-image" href="{{ $issueFeature->frontend_url }}">
                                <img src="{{ orcaImage('images/article/' . $issueFeature->title_image, 'original') }}" alt="{{ $issueFeature->title }}" loading="lazy" decoding="async">
                            </a>
                            @if($issueFeature->articleCategory)
                                <span class="issue-brief-kicker">{{ $issueFeature->articleCategory->category }}</span>
                            @endif
                            <h2><a href="{{ $issueFeature->frontend_url }}">{{ $issueFeature->title }}</a></h2>
                            @if($issueFeature->subtitle)
                                <p>{{ $issueFeature->subtitle }}</p>
                            @endif
                            <time datetime="{{ $issueFeature->created_at->toDateString() }}">{{ $issueFeature->created_at->format('M d, Y') }}</time>
                            @if($issueFeature->authors->isNotEmpty())
                                <span class="issue-brief-authors">
                                    @foreach($issueFeature->authors as $author)
                                        @if($author->meta && $author->meta->slug)
                                            <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                        @else
                                            {{ $author->name }}@if(!$loop->last), @endif
                                        @endif
                                    @endforeach
                                </span>
                            @endif
                        </article>
                    @endif

                    <div class="issue-briefs-side issue-briefs-right">
                        @foreach($issueRight as $article)
                            <article class="issue-brief-side-card">
                                <a class="issue-brief-side-image" href="{{ $article->frontend_url }}">
                                    <img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                                </a>
                                @if($article->articleCategory)
                                    <span class="issue-brief-kicker">{{ $article->articleCategory->category }}</span>
                                @endif
                                <h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3>
                                <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('M d, Y') }}</time>
                                @if($article->authors->isNotEmpty())
                                    <span class="issue-brief-authors">
                                        @foreach($article->authors as $author)
                                            @if($author->meta && $author->meta->slug)
                                                <a href="{{ url('/author/' . $author->meta->slug) }}">{{ $author->name }}</a>@if(!$loop->last), @endif
                                            @else
                                                {{ $author->name }}@if(!$loop->last), @endif
                                            @endif
                                        @endforeach
                                    </span>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="issue-brief-empty">No Issue Briefs available at the moment.</p>
            @endif
        </div>
    </section>

    <!--  Write to us -->
    <section class="shock-section pt-2 pb-4 has-holder">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-6 align-v-center">
                    <!-- Image -->
                    <div class="gallery image-mirror align-h-left">
                        <div class="image-wrapper">
                            <img src="{{ URL::asset('/images/AdobeStock_165506040.jpg') }}" alt="Image name"
                                class="image shadow" />
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 align-v-center">
                    <!-- Intro -->
                    <div class="side-intro">
                        <h1 class="title text-style-1 text-offset">
                            <span class="text-1 filled black">Write for</span>
                            <span class="text-1 outline black" data-lax="inertia-top">Write for</span>
                        </h1>
                        <h2 class="title text-style-5">
                            <span class="text-1 primary text-outline text-italic scheme-2"><span
                                    class="typed-text"></span></span>
                        </h2>
                        <!-- Srings -->
                        <div id="typed-strings">
                            <span>ORCA !</span>
                            <span>ORCA !</span>
                        </div>
                        <div class="description gray">
                            <p>Join us in advancing knowledge and fostering meaningful discussions on China and Asia!
                                Check out ORCA's submission guidelines and send us your work.</p>
                        </div>
                        <!-- Button -->
                        <a href="{{ url('pages/submission') }}" class="button double-edge transparent black-hover">
                            <span class="button-text black white-hover">Get Started</span>
                            <i class="fa-solid fa-arrow-right button-icon black white-hover"></i>
                            <span class="overlay gray-50 magnetic-effect"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Scroll to Top -->
    <div class="side-widget to-right invert-color mix-blend-difference">
        <div class="item align-v-bottom">
            <a href="#" class="link hover-up">
                <span class="widget float-icon">
                    <i class="fa-solid fa-arrow-up-long icon"></i>
                </span>
            </a>
        </div>
    </div>

yle>

@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editorialElement = document.querySelector('.orca-editorial-swiper');
            if (!editorialElement || typeof Swiper === 'undefined') return;

            const editorialSlides = editorialElement.querySelectorAll('.swiper-slide');
            if (!editorialSlides.length) return;

            new Swiper(editorialElement, {
                slidesPerView: 5,
                centeredSlides: true,
                centeredSlidesBounds: false,
                initialSlide: 0,
                loop: editorialSlides.length > 5,
                loopAdditionalSlides: 5,
                rewind: false,
                spaceBetween: 20,
                speed: 850,
                grabCursor: true,
                watchSlidesProgress: true,
                autoplay: editorialSlides.length > 5 ? {
                    delay: 3200,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                    waitForTransition: true
                } : false,
                navigation: {
                    nextEl: '.editorial-next',
                    prevEl: '.editorial-prev'
                },
                pagination: {
                    el: '.editorial-pagination',
                    clickable: true
                },
                breakpoints: {
                    0: { slidesPerView: 1, spaceBetween: 14 },
                    768: { slidesPerView: 3, spaceBetween: 18 },
                    1200: { slidesPerView: 5, spaceBetween: 20 }
                }
            });
        });
    </script>
@endsection
