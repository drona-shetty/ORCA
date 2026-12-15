<style>
    /* ==========================================
   ORCA ARTICLE SLIDER
========================================== */
    .orca-article-slider {
        position: relative;
        width: 100%;
        min-height: 850px;
        height: 100vh;
        overflow: hidden;
        background: #080808;
    }

    /* ==========================================
   BLURRED BACKGROUND
========================================== */
    .slider-background {
        position: absolute;
        inset: -40px;
        overflow: hidden;
        z-index: 0;
    }

    .slider-background-item {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        filter: blur(35px);
        transform: scale(1.15);
        opacity: 0;
        transition:
            opacity 1s ease,
            transform 1.5s ease;
    }

    .slider-background-item.active {
        opacity: 1;
        transform: scale(1.05);
    }

    /* ==========================================
   DARK OVERLAY
========================================== */
    .slider-background-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        background:
            linear-gradient(180deg,
                rgba(0, 0, 0, .70) 0%,
                rgba(0, 0, 0, .45) 50%,
                rgba(0, 0, 0, .85) 100%);
        backdrop-filter: saturate(1.2);
    }

    /* ==========================================
   TOP HEADER
========================================== */
    .orca-slider-top {
        position: absolute;
        top: 50px;
        left: 7vw;
        right: 7vw;
        z-index: 10;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #fff;
    }

    .orca-slider-label {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .orca-slider-counter {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        letter-spacing: 2px;
    }

    .current-slide {
        font-size: 20px;
        font-weight: 600;
    }

    .total-slides {
        opacity: .55;
    }

    /* ==========================================
   SWIPER
========================================== */
    .orca-card-swiper {
        position: relative;
        z-index: 5;
        width: 100%;
        height: 100%;
        padding-top: 120px;
        overflow: visible;
    }

    .orca-card-swiper .swiper-wrapper {
        align-items: center;
    }

    .orca-card-swiper .swiper-slide {
        width: 28vw;
        max-width: 480px;
        min-width: 280px;
        height: 620px;
        transition:
            transform .8s cubic-bezier(.22, .61, .36, 1),
            opacity .8s ease,
            filter .8s ease;
        transform: scale(.82);
        opacity: .5;
        filter: blur(1px);
    }

    /* ==========================================
   ACTIVE CENTER CARD
========================================== */
    .orca-card-swiper .swiper-slide-active {
        transform: scale(1);
        opacity: 1;
        filter: blur(0);
        z-index: 10;
    }

    /* Previous / Next */
    .orca-card-swiper .swiper-slide-prev,
    .orca-card-swiper .swiper-slide-next {
        transform: scale(.86);
        opacity: .65;
    }

    /* ==========================================
   ARTICLE CARD
========================================== */
    .article-card {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        border-radius: 4px;
        background: #111;
        box-shadow:
            0 30px 80px rgba(0, 0, 0, .55);
    }

    /* ==========================================
   IMAGE
========================================== */
    .article-card-image {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .article-card-image::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg,
                rgba(0, 0, 0, .05) 15%,
                rgba(0, 0, 0, .25) 50%,
                rgba(0, 0, 0, .95) 100%);
    }

    .article-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition:
            transform 1.2s cubic-bezier(.22, .61, .36, 1);
    }

    /* Active card image animation */
    .swiper-slide-active .article-card-image img {
        transform: scale(1.08);
    }

    /* ==========================================
   CONTENT
========================================== */
    .article-card-content {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 3;
        padding: 40px;
        color: #fff;
        transform: translateY(20px);
        transition:
            transform .7s ease,
            opacity .7s ease;
    }

    /* Hide some details on side cards */
    .swiper-slide:not(.swiper-slide-active) .article-card-content {
        transform: translateY(80px);
    }

    /* CATEGORY */
    .article-category {
        display: block;
        margin-bottom: 16px;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .7);
    }

    /* TITLE */
    .article-title {
        margin: 0;
        font-size: clamp(25px, 2vw, 38px);
        line-height: 1.1;
        font-weight: 600;
        letter-spacing: -1px;
    }

    .article-title a {
        color: #fff;
        text-decoration: none;
    }

    /* SUBTITLE */
    .article-subtitle {
        margin-top: 18px;
        font-size: 14px;
        line-height: 1.6;
        color: rgba(255, 255, 255, .7);
    }

    /* READ MORE */
    .article-read-more {
        display: inline-flex;
        align-items: center;
        gap: 15px;
        margin-top: 25px;
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 2px;
        text-decoration: none;
        border-bottom: 1px solid rgba(255, 255, 255, .5);
        padding-bottom: 10px;
        transition: all .3s ease;
    }

    .article-read-more span {
        font-size: 20px;
        transition: transform .3s ease;
    }

    .article-read-more:hover span {
        transform: translateX(5px);
    }

    /* ==========================================
   SIDE CARD CONTENT
========================================== */
    .swiper-slide:not(.swiper-slide-active) .article-subtitle,
    .swiper-slide:not(.swiper-slide-active) .article-read-more {
        opacity: 0;
    }

    /* ==========================================
   NAVIGATION
========================================== */
    .orca-slider-navigation {
        position: absolute;
        z-index: 20;
        left: 50%;
        bottom: 45px;
        transform: translateX(-50%);
        display: flex;
        align-items: center;
        gap: 25px;
    }

    /* BUTTONS */
    .orca-slider-prev,
    .orca-slider-next {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .5);
        background: rgba(0, 0, 0, .25);
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all .3s ease;
    }

    .orca-slider-prev:hover,
    .orca-slider-next:hover {
        background: #fff;
        color: #000;
    }

    /* ==========================================
   PROGRESS BAR
========================================== */
    .orca-slider-progress {
        width: 180px;
        height: 2px;
        background: rgba(255, 255, 255, .25);
        overflow: hidden;
    }

    .orca-slider-progress-bar {
        width: 0%;
        height: 100%;
        background: #fff;
        transition: width .6s ease;
    }

    /* ==========================================
   TABLET
========================================== */
    @media (max-width: 991px) {
        .orca-card-swiper .swiper-slide {
            width: 42vw;
            height: 580px;
        }
    }

    /* ==========================================
   MOBILE
========================================== */
    @media (max-width: 767px) {
        .orca-article-slider {
            min-height: 750px;
        }

        .orca-slider-top {
            top: 25px;
            left: 20px;
            right: 20px;
        }

        .orca-card-swiper {
            padding-top: 80px;
        }

        .orca-card-swiper .swiper-slide {
            width: 78vw;
            height: 570px;
            transform: scale(.88);
            opacity: .4;
        }

        .orca-card-swiper .swiper-slide-active {
            transform: scale(1);
            opacity: 1;
        }

        .article-card-content {
            padding: 25px;
        }

        .article-title {
            font-size: 28px;
        }

        .orca-slider-navigation {
            bottom: 25px;
        }

        .orca-slider-progress {
            width: 100px;
        }
    }
