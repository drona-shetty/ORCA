@extends('web')
@section('title', 'Special Reports | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, Special Reports, Special Issues, China research, Asia policy')
@section('meta_description', 'Explore ORCA Special Reports and Special Issues: in-depth research, policy analysis and thematic publications on China and Asia.')
@section('content')

<style>
    .orca-special-page {
        background: #f7f7f4;
        color: #171717;
    }

    /* Hero */
    .orca-special-hero {
        position: relative;
        overflow: hidden;
        padding: 92px 0 76px;
        background: #111;
        color: #fff;
    }

    .orca-special-hero:after {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        right: 7%;
        top: -190px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow: 0 0 0 38px rgba(255,255,255,.025),
                    0 0 0 78px rgba(255,255,255,.02);
        pointer-events: none;
    }

    .orca-special-hero .container {
        position: relative;
        z-index: 1;
    }

    .orca-special-kicker {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #ff5559;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .2em;
        text-transform: uppercase;
        margin-bottom: 22px;
    }

    .orca-special-kicker:before {
        content: "";
        width: 34px;
        height: 2px;
        background: #e31f24;
    }

    .orca-special-hero h1 {
        font-family: "Montserrat", sans-serif;
        max-width: 900px;
        color: #fff;
        font-size: clamp(42px, 6vw, 76px);
        line-height: 1.02;
        letter-spacing: -.035em;
        font-weight: 700;
        margin: 0 0 22px;
    }

    .orca-special-hero-copy {
        max-width: 720px;
        color: rgba(255,255,255,.72);
        font-size: 17px;
        line-height: 1.8;
        margin: 0;
    }

    .orca-special-hero-bottom {
        display: flex;
        flex-wrap: wrap;
        gap: 12px 30px;
        margin-top: 34px;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,.18);
        color: rgba(255,255,255,.72);
        font-size: 12px;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .orca-special-hero-bottom strong {
        color: #fff;
        font-weight: 700;
    }

    /* Sections */
    .orca-special-section {
        padding: 35px 0;
    }

    .orca-special-section + .orca-special-section {
        border-top: 1px solid #deded9;
    }

    .orca-special-section-head {
        align-items: start;
        margin-bottom: 12px;
    }

    .orca-special-section-number {
        color: #e31f24;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .12em;
        padding-top: 10px;
    }

    .orca-special-section-title {
        color: #171717;
        font-size: clamp(30px, 3vw, 42px);
        line-height: 1.1;
        font-weight: 700;
        letter-spacing: -.025em;
        margin: 0 0 10px;
    }

    .orca-special-section-description {
        color: #707070;
        font-size: 15px;
        line-height: 1.7;
        margin: 0;
    }

    .orca-special-count {
        color: #777;
        border-bottom: 1px solid #e31f24;
        padding: 9px 0 7px;
        font-size: 12px;
        letter-spacing: .08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    /* Special Report Cards */
    .orca-special-item {
        display: flex;
    }

    .orca-special-card {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        background: #fff;
        border: 1px solid #e6e6e1;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .orca-special-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 32px rgba(0,0,0,.09);
    }

    .orca-special-image {
        position: relative;
        display: block;
        width: 100%;
        height: 240px;
        overflow: hidden;
        background: #e8e8e4;
    }

    .orca-special-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .orca-special-card:hover .orca-special-image img {
        transform: scale(1.045);
    }

    .orca-special-card-body {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1;
        padding: 25px;
        min-width: 0;
    }

    .orca-special-meta {
        color: #e31f24;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .orca-special-card-title {
        color: #171717;
        font-size: 21px;
        line-height: 1.4;
        font-weight: 700;
        margin: 0 0 13px;
    }

    .orca-special-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color .2s ease;
    }

    .orca-special-card-title a:hover {
        color: #e31f24;
    }

    .orca-special-card-description {
        color: #707070;
        font-size: 13px;
        line-height: 1.7;
        margin: 0 0 22px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .orca-special-card-footer {
        width: 100%;
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #ededeb;
    }

    .orca-special-author {
        color: #777;
        font-size: 15px;
        line-height: 1.6;
    }

    .orca-special-author i {
        color: #e31f24;
        margin-right: 5px;
    }

    .orca-special-empty {
        padding: 28px 0;
        color: #777;
        border-top: 1px solid #e3e3df;
        border-bottom: 1px solid #e3e3df;
        font-size: 14px;
    }

    .orca-special-load-more {
        margin-top: 34px;
    }

    .orca-special-load-more .button {
        border-radius: 0 !important;
    }

    /* GCNS Conference Reports */
    .orca-gcns-reports {
        margin-top: 55px;
        padding-top: 35px;
        border-top: 1px solid #deded9;
    }

    .orca-gcns-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 24px;
    }

    .orca-gcns-eyebrow {
        display: block;
        color: #e31f24;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .15em;
        margin-bottom: 12px;
    }

    .orca-gcns-heading h3 {
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 700;
        color: #171717;
        margin: 0 0 10px;
    }

    .orca-gcns-heading p {
        max-width: 650px;
        color: #707070;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .orca-gcns-edition-count {
        color: #777;
        font-size: 11px;
        letter-spacing: .1em;
        white-space: nowrap;
        padding-bottom: 5px;
    }

    .orca-gcns-grid {
        align-items: stretch;
    }

    .orca-gcns-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #fff;
        border: 1px solid #e6e6e1;
        color: inherit;
        text-decoration: none !important;
        overflow: hidden;
        transition: transform .25s ease,
                    box-shadow .25s ease,
                    border-color .25s ease;
    }

    .orca-gcns-card:hover {
        transform: translateY(-5px);
        border-color: rgba(227,31,36,.35);
        box-shadow: 0 14px 32px rgba(0,0,0,.09);
    }

    .orca-gcns-cover {
        position: relative;
        width: 100%;
        height: 250px;
        overflow: hidden;
        background: #e8e8e4;
    }

    .orca-gcns-cover img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .orca-gcns-card:hover .orca-gcns-cover img {
        transform: scale(1.045);
    }

    .orca-gcns-card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 22px;
    }

    .orca-gcns-year {
        color: #e31f24;
        font-family: "Montserrat", sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .12em;
        margin-bottom: 12px;
    }

    .orca-gcns-info {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1;
    }

    .orca-gcns-info strong {
        color: #171717;
        font-family: inherit;
        font-size: 21px;
        line-height: 1.4;
        font-weight: 700;
        transition: color .2s ease;
    }

    .orca-gcns-card:hover .orca-gcns-info strong {
        color: #e31f24;
    }

    .orca-gcns-info small {
        color: #777;
        font-size: 12px;
    }

    .orca-gcns-download {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 22px;
        padding-top: 15px;
        border-top: 1px solid #ededeb;
        color: #171717;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
    }

    .orca-gcns-download i {
        color: #e31f24;
        font-size: 14px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .orca-special-count {
            grid-column: 2;
            justify-self: start;
            margin-top: -12px;
        }

        .orca-special-card-body {
            padding: 20px;
        }

        .orca-special-card-title {
            font-size: 19px;
        }
    }

    @media (max-width: 767px) {
        .orca-special-hero {
            padding: 68px 0 55px;
        }

        .orca-special-hero-copy {
            font-size: 15px;
        }

        .orca-special-section {
            padding: 24px 0;
        }

        .orca-special-section-head {
            margin-bottom: 8px;
        }

        .orca-special-section-number {
            padding: 0;
        }

        .orca-special-count {
            grid-column: 1;
            margin-top: 0;
        }

        .orca-special-grid {
            row-gap: 8px;
        }

        .orca-special-image {
            height: 220px;
        }

        .orca-special-card-body {
            padding: 21px;
        }

        .orca-special-card-title {
            font-size: 19px;
        }

        .orca-gcns-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .orca-gcns-cover {
            height: 220px;
        }

        .orca-gcns-card-body {
            padding: 19px;
        }

        .orca-gcns-info strong {
            font-size: 15px;
        }
    }
