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
                                    <span>{{ $latestLead->authors->pluck('name')->join(', ') }}</span>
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
                                    <span>{{ $latestSecondary->authors->pluck('name')->join(', ') }}</span>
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
                                            <span>{{ $article->authors->pluck('name')->join(', ') }}</span>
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

    <style id="orca-new-page-visual-refresh">
        .orca-home-hero .hero-section-eyebrow,
        .orca-editorial-section .editorial-eyebrow,
        .orca-cicm-podcast-section .section-eyebrow,
        .orca-secondary-feature .secondary-feature-eyebrow,
        .orca-publications-section .orca-section-eyebrow { display:none !important; }

        /* HERO: three-column editorial layout */
        .orca-home-hero {
            position:relative; isolation:isolate; overflow:hidden;
            padding:clamp(34px,4vw,58px) 0 !important;
            background:#f5f5f3 !important;
        }
        .orca-home-hero:before {
            content:""; position:absolute; inset:0; z-index:-1; pointer-events:none;
            background:radial-gradient(ellipse at 5% 0%,rgba(227,31,36,.055),transparent 35%);
        }
        .orca-hero-container {
            position:relative; display:grid !important;
            grid-template-columns:minmax(0,1.25fr) minmax(0,1fr) minmax(0,.9fr) !important;
            grid-template-areas:"featured latest videos";
            align-items:stretch !important;
            gap:clamp(16px,1.7vw,25px) !important;
            max-width:1480px !important;
        }
        .hero-featured {
            grid-area:featured; min-width:0; padding:0 !important;
            background:#202229 !important; border:0 !important; border-radius:5px !important;
            overflow:hidden; box-shadow:0 12px 32px rgba(22,25,31,.16) !important;
        }
        .hero-latest {
            grid-area:latest; min-width:0; padding:20px !important;
            background:#fff !important; border:1px solid #e7e7e5 !important;
            border-radius:5px !important; box-shadow:0 7px 22px rgba(22,25,31,.055) !important;
        }
        .hero-videos {
            grid-area:videos; min-width:0; padding:20px !important;
            background:#fff !important; border:1px solid #e7e7e5 !important;
            border-radius:5px !important; box-shadow:0 7px 22px rgba(22,25,31,.055) !important;
        }
        .hero-section-heading {
            border-bottom:1px solid #e7e8ea !important;
            margin:0 0 15px !important; padding:0 0 12px !important;
        }
        .hero-section-heading h2 {
            color:#20232a !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:clamp(18px,1.45vw,23px) !important; line-height:1.2 !important;
            letter-spacing:-.4px; font-weight:700 !important;
        }
        .hero-heading-line { width:32px !important; height:3px !important; background:#e31f24 !important; margin-bottom:4px !important; }
        .hero-featured .hero-section-heading { margin:0 20px 14px !important; padding-top:19px !important; border-bottom-color:rgba(255,255,255,.2) !important; }
        .hero-featured .hero-section-heading h2 { color:#fff !important; }
        .featured-article-link {
            position:relative; display:flex !important; flex-direction:column;
            color:#fff !important; text-decoration:none !important;
        }
        .featured-image-wrapper {
            position:relative; aspect-ratio:5/3 !important; width:100%;
            overflow:hidden; background:#303139;
        }
        .featured-image-wrapper:after {
            content:""; position:absolute; inset:0;
            background:linear-gradient(180deg,rgba(12,14,18,0) 38%,rgba(12,14,18,.45) 100%);
            pointer-events:none;
        }
        .featured-image { width:100%; height:100%; object-fit:cover; transition:transform .7s ease !important; }
        .featured-article-link:hover .featured-image { transform:scale(1.04) !important; }
        .featured-content {
            position:relative; padding:19px 20px 21px !important;
            background:linear-gradient(145deg,#292b32,#1d1f25);
            border-bottom:3px solid #e31f24;
        }
        .hero-category {
            color:#ff666a !important; font-size:10px !important; font-weight:800 !important;
            letter-spacing:1.2px !important; text-transform:uppercase; margin-bottom:9px !important;
        }
        .featured-title {
            color:#fff !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:clamp(21px,1.8vw,29px) !important; line-height:1.2 !important;
            letter-spacing:-.55px; margin:0 0 10px !important;
        }
        .featured-subtitle {
            color:rgba(255,255,255,.72) !important; font-size:13px !important;
            line-height:1.6 !important; margin:0 0 14px !important;
        }
        .featured-meta {
            display:flex; align-items:center; flex-wrap:wrap; gap:9px;
            color:rgba(255,255,255,.58) !important; font-size:10px !important;
        }
        .featured-meta .meta-divider { background:#e31f24 !important; }
        .featured-read-more {
            color:#fff !important; margin-left:auto; font-size:10px; font-weight:700;
            letter-spacing:.45px; text-transform:uppercase;
        }
        .hero-latest .hero-section-heading,.hero-videos .hero-section-heading { margin-bottom:7px !important; }
        .latest-articles-list { display:flex; flex-direction:column; }
        .latest-article-card { border-bottom:1px solid #eceeed !important; }
        .latest-article-link { align-items:center !important; gap:11px !important; padding:13px 0 !important; }
        .latest-article-image {
            width:88px !important; flex:0 0 88px !important; aspect-ratio:4/3;
            overflow:hidden; border-radius:3px; background:#eee;
        }
        .latest-article-image img { width:100%; height:100%; object-fit:cover; transition:transform .45s ease; }
        .latest-article-link:hover .latest-article-image img { transform:scale(1.06); }
        .latest-article-number { color:#e31f24 !important; font-size:9px !important; letter-spacing:1px; margin-bottom:4px !important; }
        .latest-article-content h3 {
            color:#252831 !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:12px !important; line-height:1.4 !important; font-weight:650 !important;
            margin:0 0 6px !important; -webkit-line-clamp:3;
        }
        .latest-article-link:hover h3 { color:#c91c22 !important; }
        .latest-article-date { color:#92969d !important; font-size:10px !important; }
        .hero-video-list { display:flex !important; flex-direction:column; gap:15px !important; }
        .hero-video-item { width:100%; min-width:0; }
        .hero-video-frame { aspect-ratio:16/9; border-radius:3px; overflow:hidden; background:#17191e; }
        .hero-video-title {
            color:#292c33 !important; font-family:Montserrat,Arial,sans-serif !important;
            font-size:12px !important; line-height:1.4 !important; margin:7px 0 0 !important;
        }
        .hero-empty { color:#737780 !important; background:#f6f6f5 !important; }
        @media(max-width:1050px) {
            .orca-hero-container { grid-template-columns:minmax(0,1.2fr) minmax(0,1fr) !important; grid-template-areas:"featured latest" "videos videos"; }
            .hero-videos .hero-video-list { display:grid !important; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px !important; }
        }
        @media(max-width:767px) {
            .orca-home-hero { padding:28px 0 36px !important; }
            .orca-hero-container {
                grid-template-columns:minmax(0,1fr) !important;
                grid-template-areas:"featured" "latest" "videos";
                gap:20px !important; padding:0 18px !important;
            }
            .hero-featured,.hero-latest,.hero-videos { border-radius:4px !important; }
            .hero-featured .hero-section-heading { margin-left:17px !important; margin-right:17px !important; }
            .featured-image-wrapper { aspect-ratio:16/10 !important; }
            .featured-content { padding:18px 17px 19px !important; }
            .featured-title { font-size:24px !important; }
            .featured-read-more { margin-left:0; flex-basis:100%; }
            .hero-latest,.hero-videos { padding:17px !important; }
            .hero-videos .hero-video-list { display:flex !important; flex-direction:column; }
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
        /* Consolidated phone layout. Tablet and desktop layouts remain unchanged. */
        @media (max-width: 767px) {
            .orca-home-hero { padding:60px 0 25px !important; }
            .orca-home-hero .orca-hero-container {
                grid-template-columns:minmax(0,1fr) !important;
                grid-template-areas:"featured" "latest" "videos" !important;
                gap:0 !important;
            }
            .orca-home-hero .hero-featured,
            .orca-home-hero .hero-latest,
            .orca-home-hero .hero-videos {
                padding:22px 18px 25px !important;
                border-radius:0 !important;
                box-shadow:none !important;
            }
            .orca-home-hero .hero-featured { grid-column:auto !important; }
            .orca-home-hero .hero-latest {
                grid-column:auto !important;
                border:0 !important;
                border-top:1px solid #e5e7e9 !important;
            }
            .orca-home-hero .hero-videos { border:0 !important; }
            .orca-home-hero .hero-featured .hero-section-heading {
                margin:0 0 14px !important;
                padding-top:0 !important;
            }
            .orca-home-hero .featured-image-wrapper { aspect-ratio:16/10 !important; }
            .orca-home-hero .featured-content { padding:18px 0 20px !important; }
            .orca-home-hero .featured-title { font-size:clamp(22px,6vw,26px) !important; }
            .orca-home-hero .featured-subtitle { font-size:13px !important; }
            .orca-home-hero .featured-read-more { margin-left:0 !important; flex-basis:100%; }
            .orca-home-hero .hero-latest .hero-section-heading,
            .orca-home-hero .hero-videos .hero-section-heading { margin-bottom:10px !important; }
            .orca-home-hero .latest-article-link { gap:11px !important; padding:12px 0 !important; }
            .orca-home-hero .latest-article-image { width:84px !important; flex-basis:84px !important; }
            .orca-home-hero .latest-article-content h3 { font-size:12px !important; }
            .orca-home-hero .hero-video-list {
                display:grid !important;
                grid-template-columns:minmax(0,1fr) !important;
                gap:17px !important;
            }
        }
    </style>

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
                centeredSlides: false,
                loop: editorialSlides.length > 5,
                loopAdditionalSlides: 5,
                spaceBetween: 20,
                speed: 700,
                grabCursor: true,
                watchSlidesProgress: true,
                autoplay: editorialSlides.length > 5 ? {
                    delay: 3000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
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