</style>
@php
    /*
    |--------------------------------------------------------------------------
    | SLIDER ARTICLES
    |--------------------------------------------------------------------------
    */
    $sliderArticles = collect();

    // Category 23
    $sliderArticles = $sliderArticles->merge(
        App\Models\Article::select(
            'id',
            'category',
            'title',
            'slug',
            'subtitle',
            'title_image',
            'introduction',
            'created_at',
        )
            ->where('category', 23)
            ->where('status', 'approved')
            ->latest('created_at')
            ->take(3)
            ->get(),
    );

    // Category 38
    $sliderArticles = $sliderArticles->merge(
        App\Models\Article::select(
            'id',
            'category',
            'title',
            'slug',
            'subtitle',
            'title_image',
            'introduction',
            'created_at',
        )
            ->where('category', 38)
            ->where('status', 'approved')
            ->latest('created_at')
            ->take(2)
            ->get(),
    );

    // Latest article from selected categories
    $categories = [18, 22, 21, 36, 27, 26, 35];
    foreach ($categories as $categoryId) {
        $article = App\Models\Article::select(
            'id',
            'category',
            'title',
            'slug',
            'subtitle',
            'title_image',
            'introduction',
            'created_at',
        )
            ->where('category', $categoryId)
            ->where('status', 'approved')
            ->latest('created_at')
            ->first();
        if ($article) {
            $sliderArticles->push($article);
        }
    }
@endphp

