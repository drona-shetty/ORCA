@extends('web')
@section('title', 'ORCA Events | Conferences, Dialogues & Strategic Forums on China and Asia')
@section('meta_keywords', 'ORCA events, China conferences India, Asia strategic dialogue, Indo-Pacific events, ORCA seminars, geopolitics conferences')
@section('meta_description', 'Explore ORCA events, conferences, strategic dialogues, and academic forums focused on China, Asia, Indo-Pacific geopolitics, security, trade, and international relations.')
@section('meta')
    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="ORCA Events">
    <meta property="og:description"
        content="Explore ORCA conferences, seminars, strategic dialogues, and geopolitical events focused on China and Asia.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/gcnsorca.jpg') }}">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="ORCA Events">
    <meta name="twitter:description"
        content="Explore ORCA conferences and strategic dialogues on China and Asia.">
    <meta name="twitter:image" content="{{ asset('images/gcnsorca.jpg') }}">
    <!-- Structured Data -->
    <script type="application/ld+json">
        {
            "@context":"https://schema.org",
            "@type":"CollectionPage",
            "name":"ORCA Events",
            "url":"{{ url()->current() }}",
            "description":"Events, seminars, and strategic dialogues conducted by ORCA."
        }
    </script>
@endsection

@section('content')
@php
    $eventArticles = \App\Models\Article::select(
        'id',
        'category',
        'title',
        'slug',
        'subtitle',
        'title_image',
        'created_at'
    )
        ->where('category', '31')
        ->where('status', 'approved')
        ->orderBy('created_at', 'desc')
        ->get();

    $featuredEvent = $eventArticles->first();

    $archiveEvents = $eventArticles->slice(1)->values();

    $eventYears = $eventArticles
        ->map(function ($article) {
            return \Carbon\Carbon::parse($article->created_at)->format('Y');
        })
        ->unique()
        ->sortDesc()
        ->values();
