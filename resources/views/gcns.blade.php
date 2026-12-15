@extends('web')
@section('title', 'Global Conference on New Sinology (GCNS) | ORCA')
@section('meta_keywords', 'GCNS, ORCA, China research, Asia studies, academic conference')
@section('meta_description', 'GCNS by ORCA brings together global scholars and policymakers to discuss China and Asia.')
@section('meta')
    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="GCNS | ORCA Global Conference on New Sinology">
    <meta property="og:description"
        content="GCNS by ORCA brings together global scholars and policymakers to discuss China and Asia.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('gcns25/images/gcns-ww.png') }}">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="GCNS | ORCA">
    <meta name="twitter:description"
        content="GCNS by ORCA brings together global scholars and policymakers to discuss China and Asia.">
    <meta name="twitter:image" content="{{ asset('gcns25/images/gcns-ww.png') }}">
    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "Global Conference on New Sinology (GCNS)",
        "url": "{{ url()->current() }}",
        "description": "The Global Conference on New Sinology (GCNS) is ORCA's flagship annual conference on China studies, Chinese politics, international relations and strategic affairs.",
        "publisher": {
            "@type": "Organization",
            "name": "Organisation for Research on China and Asia (ORCA)",
            "url": "{{ url('/') }}"
        },
        "mainEntity": {
            "@type": "ItemList",
            "name": "GCNS Editions",
            "itemListElement": [
                {
                    "@type": "Event",
                    "name": "GCNS 2025",
                    "url": "{{ url('/pages/gcns2025') }}"
                },
                {
                    "@type": "Event",
                    "name": "GCNS 2024",
                    "url": "{{ url('/pages/gcns2024') }}"
                },
                {
                    "@type": "Event",
                    "name": "GCNS 2023",
                    "url": "{{ url('/pages/gcns2023') }}"
                }
            ]
        }
    }
    </script>
@endsection
@section('content')
@php
    $gcns = [
        [
            'year' => '2026',
            'title' => 'Zìlì Gēngshēng in an Era of Great Changes Unseen',
            'description' => 'The Global Conference on New Sinology 2026 was held on 28–29 September 2026 at the India International Centre, New Delhi.',
            'url' => '/pages/gcns2026',
            'image' => asset('gcns/img/GCNS 2026  Poster.png'),
            'status' => 'Fourth Edition',
        ],
        [
            'year' => '2025',
            'title' => 'China’s Dream for a New Mandate of Power',
            'description' => 'Held on 23–24 September 2025 at the India International Centre, New Delhi.',
            'url' => '/pages/gcns2025',
            'image' => asset('images/event/media/IMG_6571_(1).jpg'),
            'status' => 'Third Edition',
        ],
        [
            'year' => '2024',
            'title' => 'The Art of Power in Zhongnanhai',
            'description' => 'Held on 26–27 September 2024 at The Grand, New Delhi.',
            'url' => '/pages/gcns2024',
            'image' => asset('images/event/media/IMG_2096.JPG'),
            'status' => 'Second Edition',
        ],
        [
            'year' => '2023',
            'title' => 'China’s Superpower Ambitions in the New Era',
            'description' => 'The inaugural GCNS conference was held on 25–26 September 2023 at The Grand, New Delhi.',
            'url' => '/pages/gcns2023',
            'image' => asset('images/event/media/IMG_0165-min.JPG'),
            'status' => 'Inaugural Edition',
        ],
    ];
    $media_files = App\Models\Event\Media::whereIn('gcns', [2025, 2024, 2023])
        ->orderBy('sequence_no', 'asc')
        ->paginate(15);
    $reports = [
        [
            'year' => '2025',
            'title' => 'China’s Strategic Ambitions and Global Influence',
            'description' => 'Comprehensive coverage of discussions and insights from the third edition of GCNS.',
            'url' => 'https://orcasia.org/allfiles/ORCA%27s%20GCNS_2025%20Conference%20Report.pdf',
        ],
        [
            'year' => '2024',
            'title' => 'The Art of Power in Zhongnanhai',
            'description' => 'Proceedings and analyses focused on Zhongnanhai and elite Chinese politics.',
            'url' => "https://orcasia.org/allfiles/ORCA's_GCNS_2024_Report.pdf",
        ],
        [
            'year' => '2023',
            'title' => 'GCNS Inaugural Conference Report',
            'description' => 'Insights and strategic discussions from the inaugural GCNS conference.',
            'url' => 'https://orcasia.org/allfiles/GCNS_2023_Report.pdf',
        ],
        [
            'year' => '2026',
            'title' => 'Zìlì Gēngshēng',
            'description' => 'Conference report examining an era of great changes unseen.',
            'url' => 'https://orcasia.org/pdf/ORCA%20GCNS%202026%20Conference%20Report.pdf',
        ],
    ];