<section class="orca-article-slider">

    {{-- ==========================================
        BLURRED BACKGROUND
    =========================================== --}}
    <div class="slider-background">
        @foreach ($sliderArticles as $article)
            <div class="slider-background-item {{ $loop->index === 0 ? 'active' : '' }}" data-index="{{ $loop->index }}"
                style="
                    background-image:
                    url('{{ asset('images/article/' . $article->title_image) }}');
                ">
            </div>
        @endforeach
    </div>

    {{-- Dark Overlay --}}
    <div class="slider-background-overlay"></div>

    {{-- ==========================================
        HEADER
    =========================================== --}}
    <div class="orca-slider-top">
        <div class="orca-slider-label">
            FEATURED STORIES
        </div>

        <div class="orca-slider-counter">
            <span class="current-slide">
                01
            </span>
            <span class="counter-divider">
                /
            </span>
            <span class="total-slides">
                {{ str_pad($sliderArticles->count(), 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>

    {{-- ==========================================
        SWIPER
    =========================================== --}}
    <div class="swiper orca-card-swiper">
        <div class="swiper-wrapper">

            @foreach ($sliderArticles as $article)
                <div class="swiper-slide" data-background="{{ asset('images/article/' . $article->title_image) }}">

                    <article class="article-card">

                        {{-- IMAGE --}}
                        <div class="article-card-image">
                            <img src="{{ asset('images/article/' . $article->title_image) }}"
                                alt="{{ $article->title }}">
                        </div>

                        {{-- CONTENT --}}
                        <div class="article-card-content">

                            {{-- Category --}}
                            @php
                                $category = App\Models\Category::find($article->category);
                            @endphp

                            @if ($category)
                                <span class="article-category">
                                    {{ $category->name }}
                                </span>
                            @endif

                            {{-- TITLE --}}
                            <h2 class="article-title">
                                <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h2>

                            {{-- SUBTITLE --}}
                            @if ($article->subtitle)
                                <p class="article-subtitle">
                                    {{ $article->subtitle }}
                                </p>
                            @endif

                            {{-- READ ARTICLE --}}
                            <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}"
                                class="article-read-more">
                                READ ARTICLE
                                <span>
                                    →
                                </span>
                            </a>

                        </div>

                    </article>

                </div>
            @endforeach

        </div>
    </div>

    {{-- ==========================================
        NAVIGATION
    =========================================== --}}
    <div class="orca-slider-navigation">
        <button class="orca-slider-prev">
            <span>←</span>
        </button>

        <div class="orca-slider-progress">
            <div class="orca-slider-progress-bar"></div>
        </div>

        <button class="orca-slider-next">
            <span>→</span>
        </button>
    </div>

</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const backgrounds = document.querySelectorAll(
            '.slider-background-item'
        );
        const currentSlide = document.querySelector(
            '.current-slide'
        );
        const progressBar = document.querySelector(
            '.orca-slider-progress-bar'
        );
        const totalSlides = backgrounds.length;

        const swiper = new Swiper('.orca-card-swiper', {
            slidesPerView: 'auto',
            centeredSlides: true,
            spaceBetween: 35,
            loop: true,
            speed: 900,
            grabCursor: true,
            watchSlidesProgress: true,
            navigation: {
                nextEl: '.orca-slider-next',
                prevEl: '.orca-slider-prev',
            },

            autoplay: {
                delay: 7000,
                disableOnInteraction: false,
            },

            breakpoints: {
                320: {
                    spaceBetween: 15,
                },
                768: {
                    spaceBetween: 25,
                },
                1200: {
                    spaceBetween: 35,
                }
            },

            on: {
                init: function() {
                    updateSlider(this);
                },

                slideChangeTransitionStart: function() {
                    updateSlider(this);
                }
            }
        });

        function updateSlider(swiper) {
            const index = swiper.realIndex;

            /*
            |--------------------------------------------------------------------------
            | UPDATE BACKGROUND
            |--------------------------------------------------------------------------
            */
            backgrounds.forEach(function(background) {
                background.classList.remove('active');
            });

            if (backgrounds[index]) {
                backgrounds[index].classList.add('active');
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE COUNTER
            |--------------------------------------------------------------------------
            */
            if (currentSlide) {
                currentSlide.textContent =
                    String(index + 1).padStart(2, '0');
            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE PROGRESS
            |--------------------------------------------------------------------------
            */
            if (progressBar && totalSlides > 0) {
                const progress =
                    ((index + 1) / totalSlides) * 100;
                progressBar.style.width =
                    progress + '%';
            }
        }

    });
</script>
