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
                <div class="editorial-navigation">
                    <button type="button"
                            class="editorial-prev"
                            aria-label="Previous articles">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <button type="button"
                            class="editorial-next"
                            aria-label="Next articles">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            {{-- Swiper --}}
            <div class="swiper orca-editorial-swiper">
                <div class="swiper-wrapper">
                    @foreach($carouselArticles as $article)
                        <div class="swiper-slide">
                            <div class="editorial-card">
                                {{-- Article image --}}
                                <img
                                    src="{{ asset('images/article/' . $article->title_image) }}"
                                    alt="{{ $article->title }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                                {{-- Dark overlay --}}
                                <div class="editorial-card-overlay"></div>

                                {{-- Active slide content --}}
                                <div class="editorial-card-content">
                                    @if($article->articleCategory)
                                        <span class="editorial-category">
                                            {{ $article->articleCategory->category }}
                                        </span>
                                    @endif
                                    <h3>
                                        {{ $article->title }}
                                    </h3>
                                    <a href="{{ $article->frontend_url }}"
                                    class="editorial-read-more">
                                        Read Article
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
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
                            <span class="section-eyebrow">Research & Analysis</span>
                            <h2>CICM</h2>
                        </div>
                        <span class="section-heading-line"></span>
                    </div>
                    @if($cicmArticle)
                        <a href="{{ $cicmArticle->frontend_url }}"
                        class="cicm-article-link">
                            <div class="cicm-article-image">
                                <img
                                    src="{{ asset('images/article/' . $cicmArticle->title_image) }}"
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
                            <span class="section-eyebrow">Listen & Discover</span>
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

    <!-- Secondary Featured Article -->
    <section class="orca-secondary-feature">
        <div class="secondary-feature-container">
            @if($secondaryFeaturedArticle)
                <div class="secondary-feature-grid">
                    {{-- LEFT: ARTICLE IMAGE --}}
                    <div class="secondary-feature-image">
                        <a href="{{ $secondaryFeaturedArticle->frontend_url }}">
                            <img
                                src="{{ asset('images/article/' . $secondaryFeaturedArticle->title_image) }}"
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

    <!-- Latest Publications -->
    <section class="orca-publications-section">
        <div class="container">
            <!-- Section Heading -->
            <div class="orca-publications-heading">
                <span class="orca-section-eyebrow">Explore Our Research</span>
                <h2>Latest Publications</h2>
                <p>Explore our latest research and analysis on China and Asia.</p>
            </div>
            <!-- Publications Slider -->
            <div class="orca-publications-slider-wrapper">

                <div class="swiper orca-publications-swiper">
                    <div class="swiper-wrapper">
                        @forelse ($latestPublications as $article)
                            <div class="swiper-slide">
                                <article class="orca-publication-card">
                                    <a href="{{ $article->frontend_url }}"
                                    class="orca-publication-image">
                                        <img
                                            src="{{ asset('images/article/' . $article->title_image) }}"
                                            alt="{{ $article->title }}"
                                            loading="lazy">
                                        <span class="orca-publication-overlay"></span>
                                    </a>

                                    <div class="orca-publication-content">
                                        @if ($article->articleCategory)
                                            <a href="{{ url('/category/' . $article->articleCategory->slug) }}">
                                                <span class="orca-publication-category">
                                                    {{ $article->articleCategory->category }}
                                                </span>
                                            </a>
                                        @endif

                                        <h3>
                                            <a href="{{ $article->frontend_url }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>

                                        @if ($article->subtitle)
                                            <p>{{ $article->subtitle }}</p>
                                        @endif

                                        <div class="orca-publication-meta">
                                            @if ($article->authors->isNotEmpty())
                                                <span>
                                                    <i class="fas fa-user-edit"></i>
                                                    {{ $article->authors->pluck('name')->join(', ') }}
                                                </span>
                                            @endif

                                            <span>
                                                <i class="far fa-calendar-alt"></i>
                                                {{ $article->created_at->format('F j, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="swiper-slide">
                                <p class="text-white">No publications available at the moment.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Side Navigation -->
                <button type="button" class="orca-publications-prev slider-side-arrow" aria-label="Previous publications">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <button type="button" class="orca-publications-next slider-side-arrow" aria-label="Next publications">
                    <i class="fas fa-chevron-right"></i>
                </button>

            </div>

            <!-- Pagination -->
            <div class="orca-publications-pagination"></div>
        </div>
    </section>

    <!-- Latest Issue Briefs -->
    <section class="orca-publications-section orca-issue-briefs-section">
        <div class="container">
            <!-- Section Heading -->
            <div class="orca-publications-heading">
                <span class="orca-section-eyebrow">Research & Analysis</span>
                <h2>Issue Briefs</h2>
            </div>
            <!-- Issue Briefs Slider -->
            <div class="orca-publications-slider-wrapper">

                <div class="swiper orca-issue-briefs-swiper">
                    <div class="swiper-wrapper">
                        @forelse ($latestIssueBriefs as $article)
                            <div class="swiper-slide">
                                <article class="orca-publication-card">
                                    <a href="{{ $article->frontend_url }}"
                                    class="orca-publication-image">
                                        <img
                                            src="{{ asset('images/article/' . $article->title_image) }}"
                                            alt="{{ $article->title }}"
                                            loading="lazy">
                                        <span class="orca-publication-overlay"></span>
                                    </a>

                                    <div class="orca-publication-content">
                                        @if ($article->articleCategory)
                                            <a href="{{ url('/category/' . $article->articleCategory->slug) }}">
                                                <span class="orca-publication-category">
                                                    {{ $article->articleCategory->category }}
                                                </span>
                                            </a>
                                        @endif

                                        <h3>
                                            <a href="{{ $article->frontend_url }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>

                                        @if ($article->subtitle)
                                            <p>{{ $article->subtitle }}</p>
                                        @endif

                                        <div class="orca-publication-meta">
                                            @if ($article->authors->isNotEmpty())
                                                <span>
                                                    <i class="fas fa-user-edit"></i>
                                                    {{ $article->authors->pluck('name')->join(', ') }}
                                                </span>
                                            @endif

                                            <span>
                                                <i class="far fa-calendar-alt"></i>
                                                {{ $article->created_at->format('F j, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="swiper-slide">
                                <p class="text-white">No Issue Briefs available at the moment.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Side Navigation -->
                <button type="button" class="orca-issue-briefs-prev slider-side-arrow" aria-label="Previous issue briefs">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <button type="button" class="orca-issue-briefs-next slider-side-arrow" aria-label="Next issue briefs">
                    <i class="fas fa-chevron-right"></i>
                </button>

            </div>

            <!-- Pagination -->
            <div class="orca-issue-briefs-pagination"></div>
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

    <style id="orca-new-page-visual-refresh">
        .orca-home-hero .hero-section-eyebrow,
        .orca-editorial-section .editorial-eyebrow,
        .orca-cicm-podcast-section .section-eyebrow,
        .orca-secondary-feature .secondary-feature-eyebrow,
        .orca-publications-section .orca-section-eyebrow { display:none !important; }

        /* HERO: editorial lead story + latest research rail + video strip */
        .orca-home-hero {
            position:relative; isolation:isolate; overflow:hidden;
            padding:clamp(34px,4.2vw,62px) 0 !important;
            background:#17191e !important;
        }
        .orca-home-hero:before {
            content:""; position:absolute; inset:0; z-index:-1; pointer-events:none;
            background:
                radial-gradient(ellipse at 12% 0%,rgba(227,31,36,.19),transparent 38%),
                linear-gradient(115deg,rgba(255,255,255,.035),transparent 48%);
        }
        .orca-hero-container {
            position:relative; display:grid !important;
            grid-template-columns:minmax(0,1.55fr) minmax(320px,.85fr) !important;
            grid-template-areas:"featured latest" "videos videos";
            align-items:stretch !important;
            gap:clamp(22px,2.4vw,36px) !important;
            max-width:1480px !important;
        }
        .hero-featured { grid-area:featured; min-width:0; padding:0 !important; background:transparent !important; border:0 !important; box-shadow:none !important; }
        .hero-latest {
            grid-area:latest; min-width:0; padding:0 0 0 clamp(18px,2vw,30px) !important;
            background:transparent !important; border:0 !important; border-left:1px solid rgba(255,255,255,.17) !important;
            border-radius:0 !important; box-shadow:none !important;
        }
        .hero-videos {
            grid-area:videos; min-width:0; padding:22px 24px 24px !important;
            background:#22252b !important; border:1px solid rgba(255,255,255,.09) !important;
            border-radius:5px !important; box-shadow:0 16px 38px rgba(0,0,0,.18) !important;
        }
        .hero-section-heading {
            border-bottom:1px solid rgba(255,255,255,.24) !important;
            margin:0 0 18px !important; padding:0 0 13px !important;
        }
        .hero-section-heading h2 {
            color:#fff !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:clamp(19px,1.55vw,24px) !important; line-height:1.2 !important;
            letter-spacing:-.45px; font-weight:700 !important;
        }
        .hero-heading-line { width:34px !important; height:3px !important; background:#e31f24 !important; margin-bottom:4px !important; }
        .featured-article-link {
            position:relative; display:flex !important; flex-direction:column;
            min-height:100%; color:#fff !important; background:#24262c;
            overflow:hidden; text-decoration:none !important;
        }
        .featured-image-wrapper {
            position:relative; aspect-ratio:16/9 !important; width:100%;
            overflow:hidden; background:#282a30;
        }
        .featured-image-wrapper:after {
            content:""; position:absolute; inset:0;
            background:linear-gradient(180deg,rgba(12,14,18,0) 42%,rgba(12,14,18,.78) 100%);
            pointer-events:none;
        }
        .featured-image { width:100%; height:100%; object-fit:cover; transition:transform .75s cubic-bezier(.2,.7,.2,1) !important; }
        .featured-article-link:hover .featured-image { transform:scale(1.035) !important; }
        .featured-content {
            position:relative; z-index:1; margin-top:-1px; padding:24px 26px 23px !important;
            background:linear-gradient(180deg,#24262c,#202228);
            border-bottom:3px solid #e31f24;
        }
        .hero-category {
            color:#ff6266 !important; font-size:10px !important; font-weight:800 !important;
            letter-spacing:1.35px !important; text-transform:uppercase; margin-bottom:10px !important;
        }
        .featured-title {
            max-width:900px; color:#fff !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:clamp(25px,2.45vw,38px) !important; line-height:1.19 !important;
            letter-spacing:-.8px; margin:0 0 12px !important;
        }
        .featured-subtitle {
            max-width:850px; color:rgba(255,255,255,.72) !important;
            font-size:14px !important; line-height:1.65 !important; margin:0 0 17px !important;
        }
        .featured-meta {
            display:flex; align-items:center; flex-wrap:wrap; gap:11px;
            color:rgba(255,255,255,.55) !important; font-size:11px !important;
        }
        .featured-meta .meta-divider { background:#e31f24 !important; }
        .featured-read-more {
            color:#fff !important; margin-left:auto; font-size:11px; font-weight:700;
            letter-spacing:.55px; text-transform:uppercase;
        }
        .hero-latest .hero-section-heading { margin-bottom:5px !important; }
        .latest-articles-list { display:flex; flex-direction:column; }
        .latest-article-card { border-bottom:1px solid rgba(255,255,255,.13) !important; }
        .latest-article-link { align-items:center !important; gap:14px !important; padding:15px 0 !important; }
        .latest-article-image {
            width:104px !important; flex:0 0 104px !important; aspect-ratio:4/3;
            overflow:hidden; border-radius:3px; background:#30333a;
        }
        .latest-article-image img { width:100%; height:100%; object-fit:cover; transition:transform .5s ease; }
        .latest-article-link:hover .latest-article-image img { transform:scale(1.06); }
        .latest-article-number { color:#ff6266 !important; font-size:9px !important; letter-spacing:1.2px; margin-bottom:5px !important; }
        .latest-article-content h3 {
            color:#fff !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:13px !important; line-height:1.45 !important; font-weight:600 !important;
            margin:0 0 7px !important; -webkit-line-clamp:3;
        }
        .latest-article-link:hover h3 { color:#ff777a !important; }
        .latest-article-date { color:rgba(255,255,255,.48) !important; font-size:10px !important; }
        .hero-videos .hero-section-heading { margin-bottom:18px !important; }
        .hero-video-list { display:grid !important; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px !important; }
        .hero-video-item { display:grid; grid-template-columns:minmax(0,1.05fr) minmax(0,1fr); align-items:center; gap:15px; }
        .hero-video-frame { aspect-ratio:16/9; border-radius:3px; overflow:hidden; background:#111; }
        .hero-video-title {
            color:#fff !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:13px !important; line-height:1.5 !important; margin:0 !important;
        }
        .hero-empty { color:rgba(255,255,255,.65) !important; background:rgba(255,255,255,.06) !important; }
        @media(max-width:1100px) {
            .orca-hero-container { grid-template-columns:minmax(0,1.25fr) minmax(290px,.9fr) !important; }
            .hero-video-item { grid-template-columns:1fr; }
            .hero-video-title { font-size:12px !important; }
        }
        @media(max-width:767px) {
            .orca-home-hero { padding:30px 0 38px !important; }
            .orca-hero-container {
                grid-template-columns:minmax(0,1fr) !important;
                grid-template-areas:"featured" "latest" "videos";
                gap:28px !important; padding:0 18px !important;
            }
            .hero-latest { padding:0 !important; border:0 !important; }
            .hero-featured,.hero-latest,.hero-videos { border-radius:3px !important; }
            .featured-image-wrapper { aspect-ratio:16/10 !important; }
            .featured-content { padding:20px 18px 19px !important; }
            .featured-title { font-size:25px !important; }
            .featured-subtitle { font-size:13px !important; }
            .featured-read-more { margin-left:0; flex-basis:100%; }
            .hero-videos { padding:18px !important; }
            .hero-video-list { grid-template-columns:1fr !important; gap:18px !important; }
            .hero-video-item { grid-template-columns:1fr !important; gap:9px; }
            .hero-video-title { font-size:13px !important; }
        }

        .orca-editorial-section {
            background:radial-gradient(ellipse at 85% 0%,rgba(227,31,36,.07),transparent 34%),#f2f1ed !important;
        }
        .orca-cicm-podcast-section { background:linear-gradient(135deg,#17181d 0%,#25262c 100%) !important; }
        .orca-cicm-podcast-section .cicm-podcast-heading { border-bottom-color:rgba(255,255,255,.3) !important; }
        .orca-cicm-podcast-section .cicm-podcast-heading h2 { color:#fff !important; }
        .orca-secondary-feature {
            background:radial-gradient(ellipse at 10% 50%,rgba(227,31,36,.08),transparent 32%),#f4f2ee !important;
        }
        .orca-publications-section { background:#fff !important; }
        .orca-issue-briefs-section { background:linear-gradient(135deg,#f0efec 0%,#e8e7e3 100%) !important; }
        .orca-publications-heading h2,.editorial-heading h2 {
            font-family:Montserrat,Arial,sans-serif !important; letter-spacing:-.6px;
        }
        .orca-publications-heading h2:after {
            content:""; display:block; width:48px; height:3px; margin:14px auto 0; background:#e31f24;
        }
        @media(max-width:1200px) { .hero-featured,.hero-latest,.hero-videos { padding:20px; } }
        @media(max-width:768px) {
            .orca-home-hero { padding:30px 0 42px !important; }
            .hero-featured,.hero-latest,.hero-videos { padding:17px; border-radius:3px; }
            .featured-title { font-size:26px !important; }
        }
    </style>

@endsection
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editorialSwiper = new Swiper('.orca-editorial-swiper', {
                slidesPerView: 3,
                centeredSlides: true,
                loop: true,
                spaceBetween: 40,
                watchSlidesProgress: true,
                grabCursor: true,
                slidesPerView: "auto",
                speed: 800,
                autoplay: {
                    delay: 1000, // 1.5 seconds
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                navigation: {
                    nextEl: ".gallery-next",
                    prevEl: ".gallery-prev",
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1.2,
                        spaceBetween: 20
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 40
                    }
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swiper === 'undefined') {
                return;
            }
            new Swiper('.orca-publications-swiper', {
                slidesPerView: 4,
                spaceBetween: 22,
                speed: 650,
                grabCursor: true,
                watchOverflow: true,
                navigation: {
                    nextEl: '.orca-publications-next',
                    prevEl: '.orca-publications-prev'
                },
                pagination: {
                    el: '.orca-publications-pagination',
                    clickable: true
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1,
                        spaceBetween: 15
                    },
                    576: {
                        slidesPerView: 2,
                        spaceBetween: 18
                    },
                    992: {
                        slidesPerView: 4,
                        spaceBetween: 22
                    }
                }
            });
        });
        
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swiper === 'undefined') {
                return;
            }
            new Swiper('.orca-issue-briefs-swiper', {
                slidesPerView: 3,
                spaceBetween: 22,
                speed: 650,
                grabCursor: true,
                watchOverflow: true,
                navigation: {
                    nextEl: '.orca-issue-briefs-next',
                    prevEl: '.orca-issue-briefs-prev'
                },
                pagination: {
                    el: '.orca-issue-briefs-pagination',
                    clickable: true
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1,
                        spaceBetween: 15
                    },
                    576: {
                        slidesPerView: 2,
                        spaceBetween: 18
                    },
                    992: {
                        slidesPerView: 3,
                        spaceBetween: 22
                    }
                }
            });
        });
    </script>
@endsection