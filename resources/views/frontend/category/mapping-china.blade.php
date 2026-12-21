@extends('web')
@section('title', 'Mapping China | ORCA')
@section('meta_keywords', 'Mapping China, China provinces, China regional research, ORCA')
@section('meta_description', 'Explore China’s provinces and autonomous regions through ORCA’s interactive map and latest research.')
@section('meta')
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mapping China | ORCA">
    <meta property="og:description" content="Explore China’s provinces and autonomous regions through ORCA’s interactive map and latest research.">
    <meta property="og:url" content="{{ url()->current() }}">
@endsection
@section('content')
<style>
    .mapping-china-page {
        background: #f7f7ea;
        color: #171717;
    }
    /* =========================================
       MAPPING CHINA — SPLIT RESEARCH HERO
    ========================================= */
    .mapping-china-hero {
        position: relative;
        overflow: hidden;
        background: #f7f7ea;
        padding: 75px 0 0;
    }
    .mapping-china-hero-inner {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mapping-china-hero-content {
        position: relative;
        z-index: 2;
        padding: 25px 0;
    }
    .mapping-china-hero h1 {
        font-family: "Montserrat", sans-serif;
        font-size: clamp(48px, 5.5vw, 76px);
        line-height: 1.04;
        letter-spacing: -.055em;
        font-weight: 800;
        color: #172638;
        margin: 0 0 25px;
    }
    .mapping-china-hero p {
        max-width: 590px;
        color: #62666d;
        font-size: 17px;
        line-height: 1.9;
        font-weight: 400;
        margin: 0;
        text-align: center;
    }
    /* Cartographic visual */
    .mapping-china-hero-visual {
        position: relative;
        min-height: 455px;
        overflow: hidden;
        background: #172638;
        isolation: isolate;
    }
    .mapping-china-hero-visual:before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background-image:
            linear-gradient(rgba(255,255,255,.055) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.055) 1px, transparent 1px);
        background-size: 38px 38px;
        opacity: .65;
    }
    .mapping-china-hero-visual:after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -115px;
        bottom: -145px;
        border: 1px solid rgba(227,31,36,.55);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(227,31,36,.06),
            0 0 0 75px rgba(227,31,36,.035);
        pointer-events: none;
    }
    .mapping-china-visual-frame {
        position: absolute;
        inset: 25px;
        border: 1px solid rgba(255,255,255,.15);
    }
    /* Abstract landmass */
    .mapping-china-landmass {
        position: absolute;
        width: 78%;
        height: 76%;
        left: 11%;
        top: 12%;
        background:
            linear-gradient(rgba(255,255,255,.12) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.12) 1px, transparent 1px),
            linear-gradient(145deg, #e64a49, #9e3036);
        background-size: 25px 25px, 25px 25px, auto;
        clip-path: polygon(
            13% 8%, 32% 2%, 44% 12%, 61% 8%,
            75% 19%, 96% 28%, 89% 43%, 96% 57%,
            78% 69%, 72% 88%, 54% 95%, 39% 84%,
            25% 91%, 17% 73%, 4% 64%, 10% 45%,
            2% 28%
        );
        opacity: .92;
        filter: drop-shadow(0 12px 25px rgba(0,0,0,.25));
    }
    .mapping-china-landmass:before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            linear-gradient(35deg, transparent 49.5%, rgba(255,255,255,.32) 50%, transparent 50.5%),
            linear-gradient(115deg, transparent 49.5%, rgba(255,255,255,.22) 50%, transparent 50.5%),
            linear-gradient(165deg, transparent 49.5%, rgba(255,255,255,.2) 50%, transparent 50.5%);
        opacity: .8;
    }
    /* Research location markers */
    .mapping-china-map-point {
        position: absolute;
        width: 11px;
        height: 11px;
        border: 2px solid #fff;
        border-radius: 50%;
        background: #e31f24;
        box-shadow: 0 0 0 6px rgba(227,31,36,.22);
        z-index: 2;
    }
    .mapping-china-map-point.point-one {
        top: 32%;
        left: 55%;
    }
    .mapping-china-map-point.point-two {
        top: 48%;
        left: 68%;
    }
    .mapping-china-map-point.point-three {
        top: 63%;
        left: 43%;
    }
    .mapping-china-map-point.point-four {
        top: 72%;
        left: 72%;
    }
    /* Cartographic crosshair */
    .mapping-china-visual-crosshair {
        position: absolute;
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255,255,255,.45);
        border-radius: 50%;
        right: 12%;
        top: 13%;
    }
    .mapping-china-visual-crosshair:before,
    .mapping-china-visual-crosshair:after {
        content: "";
        position: absolute;
        background: rgba(255,255,255,.45);
    }
    .mapping-china-visual-crosshair:before {
        width: 58px;
        height: 1px;
        left: -9px;
        top: 20px;
    }
    .mapping-china-visual-crosshair:after {
        width: 1px;
        height: 58px;
        left: 20px;
        top: -9px;
    }
    .mapping-china-visual-line {
        position: absolute;
        height: 1px;
        width: 65%;
        left: 17%;
        bottom: 13%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(227,31,36,.9),
            transparent
        );
        transform: rotate(-18deg);
    }
    /* =========================================
       MAP SECTION
    ========================================= */
    .mapping-china-map-section {
        padding: 35px 0;
    }
    .mapping-china-intro {
        text-align: center;
        max-width: 850px;
        margin: 0 auto 34px;
    }
    .mapping-china-intro h2 {
        font-size: clamp(28px, 3.6vw, 44px);
        line-height: 1.12;
        font-weight: 700;
        margin: 0 0 16px;
        color: #171717;
    }
    .mapping-china-intro h2 .accent {
        color: #e31f24;
    }
    .mapping-china-intro p {
        font-size: 16px;
        line-height: 1.8;
        color: #62666d;
        margin: 0 auto;
    }
    .mapping-china-map {
        background: #fff;
        border: 1px solid #e3e3dd;
    }
    .mapping-china-map svg {
        width: 100%;
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }
    .mapping-china-map .zoomer {
        fill: #e74646 !important;
    }
    .mapping-china-map .zoomer:hover {
        fill: #393939 !important;
        cursor: pointer;
    }
    .mapping-china-map path {
        transition: fill .25s ease-in-out;
    }
    .mapping-china-map svg .cls-4 {
        font-size: 52px !important;
        font-weight: 600;
    }
    /* =========================================
       LATEST MAPS / ARTICLES
    ========================================= */
    .mapping-china-articles {
        padding: 68px 0 85px;
        background: #16161b;
        color: #fff;
    }
    .mapping-china-articles-heading {
        text-align: center;
        margin-bottom: 34px;
    }
    .mapping-china-articles-heading .eyebrow {
        color: #e31f24;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .18em;
        text-transform: uppercase;
    }
    .mapping-china-articles-heading h2 {
        color: #fff;
        font-size: clamp(30px, 4vw, 46px);
        font-weight: 700;
        margin: 10px 0 0;
    }
    .mapping-china-card {
        height: 100%;
        background: #222229;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .mapping-china-card-image {
        height: 230px;
        overflow: hidden;
        background: #303038;
        display: block;
    }
    .mapping-china-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .35s ease;
    }
    .mapping-china-card:hover .mapping-china-card-image img {
        transform: scale(1.04);
    }
    .mapping-china-card-body {
        padding: 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .mapping-china-card-date {
        font-size: 11px;
        color: #aaa;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .mapping-china-card h3 {
        font-size: 21px;
        line-height: 1.3;
        color: #fff;
        margin: 12px 0;
    }
    .mapping-china-card p {
        font-size: 14px;
        line-height: 1.7;
        color: #c2c2c8;
        margin: 0 0 18px;
    }
    .mapping-china-card-link {
        margin-top: auto;
        color: #ff5559;
        text-transform: uppercase;
        letter-spacing: .1em;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }
    .mapping-china-empty {
        color: #bdbdc4;
        text-align: center;
        padding: 30px 0;
    }
    /* =========================================
       RESPONSIVE
    ========================================= */
    @media (max-width: 991px) {
        .mapping-china-hero {
            padding: 60px 0;
        }
        .mapping-china-hero-content {
            max-width: 760px;
        }
        .mapping-china-hero-visual {
            min-height: 400px;
        }
    }
    @media (max-width: 767px) {
        .mapping-china-hero {
            padding: 45px 0;
        }
        .mapping-china-hero h1 {
            font-size: clamp(42px, 10vw, 58px);
            margin-bottom: 19px;
        }
        .mapping-china-hero p {
            font-size: 15px;
            line-height: 1.8;
        }
        .mapping-china-hero-inner {
            gap: 25px;
        }
        .mapping-china-hero-visual {
            min-height: 300px;
        }
        .mapping-china-visual-frame {
            inset: 15px;
        }
        .mapping-china-landmass {
            width: 86%;
            height: 78%;
            left: 7%;
            top: 11%;
        }
        .mapping-china-map-section {
            padding: 25px 0;
        }
        .mapping-china-articles {
            padding: 50px 0 60px;
        }
        .mapping-china-card-image {
            height: 205px;
        }
    }
    /* Existing navbar styling */
    .shock-header .navbar .navbar-nav .nav-link {
        color: #000;
    }
    .mapping-china-card-authors {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid rgba(255,255,255,.15);
        color: #c2c2c8;
        font-size: 15px;
        line-height: 1.8;
    }

    .mapping-china-card-authors .author-label {
        color: #ff5559;
        font-weight: 700;
        margin-right: 5px;
    }

    .mapping-china-card-authors a {
        color: #fff;
        text-decoration: none;
        transition: color .2s ease;
    }

    .mapping-china-card-authors a:hover {
        color: #ff5559;
    }

    .mapping-china-card-authors .author-separator {
        color: #888;
    }
</style>
<main class="mapping-china-page">
    
    <section class="mapping-china-hero">
        <div class="container">
            <div class="mapping-china-hero-inner">
                <div class="mapping-china-hero-content">
                    <h1>Mapping China</h1>
                    <p>A visual exploration of China's political, economic and strategic landscape through maps, spatial data and interactive cartography.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="mapping-china-map-section">
        <div class="container">
            <div class="mapping-china-intro">
                <h2><span class="accent">China’s Provinces</span> at a glance</h2>
            </div>
            <div class="mapping-china-map">
                @include('frontend.map.map')
                @include('frontend.map.map-modals')
            </div>
            <style>
                /* Mapping China palette sampled from the supplied reference image. */
                .mapping-china-page .mapping-china-map,
                .mapping-china-page .china-map-wrapper,
                .mapping-china-page .china-map-wrapper svg {
                    background: #f7f7ea !important;
                }
                .mapping-china-page .china-map-wrapper .province-link path {
                    fill: #e54645 !important;
                    fill-opacity: 1 !important;
                    stroke: #f7f7ea !important;
                    stroke-width: 4;
                }
                .mapping-china-page .china-map-wrapper .province-link[data-province="xinjiang"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="xizang"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="neimenggu"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="ningxia"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="guangxi"] path {
                    fill: #e96e6c !important;
                }
                .mapping-china-page .china-map-wrapper .province-link[data-province="beijing"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="tianjin"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="shanghai"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="chongqing"] path {
                    fill: #762b2b !important;
                }
                .mapping-china-page .china-map-wrapper .province-link:hover path,
                .mapping-china-page .china-map-wrapper .province-link.active path {
                    filter: brightness(.88);
                }
                .mapping-china-page .china-map-wrapper .cls-1 { fill: #e96e6c !important; }
                .mapping-china-page .china-map-wrapper .cls-2 { fill: #e54645 !important; }
                .mapping-china-page .china-map-wrapper .cls-3 { fill: #762b2b !important; }
                .mapping-china-page .china-map-wrapper .cls-4 {
                    fill: #171717 !important;
                    font-size: 52px !important;
                }
            </style>
        </div>
    </section>
    <section class="mapping-china-articles">
        <div class="container">
            <div class="mapping-china-articles-heading">
                <h2>Latest Maps</h2>
            </div>
            @if($articles->isNotEmpty())
                <div class="row g-4">
                    @foreach($articles as $article)
                        @php($articleUrl = $article->frontend_url)
                        <article class="col-12 col-md-6 col-lg-4">
                            <div class="mapping-china-card">
                                <a href="{{ $articleUrl }}" class="mapping-china-card-image">
                                    <img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" class="image" alt="{{ $article->title }}" loading="lazy" />
                                </a>
                                <div class="mapping-china-card-body">
                                    <span class="mapping-china-card-date">{{ date('F j, Y', strtotime($article->created_at)) }}</span>
                                    <a href="{{ $articleUrl }}">
                                        <h3>{{ $article->title }}</h3>
                                    </a>

                                    @if($article->subtitle)
                                        <p>{{ $article->subtitle }}</p>
                                    @elseif($article->introduction)
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->introduction), 150) }}</p>
                                    @endif

                                    @if($article->authors->isNotEmpty())
                                        <div class="mapping-china-card-authors">
                                            <span class="author-label">By</span>

                                            @foreach($article->authors as $author)
                                                @if($author->meta && $author->meta->slug)
                                                    <a href="{{ url('author/' . $author->meta->slug) }}">
                                                        {{ $author->name }}
                                                    </a>
                                                @else
                                                    <span>{{ $author->name }}</span>
                                                @endif

                                                @if(!$loop->last)
                                                    <span class="author-separator">, </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mapping-china-empty">Mapping China articles will appear here as they are published.</p>
            @endif
        </div>
    </section>
</main>
@endsection