@endphp
<style>
/* =========================================================
   ORCA GCNS LANDING PAGE
========================================================= */
.gcns-page {
    --gcns-red: #a52a35;
    --gcns-red-dark: #81212a;
    --gcns-dark: #191a1e;
    --gcns-text: #343434;
    --gcns-muted: #777;
    --gcns-light: #f6f6f4;
    --gcns-border: #e9e8e5;
    color: var(--gcns-text);
    overflow: hidden;
}
.gcns-page img {
    max-width: 100%;
}
.gcns-page a {
    text-decoration: none;
}
/* Common heading */
.gcns-heading {
    max-width: 760px;
    margin: 0 auto 48px;
    text-align: center;
}
.gcns-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    color: var(--gcns-red);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}
.gcns-eyebrow::before,
.gcns-eyebrow::after {
    content: "";
    width: 24px;
    height: 1px;
    background: var(--gcns-red);
    opacity: .6;
}
.gcns-heading h2 {
    margin: 0 0 15px;
    color: var(--gcns-dark);
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -1.5px;
}
.gcns-heading h2 span {
    color: var(--gcns-red);
}
.gcns-heading p {
    max-width: 650px;
    margin: 0 auto;
    color: var(--gcns-muted);
    font-size: 15px;
    line-height: 1.8;
}
/* =========================================================
   HERO
========================================================= */
.gcns-hero {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 690px;
    padding: 110px 0 100px;
    overflow: hidden;
    isolation: isolate;
    background: #171719;
}
.gcns-hero-video,
.gcns-hero-overlay {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
}
.gcns-hero-video {
    z-index: -2;
    object-fit: cover;
    object-position: center;
}
.gcns-hero-overlay {
    z-index: -1;
    background:
        linear-gradient(90deg,
            rgba(13, 14, 17, .94) 0%,
            rgba(13, 14, 17, .78) 48%,
            rgba(13, 14, 17, .35) 100%),
        linear-gradient(0deg,
            rgba(13, 14, 17, .45),
            transparent 60%);
}
.gcns-hero-content {
    max-width: 850px;
    color: #fff;
}
.gcns-branding {
    display: flex;
    align-items: center;
    gap: 25px;
    margin-bottom: 50px;
}
.gcns-branding a {
    display: inline-flex;
    align-items: center;
}
.gcns-branding img {
    width: auto;
    max-width: 155px;
    height: 55px;
    object-fit: contain;
}
.gcns-brand-divider {
    height: 48px;
    width: 1px;
    background: rgba(255,255,255,.45);
}
.gcns-hero .gcns-eyebrow {
    color: #e6b3b5;
    margin-bottom: 20px;
}
.gcns-hero .gcns-eyebrow::before,
.gcns-hero .gcns-eyebrow::after {
    background: #e6b3b5;
}
.gcns-hero h1 {
    max-width: 800px;
    margin: 0 0 24px;
    color: #fff;
    font-size: clamp(43px, 6vw, 72px);
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -2.5px;
}
.gcns-hero h1 span {
    color: #e5a6aa;
}
.gcns-hero-description {
    max-width: 690px;
    margin-bottom: 35px;
    color: rgba(255,255,255,.78);
    font-size: 17px;
    line-height: 1.85;
}
.gcns-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}
.gcns-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    min-height: 49px;
    padding: 13px 25px;
    border: 1px solid transparent;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    transition: all .3s ease;
}
.gcns-btn-primary {
    background: var(--gcns-red);
    color: #fff;
}
.gcns-btn-primary:hover {
    background: var(--gcns-red-dark);
    color: #fff;
    transform: translateY(-3px);
}
.gcns-btn-outline {
    border-color: rgba(255,255,255,.55);
    color: #fff;
    background: transparent;
}
.gcns-btn-outline:hover {
    background: #fff;
    color: var(--gcns-dark);
    border-color: #fff;
    transform: translateY(-3px);
}
/* =========================================================
   INTRO STRIP
========================================================= */
.gcns-intro-strip {
    position: relative;
    z-index: 2;
    margin-top: -1px;
    padding: 35px 0;
    background: var(--gcns-red);
    color: #fff;
}
.gcns-intro-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;
}
.gcns-intro-label {
    flex-shrink: 0;
    color: rgba(255,255,255,.7);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}
