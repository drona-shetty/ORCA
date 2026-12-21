@extends('web')
@section('title', $article->title)
@section('meta_keywords', $article->keywords)
@section('meta_description', $article->introduction)
@section('og_image', asset('images/article/' . $article->title_image))
@section('meta')
    {{-- =========================================
        BASIC SEO
    ========================================== --}}
    <meta name="googlebot" content="index, follow">
    <link rel="preload" as="image" href="{{ asset('images/article/' . $article->title_image) }}">
    {{-- =========================================
        OPEN GRAPH / FACEBOOK
    ========================================== --}}
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="ORCA" />
    <meta property="og:image:secure_url" content="{{ url('images/article/' . $article->title_image) }}" />
    <meta property="og:image:alt" content="{{ $article->title }}" />
    <meta property="article:published_time" content="{{ $article->created_at->toIso8601String() }}" />
    <meta property="article:modified_time" content="{{ $article->updated_at->toIso8601String() }}" />
    @foreach ($authors as $author)
        <meta property="article:author" content="{{ $author->name }}">
    @endforeach
    {{-- =========================================
        ARTICLE STRUCTURED DATA
    ========================================== --}}
    <script type="application/ld+json">
    {!! json_encode([
        "@context" => "https://schema.org",
        "@type" => "Article",
        "mainEntityOfPage" => [
            "@type" => "WebPage",
            "@id" => url()->current()
        ],
        "headline" => $article->title,
        "description" => Str::limit(strip_tags($article->introduction), 200),
        "image" => [
            asset('images/article/' . $article->title_image)
        ],
        "datePublished" => $article->created_at->toIso8601String(),
        "dateModified" => $article->updated_at->toIso8601String(),
        "articleSection" => $category->category ?? 'Article',
        "keywords" => $article->keywords . ', ORCA, China, Asia',
        "author" => collect($authors)->map(function ($author) {
            $author_meta = App\Models\UserMeta::where('user_id', $author->id)->first();
            return [
                "@type" => "Person",
                "name" => $author->name,
                "url" => url('author/' . ($author_meta->slug ?? ''))
            ];
        })->values(),
        "publisher" => [
            "@type" => "Organization",
            "name" => "ORCA",
            "url" => url('/'),
            "logo" => [
                "@type" => "ImageObject",
                "url" => asset('images/ORCA Website Banner Logo PNG.png')
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    {{-- =========================================
        BREADCRUMB STRUCTURED DATA
    ========================================== --}}
    <script type="application/ld+json">
    {!! json_encode([
        "@context" => "https://schema.org",
        "@type" => "BreadcrumbList",
        "itemListElement" => [
            [
                "@type" => "ListItem",
                "position" => 1,
                "name" => "Home",
                "item" => url('/')
            ],
            [
                "@type" => "ListItem",
                "position" => 2,
                "name" => $category->category ?? 'Category',
                "item" => url('category/' . ($category->slug ?? ''))
            ],
            [
                "@type" => "ListItem",
                "position" => 3,
                "name" => $article->title,
                "item" => url()->current()
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    {{-- =========================================
        OPTIONAL: NEWSARTICLE SCHEMA
        (GOOD FOR GOOGLE DISCOVER)
    ========================================== --}}
    <script type="application/ld+json">
    {!! json_encode([
        "@context" => "https://schema.org",
        "@type" => "NewsArticle",
        "headline" => $article->title,
        "image" => [
            asset('images/article/' . $article->title_image)
        ],
        "datePublished" => $article->created_at->toIso8601String(),
        "dateModified" => $article->updated_at->toIso8601String(),
        "author" => collect($authors)->map(function ($author) {
            return [
                "@type" => "Person",
                "name" => $author->name
            ];
        })->values(),
        "publisher" => [
            "@type" => "Organization",
            "name" => "ORCA",
            "logo" => [
                "@type" => "ImageObject",
                "url" => asset('images/ORCA Website Banner Logo PNG.png')
            ]
        ],
        "description" => Str::limit(strip_tags($article->introduction), 200)
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endsection
@section('content')
    {{-- =========================================
        ARTICLE PAGE STYLES
    ========================================== --}}
    <style>
        /* =========================================
           GENERAL ARTICLE STYLES
        ========================================== */
        img {
            max-width: 100%;
            height: auto;
            object-fit: cover;
        }
        p {
            color: #000 !important;
        }
        p.introduction {
            text-align: justify;
        }
        .aticlesubtitle {
            color: #fff !important;
            text-align: center;
        }
        ul,
        li {
            color: black;
        }
        /* =========================================
           ARTICLE THREE-COLUMN LAYOUT
           LEFT | ARTICLE | RIGHT
        ========================================== */
        .article-reading-layout {
            display: grid;
            grid-template-columns: 5% 70% 25%;
            align-items: stretch;
            width: 100%;
            position: relative;
            column-gap: 0;
        }
        .article-main-column {
            grid-column: 2;
            grid-row: 1;
            min-width: 0;
        }
        /* =========================================
           STICKY SIDEBAR BASE
        ========================================== */
        .article-reading-layout .side-widget {
            position: sticky !important;
            top: 110px;
            align-self: start;
            height: fit-content;
            z-index: 100;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transform: none !important;
            transition:
                opacity 0.3s ease,
                visibility 0.3s ease;
        }
        .article-reading-layout .side-widget.to-right {
            top: 65px;
        }
        .article-reading-layout .side-widget.is-visible {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
        /* =========================================
           LEFT SIDEBAR - SOCIAL SHARING
        ========================================== */
        .article-reading-layout .side-widget.to-left {
            grid-column: 1;
            grid-row: 1;
            justify-self: start;
            width: 100%;
            left: auto;
            right: auto;
        }
        /* =========================================
           RIGHT SIDEBAR
        ========================================== */
        .article-reading-layout .side-widget.to-right {
            grid-column: 3;
            grid-row: 1;
            justify-self: end;
            width: 100%;
            left: auto;
            right: auto;
        }
        .article-right-sidebar {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 30px;
            background: #fff;
        }
        .side-widget .item {
            justify-content: flex-start;
        }
        /* =========================================
           SIDEBAR SECTION HEADINGS
        ========================================== */
        .sidebar-section-label {
            display: block;
            color: #bd2026;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.8px;
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 2px solid #bd2026;
        }
        /* =========================================
           OPINION PIECES - AUTHOR SECTION
        ========================================== */
        .sidebar-author-section {
            width: 100%;
        }
        .sidebar-author-card {
            display: flex;
            flex-direction: row;
            gap: 12px;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e8e8e8;
        }
        .sidebar-author-image {
            display: block;
            width: 100%;
            overflow: hidden;
        }
        .sidebar-author-image img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
        }
        .sidebar-author-info h4 {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 8px;
        }
        .sidebar-author-info h4 a {
            color: #171717;
            text-decoration: none;
        }
        .sidebar-author-info h4 a:hover {
            color: #bd2026;
        }
        .sidebar-author-info p {
            font-size: 12px;
            line-height: 1.7;
            color: #777 !important;
            margin-bottom: 10px;
        }
        .sidebar-author-link {
            color: #bd2026;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }
        .sidebar-author-link:hover {
            color: #171717;
        }
        /* =========================================
           RIGHT SIDEBAR - RELATED ARTICLES
        ========================================== */
        .sidebar-related-section {
            width: 100%;
        }
        .sidebar-related-card {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e8e8e8;
        }
        .sidebar-related-image {
            display: block;
            width: 100%;
            height: 125px;
            overflow: hidden;
            background: #eee;
        }
        .sidebar-related-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .sidebar-related-card:hover .sidebar-related-image img {
            transform: scale(1.04);
        }
        .sidebar-related-date {
            display: block;
            color: #999;
            font-size: 10px;
            margin-bottom: 6px;
        }
        .sidebar-related-content h4 {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0;
        }
        .sidebar-related-content h4 a {
            color: #171717;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .sidebar-related-content h4 a:hover {
            color: #bd2026;
        }
        .sidebar-no-related {
            font-size: 12px;
            color: #777 !important;
        }
        /* =========================================
           ARTICLE TABLES
        ========================================== */
        @media (max-width: 768px) {
            .table-scroll {
                overflow-x: auto;
                width: 100%;
                -webkit-overflow-scrolling: touch;
            }
            .d-m-block {
                display: block !important;
            }
        }
        /* =========================================
           PRINT STYLES
        ========================================== */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .image-wrapper {
                position: absolute;
            }
            .text-white {
                color: #fff !important;
            }
            /* Hide article sidebars */
            .article-intro-sidebar,
            .side-widget {
                display: none !important;
                visibility: hidden !important;
            }
            /* Hide ALL related article sections */
            .sidebar-related-section,
            .sidebar-related-sticky,
            .sidebar-related-card {
                display: none !important;
                visibility: hidden !important;
            }
            /* Hide related article headings */
            .sidebar-section-label {
                display: none !important;
            }
            /* Hide social sharing */
            .label-icons,
            #download-pdf {
                display: none !important;
            }
        }
        /* =========================================
           RESPONSIVE - TABLET
        ========================================== */
        @media (max-width: 1200px) {
            .article-reading-layout {
                grid-template-columns:
                    minmax(0, 1fr)
                    minmax(0, 75%)
                    minmax(0, 1fr);
            }
        }
        /* =========================================
           RESPONSIVE - TABLET AND MOBILE
        ========================================== */
        @media (max-width: 991px) {
            .article-reading-layout {
                display: block;
            }
            .article-reading-layout .side-widget {
                display: none !important;
            }
        }
        /* =========================================
           RESPONSIVE - MOBILE
        ========================================== */
        @media (max-width: 767px) {
            .article-right-sidebar {
                gap: 25px;
            }
            .sidebar-author-image {
                height: 180px;
            }
            .sidebar-related-image {
                height: 180px;
            }
            .shock-section .content h2 {
                display: block;
                text-transform: uppercase;
                color: #bd2026;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1.8px;
                padding-bottom: 12px;
                margin-bottom: 16px;
                border-bottom: 2px solid #bd2026;
            }
            .comments .comment:first-child {
                border-top: none;
            }
            .comments .comment {
                padding: 0;
                border-bottom: none;
            }
            .shock-section .content h4 {
                margin-top: 0;
                margin-bottom: 1em;
            }
        }
        /* =========================================
        ISSUE BRIEF SIDEBAR
        ========================================= */
        .issue-brief-widget {
            width: 100%;
            white-space: normal;
            writing-mode: horizontal-tb !important;
        }
        .issue-brief-intro {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            background: rgba(255, 255, 255, 0.97);
            border-left: 3px solid #bd2026;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            writing-mode: horizontal-tb !important;
            transform: none !important;
        }
        .issue-brief-intro .intro-label {
            display: block;
            color: #bd2026;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }
        .issue-brief-intro .intro-line {
            display: block;
            width: 35px;
            height: 2px;
            background: #bd2026;
            margin-bottom: 15px;
        }
        .issue-brief-intro p {
            margin: 0;
            color: #333 !important;
            font-size: 14px;
            line-height: 1.8;
            text-align: left;
            white-space: normal;
            writing-mode: horizontal-tb !important;
        }
        .note {
            font-style: italic;
        }
        .shock-section .content {
            max-width: 100%;
        }
        /* =========================================
        RIGHT SIDEBAR
        ========================================= */
        .article-right-sidebar {
            position: relative;
        }
        /* Author and Issue Brief sections scroll normally */
        .issue-brief-widget,
        .sidebar-author-section {
            position: relative;
        }
        /* =========================================
        STICKY RELATED ARTICLES
        ========================================= */
        .sidebar-related-sticky {
            position: sticky;
            top: 100px;
            align-self: start;
            padding: 10px;
            background: #e3dcdc4d;
        }
        /* =========================================
        RESPONSIVE
        ========================================= */
        @media (max-width: 991px) {
            .sidebar-related-sticky {
                position: static;
            }
        }
        @media print {
            .no-print,
            .no-print * {
                display: none !important;
                visibility: hidden !important;
            }
        }
        /* =========================================
        PDF-ONLY ARTICLE COVER
        ========================================= */
        .pdf-cover-content {
            display: none;
        }
        @media print {
            /* Hide original banner text and metadata */
            .article-cover-section .extended-intro,
            .article-cover-section .banner-metadata {
                display: none !important;
            }
            /* Keep featured image */
            .article-cover-section .image-wrapper {
                position: absolute !important;
                inset: 0 !important;
                width: 100% !important;
                height: 100% !important;
            }
            /* PDF cover page */
            .article-cover-section .banner {
                position: relative !important;
                width: 210mm !important;
                height: 297mm !important;
                min-height: 297mm !important;
                overflow: hidden !important;
                page-break-after: always;
                break-after: page;
            }
            .article-cover-section .image-wrapper img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
            }
            /* PDF gradient */
            .pdf-cover-gradient {
                display: block !important;
                position: absolute !important;
                inset: 0 !important;
                z-index: 5 !important;
                background: linear-gradient(
                    to bottom,
                    transparent 20%,
                    rgba(0,0,0,0.15) 45%,
                    rgba(0,0,0,0.80) 78%,
                    rgba(0,0,0,0.97) 100%
                ) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            /* PDF details at bottom */
            .pdf-cover-content {
                display: block !important;
                position: absolute !important;
                z-index: 10 !important;
                bottom: 0 !important;
                left: 0 !important;
                width: 100% !important;
                padding: 20mm 15mm !important;
                box-sizing: border-box !important;
                color: #fff !important;
            }
            .pdf-cover-content * {
                color: #fff !important;
            }
            .pdf-cover-content .pdf-category {
                color: #fff !important;
                font-size: 12px !important;
                font-weight: 700 !important;
                letter-spacing: 3px !important;
                text-transform: uppercase !important;
            }
            .pdf-cover-content h1 {
                font-size: 34px !important;
                line-height: 1.2 !important;
                margin: 15px 0 !important;
            }
            .pdf-cover-content .pdf-subtitle {
                font-size: 15px !important;
                line-height: 1.6 !important;
            }
            .pdf-cover-content .pdf-divider {
                width: 55px;
                height: 3px;
                background: #bd2026 !important;
                margin: 20px 0;
            }
            .pdf-cover-content .pdf-meta {
                font-size: 12px !important;
                line-height: 2;
            }
            .article-cover-section .overlay {
                display: none !important;
            }
        }
    </style>
    {{-- =========================================
        ARTICLE BANNER
    ========================================== --}}
    <section class="shock-section has-overlay">
        <div class="banner">
            <div class="content-wrapper hidden-print no-print">
                <div class="extended-intro max-w-65 mb-25">
                    <h1 class="title white text-white">
                        <div class="logo-print-only">
                            <img
                                src="{{ URL::asset('images/ORCA Website Banner Logo PNG.png') }}"
                                style="width: 200px; margin-bottom: 2rem;"
                                alt="ORCA">
                        </div>
                        <span class="text-1 text-center text-style-3 text-white">
                            {{ $article->title }}
                        </span>
                    </h1>
                    <p class="aticlesubtitle text-style-9 text-white">
                        {{ $article->subtitle }}
                    </p>
                </div>
            </div>
            {{-- ARTICLE METADATA --}}
            <div class="banner-metadata absolute hidden-print no-print">
                @foreach ($authors as $author)
                    @php
                        $author_meta = App\Models\UserMeta::where(
                            'user_id',
                            $author->id
                        )->first();
                    @endphp
                    <div class="item">
                        <a href="{{ url('author/' . ($author_meta->slug ?? '')) }}"
                           rel="author">
                            <h5 class="text text-style-11 white">
                                <i class="icon fas fa-user-circle"></i>
                                {{ $author->name }}
                            </h5>
                        </a>
                    </div>
                @endforeach
                <div class="item">
                    <h5 class="text text-style-11 white">
                        <i class="icon fas fa-calendar-alt"></i>
                        {{ date_format(date_create($article->created_at), 'M j, Y') }}
                    </h5>
                </div>
                <a href="{{ url('category/' . $category->slug) }}">
                    <div class="item">
                        <h5 class="text text-style-11 white">
                            <i class="icon fas fa-layer-group"></i>
                            {{ $category->category }}
                        </h5>
                    </div>
                </a>
            </div>
            {{-- PDF ONLY COVER CONTENT --}}
            <div class="pdf-cover-content">
                <img
                    src="{{ asset('images/ORCA Website Banner Logo PNG.png') }}"
                    alt="ORCA"
                    style="width:150px; margin-bottom:25px;">
                <div class="pdf-category">
                    {{ $category->category }}
                </div>
                <h1>
                    {{ $article->title }}
                </h1>
                @if (!empty($article->subtitle))
                    <p class="pdf-subtitle">
                        {{ $article->subtitle }}
                    </p>
                @endif
                <div class="pdf-divider"></div>
                <div class="pdf-meta">
                    <strong>Author(s):</strong>
                    @foreach ($authors as $author)
                        {{ $author->name }}{{ !$loop->last ? ', ' : '' }}
                    @endforeach
                    <br>
                    <strong>Published:</strong>
                    {{ $article->created_at->format('F j, Y') }}
                    <br>
                    <strong>Category:</strong>
                    {{ $category->category }}
                </div>
            </div>
            {{-- PDF ONLY GRADIENT --}}
            <div class="pdf-cover-gradient" style="display:none;"></div>
            {{-- ARTICLE FEATURED IMAGE --}}
            <div class="image-wrapper">
                <img
                    src="{{ orcaImage('images/article/' . $article->title_image, 'original') }}"
                    class="image vh-100 fit-cover"
                    alt="{{ $article->title }}"
                    fetchpriority="high"
                    loading="eager"
                    decoding="async">
            </div>
            <div class="overlay black-50 hidden-print"></div>
        </div>
    </section>
    {{-- =========================================
        ARTICLE THREE-COLUMN LAYOUT
        LEFT SIDEBAR | ARTICLE | RIGHT SIDEBAR
    ========================================== --}}
    <section class="shock-section pt-2 pb-2">
        <div class="article-reading-layout">
            {{-- =====================================
                LEFT SIDEBAR - SOCIAL SHARING
            ====================================== --}}
            <div class="side-widget to-left d-only-desktop hidden-print">
                <div class="item">
                    <span class="widget label-icons">
                        {{-- Facebook Share --}}
                        <a
                            href="https://www.facebook.com/sharer.php?u={{ urlencode(url()->current()) }}"
                            class="link black black-hover"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on Facebook">
                            <i class="icon fab fa-facebook-f"></i>
                        </a>
                        {{-- X (Twitter) Share --}}
                        <a
                            href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                            class="link black black-hover"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on X">
                            <i class="icon fab fa-twitter"></i>
                        </a>
                        {{-- LinkedIn Share --}}
                        <a
                            href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}"
                            class="link black black-hover"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on LinkedIn">
                            <i class="icon fab fa-linkedin-in"></i>
                        </a>
                        {{-- WhatsApp Share --}}
                        <a
                            href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' ' . url()->current()) }}"
                            class="link black black-hover"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Share on WhatsApp">
                            <i class="icon fab fa-whatsapp"></i>
                        </a>
                        {{-- Download PDF --}}
                        <a
                            href="javascript:void(0);" id="download-pdf"
                            class="link black black-hover"
                            aria-label="Download as PDF"
                            title="Download PDF">
                            <i class="icon fas fa-file-pdf"></i>
                        </a>
                        <span class="label-line black"></span>
                    </span>
                </div>
            </div>
            {{-- =====================================
                CENTRE COLUMN - ARTICLE CONTENT
            ====================================== --}}
            <div class="article-main-column">
                <div class="container max-w-100">
                    <div class="content scheme-1 p-2">
                        {{-- =====================================
                            ARTICLE SIDEBAR TRACKING REGION
                            Controls visibility of both sidebars.
                        ====================================== --}}
                        <div class="article-sidebar-region">
                            {{-- ARTICLE INTRODUCTION --}}
                            @if (!$isIssueBrief && !$isOpinionPiece && !empty($article->introduction))
                                <p class="introduction">
                                    <strong>
                                        <em>
                                            {{ $article->introduction }}
                                        </em>
                                    </strong>
                                </p>
                            @endif                            
                            @if ($isIssueBrief && $isOpinionPiece && !empty($article->introduction))
                                <p class="introduction d-none d-m-block">
                                    <strong>
                                        <em>
                                            {{ $article->introduction }}
                                        </em>
                                    </strong>
                                </p>
                            @endif
                            {{-- MAIN ARTICLE BODY --}}
                            <div class="article-content">
                                {!! $article->content !!}
                            </div>
                            {{-- =====================================
                                RESPONSIVE ARTICLE TABLES
                            ====================================== --}}
                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    document.querySelectorAll(".article-content table")
                                        .forEach(function (table) {
                                            if (table.parentElement.classList.contains("table-scroll")) {
                                                return;
                                            }
                                            var wrapper = document.createElement("div");
                                            wrapper.classList.add("table-scroll");
                                            table.parentNode.insertBefore(wrapper, table);
                                            wrapper.appendChild(table);
                                        });
                                });
                            </script>
                            <h6 class="note">The views expressed above belong to the author(s).</h6>
                            {{-- =====================================
                                AUTHORS - FULL AUTHOR DETAILS
                            ====================================== --}}
                            @if (!$isOpinionPiece && $authors->isNotEmpty())
                                <div class="comments mt-2">
                                    <h2>Author</h2>
                                    <div class="comments-wrapper">
                                        @foreach ($authors as $author)
                                            @php
                                                $author_meta = App\Models\UserMeta::where(
                                                    'user_id',
                                                    $author->id
                                                )->first();
                                            @endphp
                                            <div class="comment">
                                                <div class="comment-metadata">
                                                    <div class="comment-author">
                                                        <div class="author-photo">
                                                            <img
                                                                src="{{ orcaImage('images/author/' . ($author_meta->avatar ?? ''), 'thumbnail') }}"
                                                                class="image shadow"
                                                                alt="{{ $author->name }}"
                                                                loading="lazy">
                                                        </div>
                                                        <a
                                                            href="{{ url('author/' . ($author_meta->slug ?? '')) }}"
                                                            rel="author"
                                                            class="link gray primary-hover">
                                                            <h5 class="author-name">
                                                                {{ $author->name }}
                                                            </h5>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="comment-content">
                                                    <p>
                                                        {{ $author_meta->about ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="comments mt-2 d-none d-m-block">
                                    <h2>Author</h2>
                                    <div class="comments-wrapper">
                                        @foreach ($authors as $author)
                                            @php
                                                $author_meta = App\Models\UserMeta::where(
                                                    'user_id',
                                                    $author->id
                                                )->first();
                                            @endphp
                                            <div class="comment">
                                                <div class="comment-metadata">
                                                    <div class="comment-author">
                                                        <div class="author-photo">
                                                            <img
                                                                src="{{ orcaImage('images/author/' . ($author_meta->avatar ?? ''), 'thumbnail') }}"
                                                                class="image shadow"
                                                                alt="{{ $author->name }}"
                                                                loading="lazy">
                                                        </div>
                                                        <a
                                                            href="{{ url('author/' . ($author_meta->slug ?? '')) }}"
                                                            rel="author"
                                                            class="link gray primary-hover">
                                                            <h5 class="author-name">
                                                                {{ $author->name }}
                                                            </h5>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="comment-content">
                                                    <p>
                                                        {{ $author_meta->about ?? '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            {{-- =====================================
                                ARTICLE TAGS
                            ====================================== --}}
                            @if ($tags->isNotEmpty())
                                <div class="block-section">
                                    <h2>Tags</h2>
                                    <div class="tag-cloud">
                                        @foreach ($tags as $tag)
                                            <a
                                                href="{{ url('tag/' . $tag->slug) }}"
                                                class="link">
                                                <span class="badge outline gray-50 primary-hover">
                                                    <span class="badge-text gray white-hover">
                                                        {{ $tag->tag }}
                                                    </span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div class="sidebar-related-section d-none d-m-block hidden-print no-print">
                                <span class="sidebar-section-label">
                                    RELATED READING
                                </span>
                                @forelse ($relatedArticles as $related)
                                    <article class="sidebar-related-card">
                                        <a
                                            href="{{ url('article/' . $related->slug) }}"
                                            class="sidebar-related-image">
                                            <img
                                                src="{{ orcaImage('images/article/' . $related->title_image, 'card') }}"
                                                alt="{{ $related->title }}"
                                                loading="lazy"
                                                decoding="async">
                                        </a>
                                        <div class="sidebar-related-content">
                                            <span class="sidebar-related-date">
                                                {{ $related->created_at->format('M j, Y') }}
                                            </span>
                                            <h4>
                                                <a href="{{ url('article/' . $related->slug) }}">
                                                    {{ $related->title }}
                                                </a>
                                            </h4>
                                        </div>
                                    </article>
                                @empty
                                    <p class="sidebar-no-related">
                                        No related articles are currently available.
                                    </p>
                                @endforelse
                            </div>
                        </div>
                        {{-- END ARTICLE SIDEBAR TRACKING REGION --}}
                    </div>
                </div>
            </div>
            
            {{-- =====================================
                RIGHT SIDEBAR
                OPINION PIECES:
                Authors + Related Articles
                ISSUE BRIEFS:
                Brief Introduction + Related Articles
                OTHER CATEGORIES:
                Related Articles Only
            ====================================== --}}
            <div class="side-widget to-right d-only-desktop">
                <div class="item">
                    <div class="article-right-sidebar">
                        {{-- =====================================
                            ISSUE BRIEF - INTRODUCTION
                        ====================================== --}}
                        @if ($isIssueBrief && !empty($article->introduction))
                            <div class="issue-brief-widget">
                                <div class="issue-brief-intro">
                                    <span class="intro-label">
                                        THIS BRIEF
                                    </span>
                                    <span class="intro-line"></span>
                                    <p>
                                        {{ $article->introduction }}
                                    </p>
                                </div>
                            </div>
                        @endif
                        {{-- =====================================
                            OPINION PIECES - AUTHOR DETAILS
                        ====================================== --}}
                        @if ($isOpinionPiece && $authors->isNotEmpty())
                            <div class="sidebar-author-section">
                                <span class="sidebar-section-label">
                                    ABOUT THE AUTHOR(S)
                                </span>
                                @foreach ($authors as $author)
                                    @php
                                        $author_meta = App\Models\UserMeta::where(
                                            'user_id',
                                            $author->id
                                        )->first();
                                    @endphp
                                    <div class="sidebar-author-card">
                                        <a
                                            href="{{ url('author/' . ($author_meta->slug ?? '')) }}"
                                            class="sidebar-author-image">
                                            <img
                                                src="{{ orcaImage('images/author/' . ($author_meta->avatar ?? ''), 'thumbnail') }}"
                                                alt="{{ $author->name }}"
                                                loading="lazy"
                                                decoding="async">
                                        </a>
                                        <div class="sidebar-author-info">
                                            <h4>
                                                <a href="{{ url('author/' . ($author_meta->slug ?? '')) }}">
                                                    {{ $author->name }}
                                                </a>
                                            </h4>
                                            @if (!empty($author_meta->about))
                                                <p>
                                                    {{ Str::limit(strip_tags($author_meta->about), 120) }}
                                                </p>
                                            @endif
                                            <a
                                                href="{{ url('author/' . ($author_meta->slug ?? '')) }}"
                                                class="sidebar-author-link">
                                                View Profile →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        
                        {{-- =====================================
                            RELATED ARTICLES
                            ALL ARTICLE CATEGORIES
                        ====================================== --}}
                        <div class="sidebar-related-sticky hidden-print no-print">
                            <div class="sidebar-related-section">
                                <span class="sidebar-section-label hidden-print">
                                    RELATED READING
                                </span>
                                @forelse ($relatedArticles as $related)
                                    <article class="sidebar-related-card hidden-print">
                                        <a
                                            href="{{ url('article/'. $related->id . '/' . $related->slug) }}"
                                            class="sidebar-related-image">
                                            <img
                                                src="{{ orcaImage('images/article/' . $related->title_image, 'card') }}"
                                                alt="{{ $related->title }}"
                                                loading="lazy"
                                                decoding="async">
                                        </a>
                                        <div class="sidebar-related-content">
                                            <span class="sidebar-related-date">
                                                {{ $related->created_at->format('M j, Y') }}
                                            </span>
                                            <h4>
                                                <a href="{{ url('article/'. $related->id . '/'  . $related->slug) }}">
                                                    {{ $related->title }}
                                                </a>
                                            </h4>
                                        </div>
                                    </article>
                                @empty
                                    <p class="sidebar-no-related">
                                        No related articles are currently available.
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- =========================================
        ARTICLE SIDEBAR VISIBILITY CONTROLLER
        One observer controls both sidebars.
        Sidebars appear only while the article
        reading region is within the viewport.
    ========================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const articleRegion = document.querySelector(
                '.article-sidebar-region'
            );
            const sidebars = document.querySelectorAll(
                '.article-reading-layout .side-widget'
            );
            // Check required elements.
            if (!articleRegion || !sidebars.length) {
                return;
            }
            // Hide all sidebars initially.
            sidebars.forEach(function (sidebar) {
                sidebar.classList.remove('is-visible');
            });
            // Create visibility observer.
            const sidebarObserver = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        const isArticleVisible = entry.isIntersecting;
                        // Update both sidebars together.
                        sidebars.forEach(function (sidebar) {
                            sidebar.classList.toggle(
                                'is-visible',
                                isArticleVisible
                            );
                        });
                    });
                },
                {
                    threshold: 0
                }
            );
            // Observe the article reading region.
            sidebarObserver.observe(articleRegion);
        });
        /** * Print as PDF */
        let printTracked = false;
        let pdfDownloadTriggered = false; /** * Track article action */
        function trackArticleAction(type) {
            fetch('{{ route('article.print') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    article_id: {{ $article->id }},
                    action: type
                }),
                keepalive: true
            });
        }
        /** * Normal Print Tracking */
        window.addEventListener('beforeprint', function() {
            // Don't count PDF button as normal print
            if (pdfDownloadTriggered) {
                return;
            }
            if (printTracked) {
                return;
            }
            printTracked = true;
            trackArticleAction('print');
        });
        /** * Download PDF Button */
        document.getElementById('download-pdf').addEventListener('click', function() {
            // Track PDF download
            trackArticleAction('pdf');
            // Prevent beforeprint from counting this as a normal print
            pdfDownloadTriggered = true;
            // Open browser print dialog
            window.print();
            // Reset after print dialog closes
            setTimeout(function() {
                pdfDownloadTriggered = false;
            }, 1000);
        });
    </script>
@endsection
{{-- =========================================
    ARTICLE VIEW COUNTER
========================================= --}}
@php
    App\Models\Article::where('id', $article->id)
        ->increment('views');
@endphp