@endphp
<style>
/* =====================================================
   HEADER
===================================================== */
.shock-header .navbar .navbar-nav .nav-link {
    color: #111 !important;
}
/* =====================================================
   GLOBAL EVENT PAGE
===================================================== */
.orca-events-page {
    background: #fff;
    color: #202020;
    padding-bottom: 70px;
}
.orca-events-page * {
    box-sizing: border-box;
}
.orca-events-container {
    width: 90%;
    max-width: 1320px;
    margin: 0 auto;
}
/* =====================================================
   PAGE INTRODUCTION
===================================================== */
.orca-events-intro {
    padding: 75px 0 55px;
    border-bottom: 1px solid #e9e9e9;
}
.orca-events-eyebrow {
    display: inline-block;
    margin-bottom: 14px;
    color: #c62828;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}
.orca-events-heading {
    margin: 0 0 18px;
    color: #171717;
    font-size: clamp(38px, 5vw, 64px);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -2px;
}
.orca-events-heading span {
    color: #c62828;
}
.orca-events-description {
    max-width: 720px;
    margin: 0;
    color: #666;
    font-size: 16px;
    line-height: 1.8;
}
/* =====================================================
   FEATURED EVENT
===================================================== */
.orca-featured-section {
    padding: 55px 0 65px;
}
.orca-section-label {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
    color: #252525;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}
.orca-section-label::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #e5e5e5;
}
.orca-featured-card {
    position: relative;
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    min-height: 390px;
    overflow: hidden;
    background: #f5f5f5;
    border-radius: 5px;
}
.orca-featured-image {
    position: relative;
    min-height: 390px;
    overflow: hidden;
    background: #e5e5e5;
}
.orca-featured-image img {
    width: 100%;
    height: 100%;
    min-height: 390px;
    object-fit: cover;
    display: block;
    transition: transform .6s ease;
}
.orca-featured-card:hover .orca-featured-image img {
    transform: scale(1.04);
}
.orca-featured-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    padding: 45px;
}
.orca-event-date {
    margin-bottom: 17px;
    color: #c62828;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}
.orca-featured-title {
    margin: 0 0 18px;
    color: #202020;
    font-size: clamp(25px, 3vw, 37px);
    font-weight: 700;
    line-height: 1.25;
}
.orca-featured-description {
    display: -webkit-box;
    overflow: hidden;
    margin-bottom: 25px;
    color: #686868;
    font-size: 14px;
    line-height: 1.8;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
}
.orca-event-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 5px;
    border-bottom: 1px solid #c62828;
    color: #c62828;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    text-decoration: none;
    text-transform: uppercase;
    transition: gap .3s ease;
}
.orca-event-link:hover {
    gap: 17px;
    color: #9f1d1d;
}
.orca-event-link i {
    font-size: 12px;
}
/* =====================================================
   EVENT ARCHIVE
===================================================== */
.orca-event-archive {
    padding: 30px 0 20px;
}
.orca-archive-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 25px;
    margin-bottom: 35px;
}
.orca-archive-heading {
    margin: 0 0 8px;
    color: #1c1c1c;
    font-size: 32px;
    font-weight: 700;
    letter-spacing: -1px;
}
.orca-archive-subtitle {
    margin: 0;
    color: #777;
    font-size: 14px;
}
/* =====================================================
   YEAR FILTER
===================================================== */
.orca-year-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}
.orca-year-filter {
    padding: 9px 17px;
    border: 1px solid #dedede;
    border-radius: 3px;
    background: #fff;
    color: #555;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all .25s ease;
}
.orca-year-filter:hover,
.orca-year-filter.active {
    border-color: #c62828;
    background: #c62828;
    color: #fff;
}
/* =====================================================
   EVENT CARDS
===================================================== */
.orca-events-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 35px 25px;
}
.orca-event-card {
    min-width: 0;
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 4px;
    overflow: hidden;
    transition: transform .3s ease, box-shadow .3s ease;
}
.orca-event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
}
.orca-event-card-image {
    position: relative;
    height: 225px;
    overflow: hidden;
    background: #eee;
}
.orca-event-card-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform .5s ease;
}
.orca-event-card:hover .orca-event-card-image img {
    transform: scale(1.06);
}
.orca-event-card-body {
    padding: 24px 22px 25px;
}
.orca-event-card-date {
    display: block;
    margin-bottom: 13px;
    color: #c62828;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}
.orca-event-card-title {
    display: -webkit-box;
    overflow: hidden;
    min-height: 58px;
    margin: 0 0 12px;
    color: #242424;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.45;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.orca-event-card-description {
    display: -webkit-box;
    overflow: hidden;
    min-height: 48px;
    margin: 0 0 22px;
    color: #777;
    font-size: 13px;
    line-height: 1.7;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.orca-event-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 17px;
    border-top: 1px solid #eee;
}
.orca-event-category {
    color: #777;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.orca-event-card-footer a {
    color: #c62828;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .7px;
    text-decoration: none;
    text-transform: uppercase;
}
.orca-event-card-footer a:hover {
    color: #8d1717;
}
/* =====================================================
   LOAD MORE
===================================================== */
.orca-load-more-wrapper {
    display: flex;
    justify-content: center;
    padding-top: 50px;
}
.orca-load-more {
    min-width: 180px;
    padding: 14px 28px;
    border: 1px solid #c62828;
    border-radius: 3px;
    background: transparent;
    color: #c62828;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    cursor: pointer;
    transition: all .3s ease;
}
.orca-load-more:hover {
    background: #c62828;
    color: #fff;
}
.orca-load-more[hidden] {
    display: none !important;
}
/* =====================================================
   EMPTY STATES
===================================================== */
.orca-events-empty {
    grid-column: 1 / -1;
    padding: 65px 20px;
    border: 1px solid #eee;
    text-align: center;
}
.orca-events-empty h3 {
    margin-bottom: 10px;
    color: #252525;
    font-size: 22px;
}
.orca-events-empty p {
    margin: 0;
    color: #777;
    font-size: 14px;
}
/* =====================================================
   RESPONSIVE STYLES
===================================================== */
@media (max-width: 991px) {
    .orca-featured-card {
        grid-template-columns: 1fr 1fr;
    }
    .orca-featured-content {
        padding: 30px;
    }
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
    }
    .orca-events-description {
        font-size: 14px;
    }
    .orca-featured-section {
        padding: 35px 0 45px;
    }
    .orca-featured-card {
        grid-template-columns: 1fr;
    }
    .orca-featured-image,
    .orca-featured-image img {
        min-height: 250px;
        height: 250px;
    }
    .orca-featured-content {
        padding: 27px 23px 30px;
    }
    .orca-featured-title {
        font-size: 27px;
    }
    .orca-archive-header {
        align-items: flex-start;
        margin-bottom: 25px;
    }
    .orca-archive-heading {
        font-size: 27px;
    }
    .orca-year-filters {
        gap: 7px;
    }
    .orca-year-filter {
        padding: 8px 13px;
    }
    .orca-events-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px 12px;
    }
    .orca-event-card-image {
        height: 165px;
    }
    .orca-event-card-body {
        padding: 17px 13px;
    }
    .orca-event-card-title {
        min-height: 54px;
        font-size: 15px;
    }
    .orca-event-card-description {
        font-size: 12px;
    }
    .orca-event-card-footer {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }
}
@media (max-width: 420px) {
    .orca-events-grid {
        grid-template-columns: 1fr;
    }
    .orca-event-card-image {
        height: 210px;
    }
    .orca-event-card-title {
        min-height: auto;
        font-size: 18px;
    }
    .orca-event-card-description {
        min-height: auto;
    }
}
</style>
<div class="orca-events-page">
    <!-- ==========================================
         PAGE INTRODUCTION
    =========================================== -->
    <section class="orca-events-intro">
        <div class="orca-events-container">
            <span class="orca-events-eyebrow">
                ORCA / Events
            </span>
            <h1 class="orca-events-heading">
                Past Events at <span>ORCA.</span>
            </h1>
            <p class="orca-events-description">
                Explore the conferences, seminars, discussions and
                dialogues organised by the Organisation for Research
                on China and Asia. Discover conversations and ideas
                that contribute to a deeper understanding of China,
                India-China relations and the wider Asian region.
            </p>
        </div>
    </section>

    <!-- ==========================================
         FEATURED LATEST EVENT
    =========================================== -->
    @if($featuredEvent)
        <section class="orca-featured-section">
            <div class="orca-events-container">
                <div class="orca-section-label">
                    Featured Event
                </div>
                <article class="orca-featured-card">
                    <div class="orca-featured-image">
                        <img
                            src="{{ asset('images/article/' . $featuredEvent->title_image) }}"
                            alt="{{ $featuredEvent->title }}"
                            loading="eager"
                            decoding="async"
                        >
                    </div>
                    <div class="orca-featured-content">
                        <span class="orca-event-date">
                            {{ \Carbon\Carbon::parse($featuredEvent->created_at)->format('d F Y') }}
                        </span>
                        <h2 class="orca-featured-title">
                            {{ $featuredEvent->title }}
                        </h2>
                        @if($featuredEvent->subtitle)
                            <p class="orca-featured-description">
                                {{ $featuredEvent->subtitle }}
                            </p>
                        @endif
                        <a
                            href="{{ url('article/' . $featuredEvent->id . '/' . $featuredEvent->slug) }}"
                            class="orca-event-link"
                        >
                            Explore Event
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        </section>
    @endif

    <!-- ==========================================
         PAST EVENTS ARCHIVE
    =========================================== -->
    <section class="orca-event-archive">
        <div class="orca-events-container">
            <div class="orca-archive-header">
                <div>
                    <h2 class="orca-archive-heading">
                        Event Archive
                    </h2>
                    <p class="orca-archive-subtitle">
                        Browse our past conferences, seminars and discussions.
                    </p>
                </div>
                <!-- Dynamic year filters -->
                <div class="orca-year-filters"
                     id="orca-year-filters">
                    <button
                        type="button"
                        class="orca-year-filter active"
                        data-year="all"
                    >
                        All Events
                    </button>
                    @foreach($eventYears as $year)
                        <button
                            type="button"
                            class="orca-year-filter"
                            data-year="{{ $year }}"
                        >
                            {{ $year }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- ======================================
                 EVENT GRID
            ======================================= -->
            <div class="orca-events-grid"
                 id="orca-events-grid">
                @forelse($archiveEvents as $article)
                    <article
                        class="orca-event-card orca-event-item"
                        data-year="{{ \Carbon\Carbon::parse($article->created_at)->format('Y') }}"
                    >
                        <div class="orca-event-card-image">
                            <img
                                src="{{ asset('images/article/' . $article->title_image) }}"
                                alt="{{ $article->title }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>

                        <div class="orca-event-card-body">
                            <span class="orca-event-card-date">
                                {{ \Carbon\Carbon::parse($article->created_at)->format('d F Y') }}
                            </span>
                            <h3 class="orca-event-card-title">
                                {{ $article->title }}
                            </h3>
                            <p class="orca-event-card-description">
                                {{ $article->subtitle ?: 'Explore this ORCA event and discover more about the discussions and insights.' }}
                            </p>
                            <div class="orca-event-card-footer">
                                <span class="orca-event-category">
                                    ORCA Event
                                </span>
                                <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}">
                                    View Event →
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="orca-events-empty">
                        <h3>No Past Events Yet</h3>
                        <p>
                            Our previous events will appear here.
                            Please check back soon.
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- ======================================
                 NO FILTER RESULTS
            ======================================= -->
            <div class="orca-events-empty"
                 id="orca-no-filter-results"
                 style="display:none;">
                <h3>No Events Found</h3>
                <p>
                    There are no events available for the selected year.
                </p>
            </div>

            <!-- ======================================
                 LOAD MORE
            ======================================= -->
            @if($archiveEvents->count() > 6)
                <div class="orca-load-more-wrapper"
                     id="orca-load-more-wrapper">
                    <button
                        type="button"
                        class="orca-load-more"
                        id="orca-load-more"
                    >
                        Load More Events
                    </button>
                </div>
            @endif
        </div>
    </section>