.gcns-intro-text {
    max-width: 750px;
    margin: 0;
    font-size: 16px;
    font-weight: 500;
    line-height: 1.7;
}
/* =========================================================
   EDITIONS
========================================================= */
.gcns-editions {
    padding: 105px 0 110px;
    background: #fff;
}
.gcns-slider-wrapper {
    position: relative;
}
.gcnsSwiper {
    padding: 10px 5px 60px;
}
.gcnsSwiper .swiper-slide {
    height: auto;
}
.gcns-edition-card {
    display: grid;
    grid-template-columns: 44% 56%;
    height: 100%;
    min-height: 390px;
    overflow: hidden;
    border: 1px solid var(--gcns-border);
    border-radius: 9px;
    background: #fff;
    transition: box-shadow .35s ease;
}
.gcns-edition-card:hover {
    box-shadow: 0 18px 45px rgba(0,0,0,.09);
}
.gcns-edition-image {
    position: relative;
    min-height: 390px;
    overflow: hidden;
    background: #eee;
}
.gcns-edition-image img {
    width: 100%;
    height: 100%;
    min-height: 390px;
    object-fit: cover;
    transition: transform .7s ease;
}
.gcns-edition-card:hover .gcns-edition-image img {
    transform: scale(1.045);
}
.gcns-edition-year {
    position: absolute;
    top: 20px;
    left: 20px;
    padding: 9px 15px;
    border-radius: 3px;
    background: var(--gcns-red);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
}
.gcns-edition-content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding: 45px 48px;
}
.gcns-edition-label {
    margin-bottom: 18px;
    color: var(--gcns-red);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}
