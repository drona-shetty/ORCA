<style>
    /* =========================================
   SWIPEFLOW STYLE SLIDER
========================================= */
    .swipeflow-slider-section {
        position: relative;
        width: 100%;
        height: 100vh;
        min-height: 700px;
        overflow: hidden;
        background: #000;
    }

    .swipeflow-swiper {
        width: 100%;
        height: 100%;
    }

    .swipeflow-swiper .swiper-wrapper {
        width: 100%;
        height: 100%;
    }

    .swipeflow-swiper .swiper-slide {
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    /* =========================================
   SLIDE
========================================= */
    .swipeflow-slide {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    /* =========================================
   IMAGE
========================================= */
    .swipeflow-image {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .swipeflow-image::after {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(90deg,
                rgba(0, 0, 0, 0.75) 0%,
                rgba(0, 0, 0, 0.45) 40%,
                rgba(0, 0, 0, 0.05) 75%,
                rgba(0, 0, 0, 0) 100%);
    }

    .swipeflow-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.12);
        transition:
            transform 8s cubic-bezier(.2, .7, .2, 1);
    }

    /* Active Image Zoom */
    .swiper-slide-active .swipeflow-image img {
        transform: scale(1);
    }

    /* =========================================
   OVERLAY
========================================= */
    .swipeflow-overlay {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(180deg,
                rgba(0, 0, 0, .15) 0%,
                rgba(0, 0, 0, .05) 40%,
                rgba(0, 0, 0, .65) 100%);
        z-index: 1;
    }

    /* =========================================
   CONTENT
========================================= */
    .swipeflow-content {
        position: relative;
        z-index: 5;
        width: min(850px, 90%);
        padding-top: 22vh;
        margin-left: 8vw;
        color: #fff;
    }

    .swipeflow-category {
        display: inline-flex;
        margin-bottom: 25px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        opacity: .8;
    }

    .swipeflow-title {
        margin: 0;
        max-width: 850px;
        font-size: clamp(42px, 6vw, 100px);
        line-height: .95;
        font-weight: 600;
        letter-spacing: -3px;
    }

    .swipeflow-title a {
        color: #fff;
        text-decoration: none;
        transition: opacity .3s ease;
    }

    .swipeflow-title a:hover {
        opacity: .75;
    }

    .swipeflow-subtitle {
        max-width: 600px;
        margin-top: 30px;
        font-size: clamp(16px, 1.3vw, 21px);
        line-height: 1.6;
        color: rgba(255, 255, 255, .75);
    }

    /* =========================================
   READ MORE
========================================= */
    .swipeflow-read-more {
        display: inline-flex;
        align-items: center;
        gap: 25px;
        margin-top: 40px;
        padding-bottom: 12px;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 2px;
        text-decoration: none;
        border-bottom: 1px solid rgba(255, 255, 255, .5);
        transition: all .3s ease;
    }

    .swipeflow-arrow {
        font-size: 22px;
        transition: transform .3s ease;
    }

    .swipeflow-read-more:hover {
        border-color: #fff;
    }

    .swipeflow-read-more:hover .swipeflow-arrow {
        transform: translateX(8px);
    }

    /* =========================================
   LARGE SLIDE NUMBER
========================================= */
    .swipeflow-number {
        position: absolute;
        right: 7vw;
        top: 50%;
        transform: translateY(-50%);
        z-index: 5;
        font-size: clamp(100px, 15vw, 260px);
        font-weight: 600;
        line-height: 1;
        color: rgba(255, 255, 255, .12);
        pointer-events: none;
    }

    /* =========================================
   NAVIGATION
========================================= */
    .swipeflow-navigation {
        position: absolute;
        z-index: 20;
        right: 7vw;
        bottom: 60px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .swipeflow-prev,
    .swipeflow-next {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .5);
        background: rgba(0, 0, 0, .15);
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        transition: all .35s ease;
    }

    .swipeflow-prev:hover,
    .swipeflow-next:hover {
        background: #fff;
        color: #000;
        transform: scale(1.08);
    }

    /* =========================================
   PAGINATION
========================================= */
    .swipeflow-pagination {
        display: flex;
        gap: 8px;
    }

    .swipeflow-pagination .swiper-pagination-bullet {
        width: 8px;
        height: 8px;
        margin: 0 !important;
        background: #fff;
        opacity: .35;
        transition: all .4s ease;
    }

    .swipeflow-pagination .swiper-pagination-bullet-active {
        width: 35px;
        border-radius: 10px;
        opacity: 1;
    }

    /* =========================================
   COUNTER
========================================= */
    .swipeflow-counter {
        position: absolute;
        z-index: 20;
        left: 8vw;
        bottom: 75px;
        display: flex;
        align-items: center;
        gap: 15px;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 2px;
    }

    .counter-line {
        width: 70px;
        height: 1px;
        background: rgba(255, 255, 255, .5);
    }

    /* =========================================
   TABLET
========================================= */
    @media (max-width: 991px) {
        .swipeflow-slider-section {
            min-height: 650px;
        }

        .swipeflow-content {
            margin-left: 6vw;
            padding-top: 25vh;
        }

        .swipeflow-number {
            right: 5vw;
            opacity: .6;
        }

        .swipeflow-navigation {
            right: 6vw;
        }

        .swipeflow-counter {
            left: 6vw;
        }
    }

    /* =========================================
   MOBILE
========================================= */
    @media (max-width: 767px) {
        .swipeflow-slider-section {
            height: 100svh;
            min-height: 600px;
        }

        .swipeflow-image::after {
            background:
                linear-gradient(180deg,
                    rgba(0, 0, 0, .15) 0%,
                    rgba(0, 0, 0, .25) 35%,
                    rgba(0, 0, 0, .85) 100%);
        }

        .swipeflow-content {
            width: calc(100% - 40px);
            margin-left: 20px;
            padding-top: 45vh;
        }

        .swipeflow-title {
            font-size: clamp(38px, 11vw, 60px);
            letter-spacing: -1.5px;
        }

        .swipeflow-subtitle {
            margin-top: 18px;
            font-size: 15px;
        }

        .swipeflow-number {
            top: 18%;
            right: 20px;
            transform: none;
            font-size: 90px;
        }

        .swipeflow-navigation {
            right: 20px;
            bottom: 30px;
            gap: 10px;
        }

        .swipeflow-prev,
        .swipeflow-next {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }

        .swipeflow-pagination {
            display: none;
        }

        .swipeflow-counter {
            left: 20px;
            bottom: 45px;
        }

        .counter-line {
            width: 40px;
        }
    }
</style>
{{-- =========================================
    SWIPEFLOW STYLE ARTICLE SLIDER
========================================= --}}
@php
    /*
    |--------------------------------------------------------------------------
    | Get Slider Articles
    |--------------------------------------------------------------------------
    */
    $sliderArticles = collect();
    /*
    | Featured Category
    */
    $featuredArticles = App\Models\Article::select(
        'id',
        'category',
        'read_time',
        'title',
        'slug',
        'subtitle',
        'title_image',
        'created_at',
        'introduction',
    )
        ->where('category', 23)
        ->where('status', 'approved')
        ->latest('created_at')
        ->take(3)
        ->get();
    $sliderArticles = $sliderArticles->merge($featuredArticles);
    /*
    | Second Category
    */
    $secondArticles = App\Models\Article::select(
        'id',
        'category',
        'read_time',
        'title',
        'slug',
        'subtitle',
        'title_image',
        'created_at',
        'introduction',
    )
        ->where('category', 38)
        ->where('status', 'approved')
        ->latest('created_at')
        ->take(2)
        ->get();
    $sliderArticles = $sliderArticles->merge($secondArticles);
    /*
    | Latest Article From Each Category
    */
    $categories = [18, 22, 21, 36, 27, 26, 35];
    foreach ($categories as $categoryId) {
        $article = App\Models\Article::select(
            'id',
            'category',
            'read_time',
            'title',
            'slug',
            'subtitle',
            'title_image',
            'created_at',
            'introduction',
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

<section class="swipeflow-slider-section">
    <div class="swiper swipeflow-swiper">
        <div class="swiper-wrapper">
            @foreach ($sliderArticles as $article)
                <div class="swiper-slide">
                    <article class="swipeflow-slide">
                        {{-- Background Image --}}
                        <div class="swipeflow-image">
                            <img src="{{ asset('images/article/' . $article->title_image) }}" alt="{{ $article->title }}">
                        </div>

                        {{-- Dark Overlay --}}
                        <div class="swipeflow-overlay"></div>

                        {{-- Content --}}
                        <div class="swipeflow-content">
                            {{-- Category --}}
                            @if ($article->category)
                                @php
                                    $category = App\Models\Category::find($article->category);
                                @endphp
                                @if ($category)
                                    <div class="swipeflow-category">
                                        {{ $category->name }}
                                    </div>
                                @endif
                            @endif

                            {{-- Title --}}
                            <h2 class="swipeflow-title">
                                <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}">
                                    {{ $article->title }}
                                </a>
                            </h2>

                            {{-- Subtitle --}}
                            @if ($article->subtitle)
                                <p class="swipeflow-subtitle">
                                    {{ $article->subtitle }}
                                </p>
                            @endif

                            {{-- Read More --}}
                            <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}"
                                class="swipeflow-read-more">
                                <span>READ ARTICLE</span>
                                <span class="swipeflow-arrow">
                                    →
                                </span>
                            </a>
                        </div>

                        {{-- Slide Number --}}
                        <div class="swipeflow-number">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </div>

                    </article>
                </div>
            @endforeach
        </div>

        {{-- Navigation --}}
        <div class="swipeflow-navigation">
            <button class="swipeflow-prev" aria-label="Previous slide">
                <span>←</span>
            </button>

            <div class="swipeflow-pagination"></div>

            <button class="swipeflow-next" aria-label="Next slide">
                <span>→</span>
            </button>
        </div>

        {{-- Slide Counter --}}
        <div class="swipeflow-counter">
            <span class="current-slide">
                01
            </span>
            <span class="counter-line"></span>
            <span class="total-slides">
                {{ str_pad($sliderArticles->count(), 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const currentSlide = document.querySelector('.current-slide');
        const swiper = new Swiper('.swipeflow-swiper', {
            speed: 1200,
            effect: 'slide',
            loop: true,
            grabCursor: true,
            autoplay: {
                delay: 8000,
                disableOnInteraction: false,
            },
            keyboard: {
                enabled: true,
            },
            navigation: {
                nextEl: '.swipeflow-next',
                prevEl: '.swipeflow-prev',
            },
            pagination: {
                el: '.swipeflow-pagination',
                clickable: true,
            },
            on: {
                init: function() {
                    updateSlideCounter(this);
                },
                slideChange: function() {
                    updateSlideCounter(this);
                }
            }
        });

        function updateSlideCounter(swiper) {
            if (!currentSlide) return;
            let number = swiper.realIndex + 1;
            currentSlide.textContent =
                String(number).padStart(2, '0');
        }
    });
</script>
