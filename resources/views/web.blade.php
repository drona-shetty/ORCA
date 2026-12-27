<?php
if (Auth::check()) {
    $user_meta = App\Models\UserMeta::where('user_id', Auth::user()->id)->first();
} ?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- SEO -->
    <title>@yield('title', 'ORCA | Organisation for Research on China and Asia')</title>
    <meta name="description" content="@yield('meta_description', 'ORCA (Organisation for Research on China and Asia) is a leading research initiative focused on China’s domestic discourse, India-China relations, and geopolitical developments across Asia.')">
    <meta name="keywords" content="@yield('meta_keywords', 'ORCA, China research, Asia research, India-China relations, geopolitics, policy research, China analysis, ORCASIA')">
    <meta name="author" content="ORCA">
    <meta name="publisher" content="ORCA">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Geo / Language -->
    <meta name="language" content="English">
    <meta name="geo.region" content="IN">
    <meta name="geo.placename" content="India">

    <!-- CSRF -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @yield('meta')

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', 'ORCA | Organisation for Research on China and Asia')">
    <meta property="og:description" content="@yield('meta_description')">
    <meta property="og:image" content="@yield('og_image', asset('images/ORCALogowhite.png'))">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@ORCA_India">
    <meta name="twitter:creator" content="@ORCA_India">
    <meta name="twitter:title" content="@yield('title')">
    <meta name="twitter:description" content="@yield('meta_description')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/ORCALogowhite.png'))">    

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('images/favicon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#16161b">
    <meta name="msapplication-TileImage" content="{{ asset('images/favicon/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#16161b">

    <!-- Performance -->
    <link rel="preconnect" href="https://www.googletagmanager.com">
    <link rel="dns-prefetch" href="//www.googletagmanager.com">

    <!-- Preload Critical CSS -->
    <link rel="preload" href="{{ asset('css/vendor/bootstrap.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('css/theme.css') }}" as="style">
    <link rel="preload" href="{{ asset('css/main.css') }}" as="style">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('css/vendor/font-family.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/menu-engine.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/menu-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/dynamic-slider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/bricklayer.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/lightbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor/aos.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/orca-header.css') }}">

    <!-- Apple Enhancements -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-47RCM817YL"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-47RCM817YL');
    </script>

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Organisation for Research on China and Asia (ORCA)",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('images/ORCALogowhite.png') }}",
      "description": "Research initiative focused on China, Asia, and India-China relations.",
      "sameAs": [
        "https://orcasia.substack.com/",
        "https://twitter.com/ORCA_India",
        "https://www.linkedin.com/company/orcasia/"
      ]
    }
    </script>

    <!-- Custom Style -->
    <style>
        .shock-header .navbar.navbar-sticky {
            box-shadow: 0 8px 15px -5px rgba(0, 0, 0, 0.15);
        }
        /* Keep the navigation typography compact while the site heading font is updated. */
        .shock-header .navbar-nav > .nav-item > .nav-link,
        .shock-header .navbar-nav > .nav-item > .nav-link .text {
            font-size: 14px !important;
        }
        .shock-header .megamenu .nav-list .nav-link,
        .shock-header .megamenu .nav-list .nav-link .text {
            font-size: 14px !important;
        }
        .shock-header .megamenu .megamenu-item > .title,
        .shock-header .megamenu .megamenu-item > a > .title {
            font-size: 15px !important;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<style>
    .megamenuimg {
        margin-bottom: 0rem !important;
        border-bottom: none !important;
        border-color: var(--navbar-megamenu-title-border-color) !important;
        font-family: var(--primary-font) !important;
        font-weight: 500 !important;
        color: #fff !important;
    }
    .graycolor {
        color: #8f93a5 !important;
    }
    .white {
        color: #fff !important;
    }
    .logo-print-only {
        display: none;
        text-align: center;
    }
    @media print {
        .hidden-print {
            display: none;
            /* Hide logos during print */
        }
    }    
    /* Digital Media mega menu - equal image heights */
    #projects-digital-media .card {
        height: 180px !important;
    }
</style>