.gcns-edition-content h3 {
    margin: 0 0 18px;
    color: var(--gcns-dark);
    font-size: clamp(25px, 3vw, 35px);
    font-weight: 700;
    line-height: 1.25;
    letter-spacing: -.7px;
}
.gcns-edition-content p {
    margin: 0 0 28px;
    color: var(--gcns-muted);
    font-size: 14px;
    line-height: 1.9;
}
.gcns-edition-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--gcns-red);
    color: var(--gcns-red);
    font-size: 13px;
    font-weight: 700;
    transition: gap .3s ease;
}
.gcns-edition-link:hover {
    gap: 19px;
    color: var(--gcns-red-dark);
}
.gcns-edition-navigation {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    position: absolute;
    right: 5px;
    bottom: 5px;
    z-index: 5;
}
.gcns-edition-navigation button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 39px;
    height: 39px;
    border: 1px solid var(--gcns-border);
    border-radius: 50%;
    background: #fff;
    color: var(--gcns-dark);
    cursor: pointer;
    transition: all .3s ease;
}
.gcns-edition-navigation button:hover {
    background: var(--gcns-red);
    border-color: var(--gcns-red);
    color: #fff;
}
.gcns-editions-pagination {
    position: absolute;
    bottom: 15px !important;
    left: 0 !important;
    width: calc(100% - 115px) !important;
    text-align: left;
}
.gcns-editions-pagination .swiper-pagination-bullet-active {
    width: 25px;
    border-radius: 5px;
    background: var(--gcns-red);
}
/* =========================================================
   GALLERY
========================================================= */
.gcns-gallery {
    padding: 100px 0 105px;
    background: var(--gcns-light);
}
.gcns-gallery .gcns-heading {
    margin-bottom: 45px;
}
.gallerySwiper {
    padding: 15px 0 55px;
}
.gallerySwiper .swiper-slide {
    width: 390px;
    height: 290px;
    transition: transform .4s ease, opacity .4s ease;
}
.gcns-gallery-card {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: 7px;
    background: #ddd;
}
.gcns-gallery-card a {
    display: block;
    width: 100%;
    height: 100%;
}
.gcns-gallery-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .65s ease;
}
.gcns-gallery-card:hover img {
    transform: scale(1.07);
}
.gcns-gallery-card::after {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: linear-gradient(0deg, rgba(0,0,0,.3), transparent 50%);
}
.gcns-gallery .swiper-pagination-bullet-active {
    background: var(--gcns-red);
}
/* =========================================================
   IMPACT
========================================================= */
.gcns-impact {
    padding: 100px 0;
    background: #fff;
}
.gcns-impact-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    border-top: 1px solid var(--gcns-border);
    border-bottom: 1px solid var(--gcns-border);
}
.gcns-impact-item {
    position: relative;
    padding: 42px 25px;
    text-align: center;
}
.gcns-impact-item:not(:last-child)::after {
    content: "";
    position: absolute;
    top: 25%;
    right: 0;
    width: 1px;
    height: 50%;
    background: var(--gcns-border);
}
.gcns-impact-item h3 {
    margin: 0 0 12px;
    color: var(--gcns-red);
    font-size: clamp(36px, 4vw, 48px);
    font-weight: 700;
    letter-spacing: -2px;
}
.gcns-impact-item p {
    margin: 0;
    color: var(--gcns-muted);
    font-size: 12px;
    font-weight: 600;
    letter-spacing: .7px;
    text-transform: uppercase;
}
/* =========================================================
   REPORTS
========================================================= */
.gcns-reports {
    padding: 100px 0 110px;
    background: var(--gcns-light);
}
.gcns-report-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}
.gcns-report-card {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 22px;
    padding: 30px;
    border: 1px solid var(--gcns-border);
    border-radius: 7px;
    background: #fff;
    transition: all .3s ease;
}
.gcns-report-card:hover {
    border-color: rgba(165,42,53,.4);
    box-shadow: 0 12px 30px rgba(0,0,0,.055);
    transform: translateY(-3px);
}
.gcns-report-icon {
    display: flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    width: 55px;
    height: 65px;
    border-radius: 5px;
    background: #f8eeee;
    color: var(--gcns-red);
    font-size: 23px;
}
.gcns-report-content {
    flex: 1;
}
.gcns-report-year {
    display: block;
    margin-bottom: 7px;
    color: var(--gcns-red);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.7px;
    text-transform: uppercase;
}
.gcns-report-content h3 {
    margin: 0 0 10px;
    color: var(--gcns-dark);
    font-size: 19px;
    font-weight: 700;
    line-height: 1.4;
}
.gcns-report-content p {
    margin: 0 0 17px;
    color: var(--gcns-muted);
    font-size: 13px;
    line-height: 1.7;
}
.gcns-report-download {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--gcns-red);
    font-size: 12px;
    font-weight: 700;
    transition: gap .3s ease;
}
.gcns-report-download:hover {
    gap: 15px;
    color: var(--gcns-red-dark);
}
/* =========================================================
   RESPONSIVE
========================================================= */
@media(max-width: 991px) {
    .gcns-hero {
        min-height: 610px;
    }
    .gcns-edition-content {
        padding: 30px;
    }
    .gcns-edition-card {
        grid-template-columns: 42% 58%;
    }
    .gcns-impact-item {
        padding: 35px 15px;
    }
}
@media(max-width: 767px) {
    .gcns-hero {
        min-height: 630px;
        padding: 85px 0 75px;
    }
    .gcns-hero-overlay {
        background: rgba(13,14,17,.78);
    }
    .gcns-branding {
        gap: 17px;
        margin-bottom: 40px;
    }
    .gcns-branding img {
        max-width: 115px;
        height: 43px;
    }
    .gcns-hero h1 {
        font-size: 43px;
        letter-spacing: -1.5px;
    }
    .gcns-hero-description {
        font-size: 15px;
    }
    .gcns-intro-inner {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }
    .gcns-editions,
    .gcns-gallery,
    .gcns-impact,
    .gcns-reports {
        padding: 75px 0;
    }
    .gcns-heading {
        margin-bottom: 35px;
    }
    .gcns-edition-card {
        display: flex;
        flex-direction: column;
    }
    .gcns-edition-image,
    .gcns-edition-image img {
        min-height: 250px;
        height: 250px;
    }
    .gcns-edition-content {
        padding: 30px 25px 35px;
    }
    .gcns-edition-content h3 {
        font-size: 27px;
    }
    .gallerySwiper .swiper-slide {
        width: 80%;
        height: 260px;
    }
    .gcns-impact-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .gcns-impact-item:nth-child(2)::after {
        display: none;
    }
    .gcns-impact-item:nth-child(-n+2) {
        border-bottom: 1px solid var(--gcns-border);
    }
    .gcns-report-grid {
        grid-template-columns: 1fr;
    }
}
@media(max-width: 480px) {
    .gcns-hero h1 {
        font-size: 36px;
    }
    .gcns-hero-actions {
        align-items: stretch;
        flex-direction: column;
    }
    .gcns-btn {
        width: 100%;
    }
    .gcns-report-card {
        gap: 15px;
        padding: 22px 17px;
    }
    .gcns-report-icon {
        width: 45px;
        height: 55px;
        font-size: 19px;
    }
    .gcns-report-content h3 {
        font-size: 17px;
    }
}
</style>
<div class="gcns-page">
    <!-- HERO -->
    <section class="gcns-hero">
        <video autoplay muted loop playsinline preload="metadata"
            class="gcns-hero-video">
            <source src="{{ asset('videos/_GCNS IIC_compressed.mp4') }}" type="video/mp4">
        </video>
        <div class="gcns-hero-overlay"></div>
        <div class="container">
            <div class="gcns-hero-content">
                <div class="gcns-branding">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('gcns25/images/orca-white_1.svg') }}"
                            alt="ORCA">
                    </a>
                    <div class="gcns-brand-divider"></div>
                    <a href="{{ url('/pages/gcns2025') }}">
                        <img src="{{ asset('gcns25/images/gcns-ww.svg') }}"
                            alt="Global Conference on New Sinology">
                    </a>
                </div>
                <div class="gcns-eyebrow">
                    An ORCA International Initiative
                </div>
                <h1>
                    Global Conference on
                    <span>New Sinology</span>
                </h1>
                <p class="gcns-hero-description">
                    India’s premier international conference examining
                    Chinese politics, strategy, economy, security and
                    emerging approaches to New Sinology through
                    interdisciplinary and policy-oriented dialogue.
                </p>
                <div class="gcns-hero-actions">
                    <a href="#editions" class="gcns-btn gcns-btn-primary">
                        Explore Editions
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#reports" class="gcns-btn gcns-btn-outline">
                        Conference Reports
                        <i class="fa-solid fa-arrow-down"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- INTRO STRIP -->
    <section class="gcns-intro-strip">
        <div class="container">
            <div class="gcns-intro-inner">
                <span class="gcns-intro-label">About the Conference</span>
                <p class="gcns-intro-text">
                    Bringing together leading scholars, diplomats,
                    policymakers, journalists and researchers to
                    advance informed understanding of contemporary China.
                </p>
            </div>
        </div>
    </section>
    <!-- CONFERENCE EDITIONS -->
    <section class="gcns-editions" id="editions">
        <div class="container">
            <div class="gcns-heading">
                <div class="gcns-eyebrow">Explore Our Journey</div>
                <h2>
                    Conference <span>Editions</span>
                </h2>
                <p>
                    Explore the themes, discussions and intellectual
                    contributions that have shaped the Global Conference
                    on New Sinology over the years.
                </p>
            </div>
            <div class="gcns-slider-wrapper">
                <div class="gcns-edition-navigation">
                    <button type="button" class="gcns-prev" aria-label="Previous edition">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button type="button" class="gcns-next" aria-label="Next edition">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
                <div class="swiper gcnsSwiper">
                    <div class="swiper-wrapper">
                        @foreach($gcns as $edition)
                            <div class="swiper-slide">
                                <div class="gcns-edition-card">
                                    <div class="gcns-edition-image">
                                        <img
                                            src="{{ $edition['image'] }}"
                                            alt="GCNS {{ $edition['year'] }}"
                                            loading="lazy">
                                        <span class="gcns-edition-year">
                                            {{ $edition['year'] }}
                                        </span>
                                    </div>
                                    <div class="gcns-edition-content">
                                        <span class="gcns-edition-label">
                                            {{ $edition['status'] }}
                                        </span>
                                        <h3>
                                            {{ $edition['title'] }}
                                        </h3>
                                        <p>
                                            {{ $edition['description'] }}
                                        </p>
                                        <a href="{{ url($edition['url']) }}"
                                            class="gcns-edition-link">
                                            Explore Edition
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination gcns-editions-pagination"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- CONFERENCE GALLERY -->
    <section class="gcns-gallery" id="gallery">
        <div class="container">
            <div class="gcns-heading">
                <div class="gcns-eyebrow">Moments & Perspectives</div>
                <h2>
                    Conference <span>Highlights</span>
                </h2>
                <p>
                    A glimpse into keynote addresses, panel discussions,
                    scholarly exchanges and interactions from previous
                    editions of GCNS.
                </p>
            </div>
            <div class="swiper gallerySwiper">
                <div class="swiper-wrapper">
                    @foreach($media_files as $media)
                        <div class="swiper-slide">
                            <div class="gcns-gallery-card">
                                <a href="{{ asset('images/event/media/' . $media->files) }}"
                                    data-fancybox="gcns-gallery">
                                    <img
                                        src="{{ asset('images/event/media/' . $media->files) }}"
                                        alt="Global Conference on New Sinology"
                                        loading="lazy">
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination gallery-pagination"></div>
            </div>
        </div>
    </section>
    <!-- GCNS IMPACT -->
    <section class="gcns-impact">
        <div class="container">
            <div class="gcns-heading">
                <div class="gcns-eyebrow">Our Growing Reach</div>
                <h2>
                    The <span>GCNS Impact</span>
                </h2>
                <p>
                    Building a platform for meaningful intellectual
                    engagement and international exchange on China and Asia.
                </p>
            </div>
            <div class="gcns-impact-grid">
                <div class="gcns-impact-item">
                    <h3>4</h3>
                    <p>Conference Editions</p>
                </div>
                <div class="gcns-impact-item">
                    <h3>180+</h3>
                    <p>Speakers</p>
                </div>
                <div class="gcns-impact-item">
                    <h3>1,200+</h3>
                    <p>Delegates</p>
                </div>
                <div class="gcns-impact-item">
                    <h3>20+</h3>
                    <p>Institutional Collaborations</p>
                </div>
            </div>
        </div>
    </section>
    <!-- CONFERENCE REPORTS -->
    <section class="gcns-reports" id="reports">
        <div class="container">
            <div class="gcns-heading">
                <div class="gcns-eyebrow">Research & Publications</div>
                <h2>
                    Conference <span>Reports</span>
                </h2>
                <p>
                    Access conference reports documenting the key
                    discussions, perspectives and outcomes of GCNS editions.
                </p>
            </div>
            <div class="gcns-report-grid">
                @foreach($reports as $report)
                    <div class="gcns-report-card">
                        <div class="gcns-report-icon">
                            <i class="fa-regular fa-file-pdf"></i>
                        </div>
                        <div class="gcns-report-content">
                            <span class="gcns-report-year">
                                GCNS {{ $report['year'] }}
                            </span>
                            <h3>
                                {{ $report['title'] }}
                            </h3>
                            <p>
                                {{ $report['description'] }}
                            </p>
                            <a href="{{ $report['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="gcns-report-download">
                                Download Report
                                <i class="fa-solid fa-arrow-down"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
<!-- SWIPER -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Conference editions
    const editionsSlider = new Swiper('.gcnsSwiper', {
        slidesPerView: 1,
        spaceBetween: 25,
        speed: 750,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        pagination: {
            el: '.gcns-editions-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.gcns-next',
            prevEl: '.gcns-prev',
        },
    });
    // Conference gallery
    const gallerySlider = new Swiper('.gallerySwiper', {
        slidesPerView: 1.2,
        centeredSlides: true,
        spaceBetween: 18,
        loop: true,
        speed: 800,
        grabCursor: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        pagination: {
            el: '.gallery-pagination',
            clickable: true,
        },
        breakpoints: {
            576: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 2.5,
                spaceBetween: 25,
            },
            1200: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },
    });
});
</script>
@endsection
