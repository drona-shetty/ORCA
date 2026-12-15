@extends('web')
@section('title', 'Events | ORCA - Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA events, ORCA conferences, China Asia events, India China discussions, GCNS 2024, ORCA
    seminars')
@section('meta_description', 'Explore ORCA events, conferences, seminars, and strategic discussions focused on China,
    Asia, and India-China relations.')
@section('meta')
    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- Preload Hero Image -->
    <link rel="preload" as="image"
        href="{{ asset('images/gcnsorca.jpg') }}">
    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Events | ORCA" />
    <meta property="og:description"
        content="Explore ORCA conferences, seminars, and strategic events focused on China and Asia." />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image"
        content="{{ asset('images/gcnsorca.jpg') }}" />
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Events | ORCA">
    <meta name="twitter:description"
        content="Explore ORCA conferences, seminars, and strategic events focused on China and Asia.">
    <meta name="twitter:image"
        content="{{ asset('images/gcnsorca.jpg') }}">
    <!-- Event Page Schema -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "ORCA Events",
        "url": "{{ url()->current() }}",
        "description": "ORCA events, seminars, strategic dialogues and conferences related to China and Asia.",
        "publisher": {
            "@type": "Organization",
            "name": "ORCA",
            "url": "{{ url('/') }}"
        }
    }
    </script>
@endsection
@section('content')
    <style>
        /* =====================================================
        HEADER
        ===================================================== */
        .shock-header .navbar .navbar-nav .nav-link {
            color: #111 !important;
        }
        /* =====================================================
        PAGE BASE
        ===================================================== */
        .orca-events-page {
            background: #fff;
            color: #222;
            padding-bottom: 70px;
        }
        .orca-events-container {
            width: 90%;
            max-width: 1320px;
            margin: auto;
        }
        /* =====================================================
        INTRODUCTION
        ===================================================== */
        .orca-events-intro {
            padding: 80px 0 35px;
            border-bottom: 1px solid #e9e9e9;
            text-align: center;
        }
        .orca-events-label {
            display: block;
            margin-bottom: 15px;
            color: #c62828;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .orca-events-heading {
            margin: 0px;
            color: #171717;
            font-size: clamp(38px, 5vw, 62px);
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -2px;
            font-family: Monserat;
        }
        .orca-events-heading span {
            color: #c62828;
        }
        .orca-events-description {
            max-width: 760px;
            margin: auto;
            color: #666;
            font-size: 16px;
            line-height: 1.85;
        }
        /* =====================================================
        GCNS FEATURED LINK
        ===================================================== */
        .orca-gcns-feature {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            margin-top: 40px;
            padding: 30px 35px;
            overflow: hidden;
            background: #202b38;
            border-radius: 4px;
            color: #fff;
        }
        .orca-gcns-feature-content {
            position: relative;
            z-index: 2;
        }
        .orca-gcns-feature-label {
            display: block;
            margin-bottom: 8px;
            color: #e5a3a3;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .orca-gcns-feature h2 {
            margin: 0 0 8px;
            color: #fff;
            font-size: 25px;
            font-weight: 700;
        }
        .orca-gcns-feature p {
            margin: 0;
            color: rgba(255,255,255,.75);
            font-size: 13px;
            line-height: 1.7;
        }
        .orca-gcns-link {
            position: relative;
            z-index: 2;
            flex-shrink: 0;
            padding: 12px 20px;
            border: 1px solid rgba(255,255,255,.6);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-decoration: none;
            text-transform: uppercase;
            transition: all .3s ease;
        }
        .orca-gcns-link:hover {
            background: #fff;
            color: #202b38;
        }
        /* =====================================================
        EVENT ARCHIVE HEADER
        ===================================================== */
        .orca-events-archive {
            padding: 45px 0 20px;
        }
        .orca-archive-heading {
            margin-bottom: 35px;
        }
        .orca-archive-heading h2 {
            margin: 0 0 10px;
            color: #202020;
            font-size: 34px;
            font-weight: 700;
            letter-spacing: -1px;
        }
        .orca-archive-heading p {
            margin: 0;
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }
        .orca-archive-heading::after {
            content: "";
            display: block;
            width: 55px;
            height: 3px;
            margin-top: 20px;
            background: #c62828;
        }
        /* =====================================================
        EVENT GRID
        ===================================================== */
        .orca-events-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px 25px;
        }
        /* =====================================================
        LOAD MORE
        ===================================================== */
        .orca-load-more-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 45px;
        }
        #load-more {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 190px;
            margin: auto;
        }
        #load-more.loading {
            pointer-events: none;
            opacity: .65;
        }
        /* =====================================================
        EMPTY STATE
        ===================================================== */
        .orca-events-empty {
            padding: 60px 20px;
            text-align: center;
            border: 1px solid #eee;
        }
        .orca-events-empty h3 {
            color: #222;
            font-size: 22px;
        }
        .orca-events-empty p {
            margin: 0;
            color: #777;
            font-size: 14px;
        }
        /* =====================================================
        RESPONSIVE
        ===================================================== */
        @media (max-width: 991px) {
            .orca-events-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 25px 18px;
            }
        }
        @media (max-width: 767px) {
            .orca-events-container {
                width: 92%;
            }
            .orca-events-intro {
                padding: 50px 0 35px;
            }
            .orca-events-heading {
                letter-spacing: -1px;
                margin-top: 20px;
            }
            .orca-events-description {
                font-size: 14px;
            }
            .orca-gcns-feature {
                align-items: flex-start;
                flex-direction: column;
                padding: 25px;
            }
            .orca-gcns-feature h2 {
                font-size: 21px;
            }
            .orca-events-archive {
                padding-top: 45px;
            }
            .orca-archive-heading h2 {
                font-size: 28px;
            }
            .orca-events-grid {
                gap: 20px 13px;
            }
        }
        @media (max-width: 480px) {
            .orca-events-grid {
                grid-template-columns: 1fr;
            }
        }
        /* =====================================================
        EVENT CARD
        ===================================================== */
        .orca-event-card {
            min-width: 0;
            overflow: hidden;
            background: #fff;
            border: 1px solid #eaeaea;
            border-radius: 3px;
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .orca-event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .07);
        }
        /* Image */
        .orca-event-image {
            height: 230px;
            overflow: hidden;
            background: #eee;
        }
        .orca-event-image a {
            display: block;
            width: 100%;
            height: 100%;
        }
        .orca-event-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }
        .orca-event-card:hover .orca-event-image img {
            transform: scale(1.05);
        }
        /* Content */
        .orca-event-content {
            padding: 24px;
        }
        .orca-event-date {
            display: block;
            margin-bottom: 14px;
            color: #c62828;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }
        .orca-event-category {
            display: inline-block;
            margin-bottom: 12px;
            color: #888;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }
        .orca-event-title {
            margin: 0 0 12px;
            color: #222;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.4;
        }
        .orca-event-title a {
            color: inherit;
            text-decoration: none;
        }
        .orca-event-title a:hover {
            color: #c62828;
        }
        .orca-event-description {
            display: -webkit-box;
            overflow: hidden;
            min-height: 48px;
            margin: 0 0 22px;
            color: #777;
            font-size: 13px;
            line-height: 1.8;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }
        /* Footer */
        .orca-event-footer {
            padding-top: 16px;
            border-top: 1px solid #eee;
        }
        .orca-event-footer a {
            color: #c62828;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-decoration: none;
            text-transform: uppercase;
        }
        .orca-event-footer a:hover {
            color: #941b1b;
        }
        /* Mobile */
        @media (max-width: 767px) {
            .orca-event-image {
                height: 200px;
            }
            .orca-event-content {
                padding: 18px;
            }
            .orca-event-title {
                font-size: 17px;
            }
        }
    </style>
    <div class="orca-events-page">
        <!-- ==========================================
            INTRODUCTION
        =========================================== -->
        <section class="orca-events-intro">
            <div class="orca-events-container">
                <h1 class="orca-events-heading">
                    Events
                </h1>
            </div>
        </section>
        <!-- ==========================================
            GCNS FEATURE
        =========================================== -->
        <section class="orca-events-container">
            <div class="orca-gcns-feature">
                <div class="orca-gcns-feature-content">
                    <span class="orca-gcns-feature-label">
                        Featured Event Series
                    </span>
                    <h2>
                        Global Conference on New Sinology (GCNS)
                    </h2>
                    <p>
                        Explore the GCNS conference photographs,
                        discussions and event highlights.
                    </p>
                </div>
                <a href="{{ url('pages/gcns') }}"
                    class="orca-gcns-link">
                    Explore GCNS
                    <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
            </div>
        </section>
        <!-- ==========================================
            EVENT ARCHIVE
        =========================================== -->
        @if($upcomingEvents->isNotEmpty())
            <section class="orca-events-archive">
                <div class="orca-events-container">
                    <div class="orca-archive-heading">
                        <h2>
                            Upcoming Events
                        </h2>
                    </div>
                    <!-- Event Cards -->
                    <div class="orca-events-grid"
                        id="items-container">
                        @foreach ($upcomingEvents as $article)
                            <article class="orca-event-card">
                                <!-- Event Image -->
                                <div class="orca-event-image">
                                    <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}"
                                        aria-label="Read {{ $article->title }}">
                                        <x-webp-image
                                            src="{{ asset('images/article/' . $article->title_image) }}"
                                            alt="{{ $article->title }}"
                                            class="image" />
                                    </a>
                                </div>

                                <!-- Event Content -->
                                <div class="orca-event-content">
                                    <!-- Date -->
                                    <span class="orca-event-date">
                                        <i class="fa-regular fa-calendar me-2"></i>
                                        {{ \Carbon\Carbon::parse($article->created_at)->format('d F Y') }}
                                    </span>

                                    <!-- Title -->
                                    <h3 class="orca-event-title">
                                        <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>

                                    <!-- Description -->
                                    @if($article->subtitle)
                                        <p class="orca-event-description">
                                            {{ $article->subtitle }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section class="orca-events-archive">
            <div class="orca-events-container">
                <div class="orca-archive-heading">
                    <h2>
                        Past Events
                    </h2>
                </div>
                <!-- Event Cards -->
                <div class="orca-events-grid"
                    id="items-container">
                    @include('frontend.events.partial')
                </div>
                <!-- Empty State -->
                <div class="orca-events-empty"
                    id="events-empty"
                    style="display:none;">
                    <h3>No Events Available</h3>
                    <p>
                        There are currently no events to display.
                    </p>
                </div>
                <!-- Pagination -->
                <input type="hidden" id="page" value="1">
                <div class="orca-load-more-wrapper">
                    <button
                        class="button double-edge transparent black-hover"
                        id="load-more"
                        type="button">
                        <span class="button-text black white-hover">
                            Load More Events
                        </span>
                        <span class="overlay gray-50 magnetic-effect"></span>
                    </button>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('scripts')
    <script>
    $(document).ready(function () {
        let page = 1;
        let loading = false;
        const loadMoreButton = $('#load-more');
        const itemsContainer = $('#items-container');
        // ==========================================
        // INITIAL EMPTY STATE
        // ==========================================
        if (itemsContainer.children('.orca-event-card').length === 0) {
            $('#events-empty').show();
            loadMoreButton.hide();
        }
        // ==========================================
        // LOAD MORE EVENTS
        // ==========================================
        loadMoreButton.on('click', function () {
            if (loading) {
                return;
            }
            loading = true;
            const buttonText = loadMoreButton.find('.button-text');
            loadMoreButton.addClass('loading');
            buttonText.text('Loading...');
            $.ajax({
                url: window.location.pathname + '?page=' + (page + 1),
                type: 'GET',
                success: function (data) {
                    const response = $('<div>').html(data);
                    const newEvents = response.find('.orca-event-card');
                    if (newEvents.length === 0) {
                        loadMoreButton.remove();
                        return;
                    }
                    itemsContainer.append(newEvents);
                    page++;
                    $('#page').val(page);
                    if (newEvents.length < 6) {
                        loadMoreButton.remove();
                    }
                },
                error: function () {
                    buttonText.text('Try Again');
                },
                complete: function () {
                    loading = false;
                    loadMoreButton.removeClass('loading');
                    if (loadMoreButton.length) {
                        buttonText.text('Load More Events');
                    }
                }
            });
        });
    });
    </script>
@endsection