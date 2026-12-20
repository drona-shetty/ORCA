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

        .orca-home-hero {
            position:relative; isolation:isolate; overflow:hidden;
            padding:clamp(42px,5vw,76px) 0 !important;
            background:
                radial-gradient(ellipse at 8% 8%,rgba(227,31,36,.22),transparent 34%),
                radial-gradient(ellipse at 92% 88%,rgba(117,20,29,.34),transparent 38%),
                linear-gradient(128deg,#111318 0%,#202127 52%,#121317 100%) !important;
        }
        .orca-home-hero:before {
            content:""; position:absolute; z-index:-1; inset:0; opacity:.13;
            background-image:linear-gradient(rgba(255,255,255,.08) 1px,transparent 1px),
                linear-gradient(90deg,rgba(255,255,255,.08) 1px,transparent 1px);
            background-size:42px 42px;
        }
        .orca-hero-container { position:relative; gap:clamp(20px,2.2vw,34px) !important; }
        .hero-featured,.hero-latest,.hero-videos {
            min-width:0; padding:22px; border:1px solid rgba(255,255,255,.12);
            border-radius:4px; background:rgba(255,255,255,.97);
            box-shadow:0 22px 55px rgba(0,0,0,.22);
        }
        .hero-section-heading {
            border-bottom-color:#e31f24 !important;
            margin-bottom:16px !important; padding-bottom:14px !important;
        }
        .hero-section-heading h2 {
            font-family:Montserrat,Arial,sans-serif !important;
            font-size:clamp(21px,1.8vw,27px) !important; letter-spacing:-.6px;
        }
        .hero-heading-line,.orca-cicm-podcast-section .section-heading-line { background:#e31f24 !important; }
        .featured-image-wrapper { aspect-ratio:5/3; background:#191a1e; }
        .featured-image { transition:transform .8s cubic-bezier(.2,.7,.2,1),filter .5s ease; }
        .featured-article-link:hover .featured-image { transform:scale(1.045); filter:saturate(1.08); }
        .featured-content { padding-top:20px !important; }
        .hero-category,.featured-read-more,.latest-article-number { color:#e31f24 !important; }
        .featured-title {
            font-family:Montserrat,Arial,sans-serif !important; color:#17191e !important;
            font-size:clamp(25px,2.25vw,36px) !important; line-height:1.18 !important;
        }
        .featured-subtitle { color:#626975 !important; }
        .latest-article-card { border-bottom-color:#e7e8eb !important; }
        .latest-article-content h3,.hero-video-title {
            font-family:Montserrat,Arial,sans-serif !important; color:#20232a !important;
        }
        .latest-article-link:hover h3 { color:#e31f24 !important; }
        .latest-article-image,.hero-video-frame { border-radius:3px; }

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