</div>

<!-- ==============================================
     EVENT ARCHIVE JAVASCRIPT
================================================ -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const eventCards = Array.from(
        document.querySelectorAll('.orca-event-item')
    );
    const filterButtons = document.querySelectorAll(
        '.orca-year-filter'
    );
    const loadMoreButton = document.getElementById(
        'orca-load-more'
    );
    const noResults = document.getElementById(
        'orca-no-filter-results'
    );
    const loadMoreWrapper = document.getElementById(
        'orca-load-more-wrapper'
    );
    // ==========================================
    // CONFIGURATION
    // ==========================================
    const initialVisible = 6;
    const loadMoreCount = 6;
    let currentYear = 'all';
    let visibleCount = initialVisible;
    // ==========================================
    // FILTER + DISPLAY EVENTS
    // ==========================================
    function updateEvents() {
        const filteredEvents = eventCards.filter(function (card) {
            if (currentYear === 'all') {
                return true;
            }
            return card.dataset.year === currentYear;
        });
        // Hide all cards first
        eventCards.forEach(function (card) {
            card.style.display = 'none';
        });
        // Show filtered cards
        filteredEvents.forEach(function (card, index) {
            if (index < visibleCount) {
                card.style.display = '';
            }
        });
        // Empty state
        if (noResults) {
            noResults.style.display =
                filteredEvents.length === 0 ? 'block' : 'none';
        }
        // Load More visibility
        if (loadMoreWrapper) {
            loadMoreWrapper.style.display =
                filteredEvents.length > visibleCount ? 'flex' : 'none';
        }
    }
    // ==========================================
    // YEAR FILTER BUTTONS
    // ==========================================
    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            filterButtons.forEach(function (item) {
                item.classList.remove('active');
            });
            this.classList.add('active');
            currentYear = this.dataset.year;
            visibleCount = initialVisible;
            updateEvents();
        });
    });
    // ==========================================
    // LOAD MORE EVENTS
    // ==========================================
    if (loadMoreButton) {
        loadMoreButton.addEventListener('click', function () {
            visibleCount += loadMoreCount;
            updateEvents();
        });
    }
    // Initial display
    updateEvents();
});
</script>
@endsection