</style>
<main class="orca-special-page">
    <section class="orca-special-hero">
        <div class="container">
            <div class="orca-special-kicker"></div>
            <h1>Special Reports<br>&amp; Issues</h1>
            <p class="orca-special-hero-copy">
                Explore ORCA's in-depth research, policy analysis and thematic publications on China and Asia.
            </p>
        </div>
    </section>
    {{-- Special Reports --}}
    <section class="orca-special-section">
        <div class="container">
            <div class="orca-special-section-head">
                <div>
                    <h2 class="orca-special-section-title">Special Reports</h2>
                </div>
            </div>
            @if ($specialReports->isNotEmpty())
                <div id="load-more-1" class="row g-4 orca-special-grid" data-display="6" data-columns="3">
                    @foreach ($specialReports as $article)
                        @php
                            $author = $article->authors->first();
                            $authorMeta = $author ? $author->meta : null;
                        @endphp
                        <div class="col-12 col-md-6 col-xl-4 load-more-item-1 orca-special-item">
                            <article class="orca-special-card">
                                <a href="{{ url('specialreport/' . $article->slug) }}"
                                   class="orca-special-image"
                                   aria-label="Read {{ $article->title }}">
                                    <x-webp-image
                                        src="{{ asset('images/article/' . $article->title_image) }}"
                                        alt="{{ $article->title }}"
                                        class="image" />
                                </a>
                                <div class="orca-special-card-body">
                                    <h3 class="orca-special-card-title">
                                        <a href="{{ url('specialreport/' . $article->slug) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>
                                    <div class="orca-special-card-footer">
                                        <span class="orca-special-author">
                                            @if ($article->authors && $article->authors->count())
                                                <i class="fa-regular fa-user"></i>

                                                @foreach ($article->authors as $author)
                                                    @php
                                                        $authorMeta = $author->meta;
                                                    @endphp

                                                    @if ($authorMeta && $authorMeta->slug)
                                                        <a href="{{ url('author/' . $authorMeta->slug) }}"
                                                        style="color:inherit;position:relative;z-index:2;">
                                                            {{ $author->name }}
                                                        </a>
                                                    @else
                                                        {{ $author->name }}
                                                    @endif

                                                    @if (!$loop->last), @endif
                                                @endforeach
                                            @else
                                                ORCA Research Team
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @if ($specialReports->count() > 6)
                    <div class="orca-special-load-more text-center">
                        <button id="load-more-button-1" class="button shadow black primary-hover button-collision">
                            <span class="button-text white white-hover">Load more reports</span>
                            <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
                        </button>
                    </div>
                @endif
            @else
                <p class="orca-special-empty">No special reports are available at the moment.</p>
            @endif
            {{-- GCNS Conference Reports --}}            
            <div class="row g-4 orca-gcns-grid pt-4">
                {{-- GCNS 2026 --}}
                <div class="col-12 col-md-6 col-xl-4">
                    <a href="{{ url('pdf/ORCA GCNS 2026 Conference Report.pdf') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="orca-gcns-card">

                        <div class="orca-gcns-cover">
                            <img src="{{ asset('gcns/ORCA GCNS 2026 Conference Report.png') }}"
                                alt="GCNS 2026 Conference"
                                loading="lazy">
                        </div>

                        <div class="orca-gcns-card-body">
                            <span class="orca-gcns-year">2026</span>

                            <div class="orca-gcns-info">
                                <strong>Zìlì Gēngshēng in an Era of ‘Great Changes Unseen’</strong>
                                <small>Fourth GCNS Conference Report</small>
                            </div>

                            <span class="orca-gcns-download">
                                VIEW CONFERENCE REPORT
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>
                        </div>
                    </a>
                </div>

                {{-- GCNS 2025 --}}
                <div class="col-12 col-md-6 col-xl-4">
                    <a href="{{ url("allfiles/ORCA's GCNS_2025 Conference Report.pdf") }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="orca-gcns-card">

                        <div class="orca-gcns-cover">
                            <img src="{{ asset('gcns/ORCA GCNS 2025 Conference Report.png') }}"
                                alt="GCNS 2025 Conference"
                                loading="lazy">
                        </div>

                        <div class="orca-gcns-card-body">
                            <span class="orca-gcns-year">2025</span>

                            <div class="orca-gcns-info">
                                <strong>China's Dream for a New Mandate of Power</strong>
                                <small>Third GCNS Conference Report</small>
                            </div>

                            <span class="orca-gcns-download">
                                VIEW CONFERENCE REPORT
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>
                        </div>
                    </a>
                </div>

                {{-- GCNS 2024 --}}
                <div class="col-12 col-md-6 col-xl-4">
                    <a href="{{ url("allfiles/ORCA's_GCNS_2024_Report.pdf") }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="orca-gcns-card">

                        <div class="orca-gcns-cover">
                            <img src="{{ asset('gcns/ORCA GCNS 2024 Report.jpg') }}"
                                alt="GCNS 2024 Conference"
                                loading="lazy">
                        </div>

                        <div class="orca-gcns-card-body">
                            <span class="orca-gcns-year">2024</span>

                            <div class="orca-gcns-info">
                                <strong>The Art of Power in Zhongnanhai</strong>
                                <small>Second GCNS Conference Report</small>
                            </div>

                            <span class="orca-gcns-download">
                                VIEW CONFERENCE REPORT
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>
                        </div>
                    </a>
                </div>

                {{-- GCNS 2023 --}}
                <div class="col-12 col-md-6 col-xl-4">
                    <a href="{{ url('allfiles/GCNS_2023_Report.pdf') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="orca-gcns-card">

                        <div class="orca-gcns-cover">
                            <img src="{{ asset('gcns/GCNS 2023 Report.jpg') }}"
                                alt="GCNS 2023 Conference"
                                loading="lazy">
                        </div>

                        <div class="orca-gcns-card-body">
                            <span class="orca-gcns-year">2023</span>

                            <div class="orca-gcns-info">
                                <strong>China's Superpower Ambitions in the New Era</strong>
                                <small>Inaugural GCNS Conference Report</small>
                            </div>

                            <span class="orca-gcns-download">
                                VIEW CONFERENCE REPORT
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </span>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>
    {{-- Special Issues --}}
    <section class="orca-special-section">
        <div class="container">
            <div class="orca-special-section-head">
                <div>
                    <h2 class="orca-special-section-title">Special Issues</h2>
                </div>
            </div>
            @if ($specialIssues->isNotEmpty())
                <div id="load-more-2" class="row g-4 orca-special-grid" data-display="6" data-columns="3">
                    @foreach ($specialIssues as $article)
                        @php
                            $author = $article->authors->first();
                            $authorMeta = $author ? $author->meta : null;
                        @endphp
                        <div class="col-12 col-md-6 col-xl-4 load-more-item-2 orca-special-item">
                            <article class="orca-special-card">
                                <a href="{{ $article->frontend_url }}"
                                   class="orca-special-image"
                                   aria-label="Read {{ $article->title }}">
                                    <x-webp-image
                                        src="{{ asset('images/article/' . $article->title_image) }}"
                                        alt="{{ $article->title }}"
                                        class="image" />
                                </a>
                                <div class="orca-special-card-body">
                                    <h3 class="orca-special-card-title">
                                        <a href="{{ $article->frontend_url }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>
                                    @if ($article->subtitle)
                                        <p class="orca-special-card-description">{{ $article->subtitle }}</p>
                                    @endif
                                    <div class="orca-special-card-footer">
                                        <span class="orca-special-author">
                                            @if ($article->authors && $article->authors->count())
                                                <i class="fa-regular fa-user"></i>

                                                @foreach ($article->authors as $author)
                                                    @php
                                                        $authorMeta = $author->meta;
                                                    @endphp

                                                    @if ($authorMeta && $authorMeta->slug)
                                                        <a href="{{ url('author/' . $authorMeta->slug) }}"
                                                        style="color:inherit;position:relative;z-index:2;">
                                                            {{ $author->name }}
                                                        </a>
                                                    @else
                                                        {{ $author->name }}
                                                    @endif

                                                    @if (!$loop->last), @endif
                                                @endforeach
                                            @else
                                                ORCA Research Team
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                @if ($specialIssues->count() > 6)
                    <div class="orca-special-load-more text-center">
                        <button id="load-more-button-2" class="button shadow black primary-hover button-collision">
                            <span class="button-text white white-hover">Load more issues</span>
                            <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
                        </button>
                    </div>
                @endif
            @else
                <p class="orca-special-empty">No special issues are available at the moment.</p>
            @endif
        </div>
    </section>
</main>
@endsection
