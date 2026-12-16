@extends('web')
@section('title', 'Special Reports | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, Special Reports, Special Issues, China research, Asia policy')
@section('meta_description', 'Explore ORCA Special Reports and Special Issues: in-depth research, policy analysis and thematic publications on China and Asia.')
@section('content')
<style>
    .orca-special-page { background: #f7f7f4; color: #171717; }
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
        box-shadow: 0 0 0 38px rgba(255,255,255,.025), 0 0 0 78px rgba(255,255,255,.02);
        pointer-events: none;
    }
    .orca-special-hero .container { position: relative; z-index: 1; }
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
    .orca-special-kicker:before { content: ""; width: 34px; height: 2px; background: #e31f24; }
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
    .orca-special-hero-bottom strong { color: #fff; font-weight: 700; }
    .orca-special-section { padding: 35px 0 }
    .orca-special-section + .orca-special-section { border-top: 1px solid #deded9; }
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
    .orca-special-grid { row-gap: 26px; }
    .orca-special-item { display: flex; }
    .orca-special-card {
        position: relative;
        display: grid;
        grid-template-columns: minmax(150px, 40%) minmax(0, 1fr);
        width: 100%;
        min-height: 220px;
        background: #fff;
        border: 1px solid #e6e6e1;
        box-shadow: 0 8px 24px rgba(0,0,0,.035);
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        overflow: hidden;
    }
    .orca-special-card:hover {
        transform: translateY(-4px);
        border-color: #d2d2cc;
        box-shadow: 0 14px 32px rgba(0,0,0,.09);
    }
    .orca-special-image {
        position: relative;
        min-height: 100%;
        overflow: hidden;
        background: #e8e8e4;
    }
    .orca-special-image img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }
    .orca-special-card:hover .orca-special-image img { transform: scale(1.045); }
    .orca-special-card-body {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 25px 25px 22px;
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
        font-size: 20px;
        line-height: 1.35;
        font-weight: 700;
        margin: 0 0 11px;
        transition: color .2s ease;
    }
    .orca-special-card:hover .orca-special-card-title { color: #c91d22; }
    .orca-special-card-description {
        color: #707070;
        font-size: 13px;
        line-height: 1.7;
        margin: 0 0 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .orca-special-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        width: 100%;
        margin-top: auto;
        padding-top: 13px;
        border-top: 1px solid #ededeb;
    }
    .orca-special-author {
        color: #777;
        font-size: 11px;
        line-height: 1.5;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .orca-special-author i { color: #e31f24; margin-right: 5px; }
    .orca-special-read {
        color: #171717;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .1em;
        white-space: nowrap;
    }
    .orca-special-read i { color: #e31f24; margin-left: 7px; transition: transform .2s ease; }
    .orca-special-card:hover .orca-special-read i { transform: translateX(4px); }
    .orca-special-empty {
        padding: 28px 0;
        color: #777;
        border-top: 1px solid #e3e3df;
        border-bottom: 1px solid #e3e3df;
        font-size: 14px;
    }
    .orca-special-load-more { margin-top: 34px; }
    .orca-special-load-more .button { border-radius: 0 !important; }
    @media (max-width: 991px) {
        .orca-special-count { grid-column: 2; justify-self: start; margin-top: -12px; }
        .orca-special-card { grid-template-columns: 36% minmax(0,1fr); }
        .orca-special-card-body { padding: 20px; }
        .orca-special-card-title { font-size: 18px; }
    }
    @media (max-width: 767px) {
        .orca-special-hero { padding: 68px 0 55px; }
        .orca-special-hero-copy { font-size: 15px; }
        .orca-special-section { padding: 24px 0; }
        .orca-special-section-head { margin-bottom: 8px; }
        .orca-special-section-number { padding: 0; }
        .orca-special-count { grid-column: 1; margin-top: 0; }
        .orca-special-grid { row-gap: 18px; }
        .orca-special-card { grid-template-columns: 1fr; }
        .orca-special-image { min-height: 210px; }
        .orca-special-card-body { padding: 21px; }
        .orca-special-card-title { font-size: 19px; }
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
    .orca-gcns-list {
        border-top: 1px solid #deded9;
    }
    .orca-gcns-report {
        display: grid;
        grid-template-columns: 75px minmax(0, 1fr) auto;
        align-items: center;
        gap: 20px;
        padding: 23px 15px;
        border-bottom: 1px solid #deded9;
        color: inherit;
        text-decoration: none !important;
        transition: background .25s ease, padding .25s ease;
    }
    .orca-gcns-report:hover {
        background: #fff;
        padding-left: 22px;
        padding-right: 22px;
    }
    .orca-gcns-year {
        font-family: "Montserrat", sans-serif;
        font-size: 27px;
        font-weight: 700;
        color: #e31f24;
    }
    .orca-gcns-info {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .orca-gcns-info strong {
        color: #171717;
        font-size: 16px;
        font-weight: 700;
    }
    .orca-gcns-info small {
        color: #777;
        font-size: 12px;
    }
    .orca-gcns-download {
        color: #171717;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        white-space: nowrap;
    }
    .orca-gcns-download i {
        color: #e31f24;
        margin-left: 8px;
    }
    .orca-gcns-report:hover .orca-gcns-download {
        color: #e31f24;
    }
    @media (max-width: 767px) {
        .orca-gcns-heading {
            align-items: flex-start;
            flex-direction: column;
        }
        .orca-gcns-report {
            grid-template-columns: 55px minmax(0, 1fr);
            gap: 12px;
            padding: 19px 8px;
        }
        .orca-gcns-year {
            font-size: 23px;
        }
        .orca-gcns-info strong {
            font-size: 14px;
        }
        .orca-gcns-download {
            grid-column: 2;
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
                <div id="load-more-1" class="row g-4 orca-special-grid" data-display="6" data-columns="2">
                    @foreach ($specialReports as $article)
                        @php
                            $author = $article->authors->first();
                            $authorMeta = $author ? $author->meta : null;
                        @endphp
                        <div class="col-12 col-xl-6 load-more-item-1 orca-special-item">
                            <article class="orca-special-card">
                                <div class="orca-special-image">
                                    <x-webp-image
                                        src="{{ asset('images/article/' . $article->title_image) }}"
                                        alt="{{ $article->title }}"
                                        class="image" />
                                </div>
                                <div class="orca-special-card-body">
                                    <h3 class="orca-special-card-title">{{ $article->title }}</h3>
                                    @if ($article->subtitle)
                                        <p class="orca-special-card-description">{{ $article->subtitle }}</p>
                                    @endif
                                    <div class="orca-special-card-footer">
                                        <span class="orca-special-author">
                                            @if ($article->authors && $article->authors->count())
                                                <i class="fa-regular fa-user"></i>

                                                @foreach ($article->authors as $author)
                                                    @php
                                                        $authorMeta = \App\Models\User::find($author->id);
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
                                        <span class="orca-special-read">READ REPORT <i class="fa-solid fa-arrow-right"></i></span>
                                    </div>
                                </div>
                                <a href="{{ url('specialreport/' . $article->slug) }}" class="full-link" aria-label="Read {{ $article->title }}"></a>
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
            <div class="orca-gcns-reports">
                <div class="orca-gcns-heading">
                    <div>
                        <span class="orca-gcns-eyebrow">GLOBAL CONFERENCE ON NEW SINOLOGY</span>
                        <h3>GCNS Conference Reports</h3>
                        <p>Explore the proceedings, insights and recommendations from ORCA's annual Global Conference on New Sinology.</p>
                    </div>
                    <span class="orca-gcns-edition-count">2023 — 2026</span>
                </div>
                <div class="orca-gcns-list">
                    <a href="{{ url('allfiles/GCNS_2023_Report.pdf') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="orca-gcns-report">
                        <span class="orca-gcns-year">2023</span>
                        <span class="orca-gcns-info">
                            <strong>China's Superpower Ambitions in the New Era</strong>
                            <small>Inaugural GCNS Conference Report</small>
                        </span>
                        <span class="orca-gcns-download">
                            DOWNLOAD PDF <i class="fa-solid fa-arrow-down"></i>
                        </span>
                    </a>
                    <a href="{{ url("allfiles/ORCA's_GCNS_2024_Report.pdf") }}"
                    target="_blank" rel="noopener noreferrer"
                    class="orca-gcns-report">
                        <span class="orca-gcns-year">2024</span>
                        <span class="orca-gcns-info">
                            <strong>The Art of Power in Zhongnanhai</strong>
                            <small>Second GCNS Conference Report</small>
                        </span>
                        <span class="orca-gcns-download">
                            DOWNLOAD PDF <i class="fa-solid fa-arrow-down"></i>
                        </span>
                    </a>
                    <a href="{{ url("allfiles/ORCA's GCNS_2025 Conference Report.pdf") }}"
                    target="_blank" rel="noopener noreferrer"
                    class="orca-gcns-report">
                        <span class="orca-gcns-year">2025</span>
                        <span class="orca-gcns-info">
                            <strong>China's Dream for a New Mandate of Power</strong>
                            <small>Third GCNS Conference Report</small>
                        </span>
                        <span class="orca-gcns-download">
                            DOWNLOAD PDF <i class="fa-solid fa-arrow-down"></i>
                        </span>
                    </a>
                    <a href="{{ url('pdf/ORCA GCNS 2026 Conference Report.pdf') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="orca-gcns-report">
                        <span class="orca-gcns-year">2026</span>
                        <span class="orca-gcns-info">
                            <strong>Interconnected Equilibrium</strong>
                            <small>Fourth GCNS Conference Report</small>
                        </span>
                        <span class="orca-gcns-download">
                            DOWNLOAD PDF <i class="fa-solid fa-arrow-down"></i>
                        </span>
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
                <div id="load-more-2" class="row g-4 orca-special-grid" data-display="6" data-columns="2">
                    @foreach ($specialIssues as $article)
                        @php
                            $author = $article->authors->first();
                            $authorMeta = $author ? $author->meta : null;
                        @endphp
                        <div class="col-12 col-xl-6 load-more-item-2 orca-special-item">
                            <article class="orca-special-card">
                                <div class="orca-special-image">
                                    <x-webp-image
                                        src="{{ asset('images/article/' . $article->title_image) }}"
                                        alt="{{ $article->title }}"
                                        class="image" />
                                </div>
                                <div class="orca-special-card-body">
                                    <h3 class="orca-special-card-title">{{ $article->title }}</h3>
                                    @if ($article->subtitle)
                                        <p class="orca-special-card-description">{{ $article->subtitle }}</p>
                                    @endif
                                    <div class="orca-special-card-footer">
                                        <span class="orca-special-author">
                                            @if ($article->authors && $article->authors->count())
                                                <i class="fa-regular fa-user"></i>

                                                @foreach ($article->authors as $author)
                                                    @php
                                                        $authorMeta = \App\Models\User::find($author->id);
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
                                        <span class="orca-special-read">EXPLORE ISSUE <i class="fa-solid fa-arrow-right"></i></span>
                                    </div>
                                </div>
                                <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}" class="full-link" aria-label="Explore {{ $article->title }}"></a>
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