<body class="shock-body publicationbody">
    <!-- ORCA editorial navigation -->
    <header id="header" class="shock-header hidden-print orca-site-header">
        <nav id="navbar" class="navbar navbar-expand-lg orca-header-nav" aria-label="Main navigation">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}" aria-label="ORCA home">
                    <x-webp-image src="{{ asset('images/ORCA Website Banner Logo PNG.png') }}" alt="ORCA" class="logo main-logo" />
                </a>

                <div class="orca-header-mobile-actions">
                    <a class="orca-mobile-search" href="#shock-search-bar" data-bs-toggle="offcanvas" data-bs-target="#shock-search-bar" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-items" aria-controls="navbar-items" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="orca-toggle-lines"><span></span><span></span><span></span></span>
                    </button>
                </div>

                <div id="navbar-items" class="collapse navbar-collapse">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('pages/about') }}">About</a>
                        </li>

                        <li class="nav-item dropdown orca-nav-dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Publications</a>
                            <div class="dropdown-menu orca-mega-panel orca-publications-panel">
                                <div class="container">
                                    <div class="orca-mega-heading">
                                        <div><span class="orca-eyebrow">Research &amp; analysis</span><h2>Publications</h2></div>
                                        <a href="{{ url('pages/publication') }}" class="orca-mega-all">Overview <i class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                    <div class="row g-4">
                                        <div class="col-12 col-lg-3">
                                            <h3 class="orca-mega-label">Explore publications</h3>
                                            <ul class="orca-mega-links">
                                                <li><a href="{{ url('pages/publication') }}"><strong>Overview</strong></a></li>
                                                <li><a href="{{ url('category/cicm') }}">Conversations in Chinese Media</a></li>
                                                <li><a href="{{ url('category/opinion-pieces') }}">Opinion Pieces</a></li>
                                                <li><a href="{{ url('category/issue-brief') }}">Issue Brief</a></li>
                                                <li><a href="{{ url('category/special-report') }}">Special Reports &amp; Issues</a></li>
                                                <li><a href="{{ url('category/backgrounders') }}">Backgrounders</a></li>
                                                <li><a href="{{ url('category/reviewing-chinese-culture') }}">Reviewing Chinese Culture</a></li>
                                                <li><a href="{{ url('category/orca-in-hatha') }}">ORCA in हिन्दी</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-12 col-lg-9">
                                            <h3 class="orca-mega-label">Latest publications</h3>
                                            <div class="row g-3">
                                                @foreach ($layout_latest_articles->take(3) as $article)
                                                    <div class="col-12 col-md-4">
                                                        <a class="orca-publication-card" href="{{ $article->frontend_url }}">
                                                            <span class="orca-publication-image">
                                                                <x-webp-image src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" />
                                                            </span>
                                                            <span class="orca-publication-copy">
                                                                <small>{{ optional($article->categoryData)->category ?? 'Research' }}</small>
                                                                <strong>{{ $article->title }}</strong>
                                                                <em>Read publication <i class="fa-solid fa-arrow-right"></i></em>
                                                            </span>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item dropdown orca-nav-dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Projects</a>
                            <div class="dropdown-menu orca-mega-panel orca-projects-panel">
                                <div class="container">
                                    <div class="orca-mega-heading">
                                        <div><span class="orca-eyebrow">Our initiatives</span><h2>Projects</h2></div>
                                    </div>
                                    <ul class="nav nav-tabs orca-project-tabs" id="orca-project-tabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" href="{{ url('category/special-report') }}">Special Reports &amp; Issues</a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="orca-digital-tab" data-bs-toggle="tab" data-bs-target="#orca-digital" type="button" role="tab" aria-controls="orca-digital" aria-selected="true">Digital Media</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="orca-compendium-tab" data-bs-toggle="tab" data-bs-target="#orca-compendium" type="button" role="tab" aria-controls="orca-compendium" aria-selected="false">Compendium</button>
                                        </li>
                                    </ul>
                                    <div class="tab-content orca-project-tab-content">
                                        <div class="tab-pane fade show active" id="orca-digital" role="tabpanel" aria-labelledby="orca-digital-tab">
                                            <div class="row g-3">
                                                <div class="col-12 col-md-4">
                                                    <a class="orca-project-feature" href="{{ url('pages/dashboards') }}">
                                                        <span class="orca-project-feature-icon"><i class="fa-solid fa-chart-line"></i></span>
                                                        <strong>Dashboards</strong>
                                                        <small>Explore interactive data and research dashboards.</small>
                                                        <em>Explore <i class="fa-solid fa-arrow-right"></i></em>
                                                    </a>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <a class="orca-project-feature" href="{{ url('category/mapping-china') }}">
                                                        <span class="orca-project-feature-icon"><i class="fa-solid fa-map-location-dot"></i></span>
                                                        <strong>Mapping China</strong>
                                                        <small>Explore China's provinces, leaders and institutions.</small>
                                                        <em>Explore <i class="fa-solid fa-arrow-right"></i></em>
                                                    </a>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <a class="orca-project-feature" href="{{ url('pages/infographics') }}">
                                                        <span class="orca-project-feature-icon"><i class="fa-solid fa-chart-pie"></i></span>
                                                        <strong>Infographics</strong>
                                                        <small>Research and insights presented visually.</small>
                                                        <em>Explore <i class="fa-solid fa-arrow-right"></i></em>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="orca-compendium" role="tabpanel" aria-labelledby="orca-compendium-tab">
                                            <div class="orca-compendium-feature">
                                                <div><span class="orca-eyebrow">Compendium</span><h3>Episodes of India–China Exchanges</h3><p>Modern Bridges and Resonant Connections.</p></div>
                                                <a href="https://orcasia.org/episodesofexchanges" class="orca-mega-all">Explore compendium <i class="fa-solid fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="nav-item"><a class="nav-link" href="{{ url('pages/orcafiles') }}">Podcast</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('pages/gcns') }}">GCNS</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('pages/events') }}">Events</a></li>

                        <li class="nav-item dropdown orca-nav-dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">More</a>
                            <div class="dropdown-menu orca-mega-panel orca-more-panel">
                                <div class="container">
                                    <div class="row g-4">
                                        <div class="col-12 col-md-4">
                                            <span class="orca-eyebrow">More from ORCA</span>
                                            <h2>Connect with us</h2>
                                            <p>Discover our people, opportunities and wider work.</p>
                                        </div>
                                        <div class="col-12 col-md-8">
                                            <ul class="orca-mega-links orca-about-links">
                                                <li><a href="{{ url('pages/contact') }}">Contact &amp; Vacancies</a></li>
                                                <li><a href="{{ url('pages/authors') }}">Contributors</a></li>
                                                <li><a href="{{ url('pages/consultancy') }}">ORCA Consultancy</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <ul class="navbar-nav orca-nav-actions">
                        <li class="nav-item"><a class="orca-search-button" href="#shock-search-bar" rel="nofollow" data-bs-toggle="offcanvas" data-bs-target="#shock-search-bar" aria-controls="shock-search-bar" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- Main -->
    <main id="main" class="shock-main">
        @yield('content')
    </main>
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
    <!-- Search Bar Offcanvas -->
    <div id="shock-search-bar" class="search-bar offcanvas offcanvas-top scheme-1 primary" tabindex="-1"
        aria-hidden="true" aria-modal="true" role="dialog">
        <div class="offcanvas-dialog">
            <div class="offcanvas-content">
                <div class="megamenu w-100">
                    <div class="container">
                        <div class="section-inner-expanded fit-over-scrollbar">
                            <i class="fa-solid fa-xmark close-button black primary-hover" data-bs-dismiss="offcanvas"
                                aria-label="Close"></i>
                            <div class="row g-3">
                                <!-- Search Tags -->
                                <div class="col-12 col-md-6">
                                    <div class="megamenu-item">
                                        <h6 class="title">Popular searches</h6>
                                        <!-- Tag Cloud -->
                                        <?php
                                        use App\Models\Tag;
                                        
                                        $tags = Tag::all();
                                        echo '<div class="tag-cloud">';
                                        foreach ($tags as $tag) {
                                            echo '<a href="' . route('tag.show', ['slug' => $tag->slug]) . '" class="link">                                                                                                                                                                                                                                      <span class="badge-text gray white-hover">' . $tag->tag . '</span>                                                                                                                                                                                                                                      </a>';
                                        }
                                        echo '</div>';
                                        ?>
                                    </div>
                                </div>
                                <!-- Search Form -->
                                <div class="col-12 col-md-6">
                                    <div class="megamenu-item">
                                        <h6 class="title"><mark class="animated-underline accent">What are you
                                                looking for?</mark></h6>
                                        <!-- Form -->
                                        <div class="form-area scheme-1">
                                            <form action="{{ url('search') }}" method="post"
                                                class="form-fields needs-validation" novalidate="novalidate">
                                                @csrf
                                                <div class="form-row row has-icon">
                                                    <div class="form-col form-floating">
                                                        <button type="submit"
                                                            class="button overlay-button"><x-webp-image
                                                                class="overlay-image-icon"
                                                                src="{{ asset('svg/send-outline.svg') }}"
                                                                alt="Icon name" data-shock-icon="32" /></button>
                                                        <input type="search" name="s"
                                                            class="form-control focus-trigger-field"
                                                            placeholder="Type keywords..." required="required"
                                                            autocomplete="off">
                                                        <input type="hidden" name="url"
                                                            value="{{ url('search/ajax') }}">
                                                        <input type="hidden" name="img_url"
                                                            value="{{ asset('images/article') }}">
                                                        <input type="hidden" name="article_url"
                                                            value="{{ url('article') }}">
                                                        <label for="InputSearchNavbar" class="form-label">Type
                                                            keywords...</label>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Form -->
    <section class="shock-section has-overlay pt-5 pb-5 bg-image bg-fixed hidden-print"
        data-bg-image="{{ asset('images/jpg/sub.jpeg') }}">
        <div class="container max-w-85">
            <div class="row">
                <div class="col-12 col-md-6 align-h-center align-v-center">
                    <!-- Intro -->
                    <div class="side-intro">
                        <h2 class="title white">
                            <span class="text-1 text-style-5">Subscribe now</span>
                            <span class="text-2 text-style-6 text-italic">to our <mark
                                    class="animated-underline primary">newsletter</mark> !</span>
                        </h2>
                        <div class="description white">
                            <p class="white">Get a daily dose of local and national news from China, top trends in
                                Chinese social media and what it means for India and the region at large.</p>

                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 align-h-center align-v-center">
                    <!-- Form -->
                    <div class="form-area scheme-2 primary">
                        <form method="post" action="{{ url('add-subscriber') }}"
                            class="form-fields needs-validation ajax-form" novalidate="novalidate">
                            @csrf
                            <div class="form-row row">
                                <div class="form-col form-floating col-12 col-md-6">
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="Name" required="required">
                                    <label for="InputFloatingName" class="form-label white">Name</label>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                    <div class="valid-feedback">Looks good.</div>
                                </div>
                                <div class="form-col form-floating col-12 col-md-6">
                                    <input type="email" name="email" id="email" class="form-control"
                                        placeholder="name@example.com" required="required">
                                    <label for="InputFloatingEmail" class="form-label white">Email</label>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                    <div class="valid-feedback">Looks good.</div>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col col-12">
                                    <div class="form-check">
                                        <input type="checkbox" name="terms" id="InputCheckbox"
                                            class="form-check-input" required="required">
                                        <label class="form-label white form-check-label" for="InputCheckbox">
                                            I agree to the <a href="#your-link"
                                                class="link white primary-hover"><u>terms of use</u>.</a>
                                        </label>
                                        <div class="invalid-feedback">Please accept the terms to continue.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row row">
                                <div class="form-col form-floating col-12">
                                    <!-- Button -->
                                    <button type="submit" class="button arrow-button next scheme-2 primary">
                                        <span class="arrow">
                                            <span class="item"></span>
                                            <span class="item"></span>
                                        </span>
                                        <span class="line"></span>
                                        <span class="text">SUBSCRIBE</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Overlay -->
        <div class="overlay black-75"></div>
    </section>
    <!-- Footer -->
    <footer id="footer" class="shock-footer scheme-1 primary">
        <div class="footer-content focus-trigger hidden-print">
            <div class="container">
                <div class="row g-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="footer-item">
                            <!-- Brand -->
                            <a href="#" class="footer-brand">
                                <!-- <div class="site-title">Site Title</div> -->
                                <x-webp-image src="{{ asset('images/whiteORCA Website Banner Logo PNG.png') }}"
                                    alt="ORCA" class="logo main-logo" />

                            </a>
                            <!-- Text -->
                            <div class="footer-text">
                                <p class="graycolor">Organisation for Research<br>on China and Asia</p>
                            </div>
                        </div>
                        <div class="footer-item">
                            <!-- Icon list -->
                            <div class="list-wrapper">
                                <ul class="icon-h-list">
                                    <li class="item ms-0">
                                        <a href="https://orcasia.substack.com/"
                                            class="link gray primary-hover hover-rotate"><x-webp-image
                                                class="substacksymbol"
                                                src="{{ asset('svg/substack-logo.svg') }}" /></a>
                                    </li>

                                    <li class="item">
                                        <a href="https://twitter.com/ORCA_India"
                                            class="link gray primary-hover hover-rotate"><i
                                                class="icon fab fa-twitter"></i></a>
                                    </li>
                                    <li class="item">
                                        <a href="https://www.linkedin.com/company/orcasia/"
                                            class="link gray primary-hover hover-rotate"><i
                                                class="icon fab fa-linkedin-in"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="footer-item">
                            <!-- Button -->
                            <div class="hover-up-down">
                                <a href="mailto:writetous.orca@gmail.com"
                                    class="button outline rounded gray primary-hover">
                                    <i class="fa-solid fa-envelope button-icon left-icon gray white-hover"></i>
                                    <span class="button-text gray white-hover">writetous.orca@gmail.com</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="footer-item">
                            <h6 class="title">Quick Links</h6>
                            <!-- Links list -->
                            <ul class="nav-list list-unstyled">
                                <li class="nav-item">
                                    <a href="{{ url('pages/team') }}" class="nav-link">
                                        <span class="text">Team</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('pages/submission') }}" class="nav-link">
                                        <span class="text">Write For Us</span>

                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('pages/consultancy') }}" class="nav-link">
                                        <span class="text">ORCA Consultancy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="footer-item">
                            <h6 class="title">Events</h6>
                            <ul class="nav-list list-unstyled">
                                @foreach ($events as $event)
                                    <li class="nav-item">
                                        <a href="{{ url('events/' . $event->slug) }}" class="nav-link">
                                            <span class="text">{{ $event->title }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-bar">
            <div class="text">ORCA © {{ now()->year }} - All rights reserved.</div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            function handlePrintOrSave() {
                // Find all elements with the class 'hidden-print' and hide them
                document.querySelectorAll('.hidden-print').forEach(function(el) {
                    el.style.display = 'none'; // Hide the element
                });
                // Show the logo-print-only during print
                document.querySelector('.logo-print-only').style.display = 'block';
            }

            function handlePrintClose() {
                // Reset display for elements with the 'hidden-print' class after print
                document.querySelectorAll('.hidden-print').forEach(function(el) {
                    el.style.display = ''; // Show the element again
                });
                // Hide the logo-print-only after print
                document.querySelector('.logo-print-only').style.display = 'none';
            }

            // Listen for the print or save window opening
            window.onbeforeprint = handlePrintOrSave;
            window.onafterprint = handlePrintClose;
        });
    </script>
    <!-- Vendor JavaScript -->
    <script src="{{ asset('js/vendor/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/vendor/inview.min.js') }}"></script>
    <script src="{{ asset('js/vendor/menu-engine.min.js') }}"></script>
    <script src="{{ asset('js/vendor/menu-grid.min.js') }}"></script>
    <script src="{{ asset('js/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/vendor/swiper.min.js') }}"></script>
    <script src="{{ asset('js/vendor/anime.min.js') }}"></script>
    <script src="{{ asset('js/vendor/dynamic-slider.min.js') }}"></script>
    <script src="{{ asset('js/vendor/shuffle.min.js') }}"></script>
    <script src="{{ asset('js/vendor/stickybits.min.js') }}"></script>
    <script src="{{ asset('js/vendor/bricklayer.min.js') }}"></script>
    <script src="{{ asset('js/vendor/lightbox.min.js') }}"></script>
    <script src="{{ asset('js/vendor/typed.min.js') }}"></script>
    <script src="{{ asset('js/vendor/progressbar.min.js') }}"></script>
    <script src="{{ asset('js/vendor/map-styles.min.js') }}"></script>
    <script src="{{ asset('js/vendor/magnetic-effect.min.js') }}"></script>
    <script src="{{ asset('js/vendor/gsap.min.js') }}"></script>
    <script src="{{ asset('js/vendor/aos.min.js') }}"></script>
    <script src="{{ asset('js/vendor/lax.min.js') }}"></script>
    <!-- Main JavaScript -->
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        const swiper = new Swiper('.primary-slider', {
            slidesPerView: 3, // Show 3 items at a time
            spaceBetween: 20, // Space between slides
            loop: true, // Infinite loop
            observer: true,
            observeParents: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: { // Responsive
                1024: {
                    slidesPerView: 3
                },
                768: {
                    slidesPerView: 2
                },
                480: {
                    slidesPerView: 1
                },
            }
        });
    </script>
    <script>
        document.addEventListener('click', function (e) {

            const link = e.target.closest('a');

            if (!link) {
                return;
            }

            const pdfUrl = link.getAttribute('href');

            if (!pdfUrl) {
                return;
            }

            const gcnsPdfs = [
                'https://orcasia.org/allfiles/GCNS_2023_Report.pdf',
                'https://orcasia.org/allfiles/ORCA\'s_GCNS_2024_Report.pdf',
                'https://orcasia.org/allfiles/ORCA%27s%20GCNS_2025%20Conference%20Report.pdf',
                'https://orcasia.org/pdf/ORCA%20GCNS%202026%20Conference%20Report.pdf'
            ];

            if (!gcnsPdfs.includes(pdfUrl)) {
                return;
            }

            fetch('{{ route("gcns.pdf.count") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    url: pdfUrl
                })
            });

        });
    </script>
    <script src="{{ asset('js/orca-header.js') }}"></script>
    @yield('scripts')
    @include('frontend.partials.maintenance-modal')
</body>

</html>
