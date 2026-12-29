@extends('web')

@section('title', 'Conversations in Chinese Media (CiCM) | ORCA')
@section('meta_keywords', 'Conversations in Chinese Media, CiCM, China media, Chinese media monitoring, ORCA')
@section('meta_description', 'Conversations in Chinese Media (CiCM) is ORCA’s daily media monitor, tracking and contextualising important conversations across Chinese media.')

@section('content')
@php
    $cicmArticles = collect($articles ?? []);
    $featured = $cicmArticles->first();
    $archiveArticles = $cicmArticles->values();
    $pdfArchive = $archiveArticles->groupBy(function ($article) {
        return \Carbon\Carbon::parse($article->created_at)->format('F Y');
    });
    $editorialTeam = $users ?? collect();
    $years = $archiveArticles->map(function ($article) {
        return \Carbon\Carbon::parse($article->created_at)->format('Y');
    })->unique()->sortDesc()->values();
@endphp

<style>
    .shock-header .nav-link { color: black !important; }
    .cicm-page {
        --cicm-red: #e31f24;
        --cicm-ink: #171717;
        --cicm-muted: #777;
        color: var(--cicm-ink);
        background: #fff;
        font-family: var(--primary-font, Lato, sans-serif);
        font-size: 15px;
    }
    .cicm-page * { box-sizing: border-box; }
    .cicm-page h1,
    .cicm-page h2,
    .cicm-page h3,
    .cicm-page h4,
    .cicm-page h5,
    .cicm-page h6 {
        font-family: var(--secondary-font, "Proxima Nova", sans-serif);
    }
    .cicm-page a { text-decoration: none; }
    .cicm-page .cicm-container { width: min(1180px, calc(100% - 48px)); margin: 0 auto; }
    .cicm-kicker {
        display: inline-flex; align-items: center; gap: 10px;
        color: var(--cicm-red); font-size: 11px; font-weight: 800;
        letter-spacing: .16em; text-transform: uppercase;
    }
    .cicm-kicker:before { content: ""; width: 28px; height: 2px; background: currentColor; }
    .cicm-hero { padding: 76px 0 64px; background: #f5f5f3; border-bottom: 1px solid #e6e6e6; }
    .cicm-hero-grid { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(230px, .65fr); gap: 70px; align-items: end; }
    .cicm-hero h1 {
        max-width: 850px; margin: 20px 0 18px; color: #111;
        font-family: "Montserrat", sans-serif;
        font-size: clamp(54px, 8vw, 65px); line-height: .88;
        letter-spacing: .025em; text-transform: uppercase;
    }
    .cicm-hero h1 span { color: var(--cicm-red); }
    .cicm-hero-copy { max-width: 700px; margin: 0; color: #555; font-size: 17px; line-height: 1.8; }
    .cicm-hero-aside { padding: 22px 0 4px 24px; border-left: 2px solid var(--cicm-red); }
    .cicm-hero-aside strong { display: block; margin-bottom: 8px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; }
    .cicm-hero-aside p { margin: 0; color: #666; font-size: 13px; line-height: 1.8; }
    .cicm-hero-links { display: flex; flex-wrap: wrap; gap: 22px; margin-top: 28px; }
    .cicm-text-link { display: inline-flex; align-items: center; gap: 9px; color: #111; font-size: 12px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .cicm-text-link:hover { color: var(--cicm-red); }
    .cicm-text-link i { color: var(--cicm-red); }
    .cicm-section { padding: 35px 0; }
    .cicm-section-heading { display: flex; justify-content: space-between; align-items: end; gap: 24px; margin-bottom: 30px; }
    .cicm-section-heading h2 { margin: 10px 0 0; font-family: var(--secondary-font, "Proxima Nova", sans-serif); font-size: clamp(36px, 5vw, 35px); line-height: 1; letter-spacing: .04em; text-transform: uppercase; }
    .cicm-section-heading p { max-width: 440px; margin: 0; color: var(--cicm-muted); line-height: 1.7; }
    .cicm-featured { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(300px, .85fr); min-height: 430px; background: #171717; color: #fff; }
    .cicm-featured-image { min-height: 430px; overflow: hidden; background: #292929; }
    .cicm-featured-image img { width: 100%; height: 100%; min-height: 430px; object-fit: cover; display: block; transition: transform .6s ease; }
    .cicm-featured:hover .cicm-featured-image img { transform: scale(1.025); }
    .cicm-featured-content { display: flex; flex-direction: column; justify-content: center; padding: clamp(28px, 5vw, 58px); }
    .cicm-featured-content .cicm-kicker { color: #ff666a; }
    .cicm-featured-content h3 { margin: 20px 0 14px; font-family: var(--secondary-font, "Proxima Nova", sans-serif); font-size: clamp(20px, 4vw, 25px); line-height: 1.03; letter-spacing: .025em; }
    .cicm-featured-content h3 a { color: #fff; }
    .cicm-featured-content h3 a:hover { color: #ff777b; }
    .cicm-featured-content > p { color: #c6c6c6; line-height: 1.8; }
    .cicm-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-top: 20px; color: #aaa; font-size: 12px; }
    .cicm-meta a { color: inherit; }
    .cicm-meta a:hover { color: #fff; }
    .cicm-meta img { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; vertical-align: middle; margin-right: 6px; }
    .cicm-featured-cta { display: inline-flex; align-items: center; gap: 12px; margin-top: 25px; color: #fff; font-size: 11px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .cicm-featured-cta i { color: #ff666a; }
    .cicm-archive-section { background: #f5f5f3; }
    .cicm-archive-tools { display: grid; grid-template-columns: minmax(220px, 1fr) 180px; gap: 12px; margin-bottom: 25px; }
    .cicm-archive-tools input, .cicm-archive-tools select {
        width: 100%; min-height: 48px; padding: 0 15px; border: 1px solid #d8d8d8;
        border-radius: 0; background: #fff; color: #222; font: inherit; outline: none;
    }
    .cicm-archive-tools input:focus, .cicm-archive-tools select:focus { border-color: var(--cicm-red); }
    .cicm-archive-list { border-top: 1px solid #d7d7d7; }
    .cicm-article-row { display: grid; grid-template-columns: 100px minmax(0, 1fr) 120px; gap: 24px; align-items: center; padding: 23px 0; border-bottom: 1px solid #d7d7d7; }
    .cicm-article-date { color: var(--cicm-red); font-size: 11px; font-weight: 800; letter-spacing: .08em; line-height: 1.6; text-transform: uppercase; }
    .cicm-article-row h3 { margin: 0 0 7px; font-size: 19px; font-weight: 700; line-height: 1.35; }
    .cicm-article-row h3 a { color: #171717; }
    .cicm-article-row h3 a:hover { color: var(--cicm-red); }
    .cicm-article-row p { margin: 0; color: #777; font-size: 13px; line-height: 1.65; }
    .cicm-article-arrow { justify-self: end; color: #999; font-size: 18px; }
    .cicm-article-row:hover .cicm-article-arrow { color: var(--cicm-red); transform: translateX(4px); }
    .cicm-empty { padding: 35px 0; color: #777; text-align: center; }
    .cicm-load-more { display: inline-flex; align-items: center; justify-content: center; min-width: 180px; min-height: 48px; margin-top: 28px; padding: 0 24px; border: 1px solid #222; background: transparent; color: #222; font-size: 11px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; cursor: pointer; }
    .cicm-load-more:hover { border-color: var(--cicm-red); background: var(--cicm-red); color: #fff; }
    .cicm-pdf-section { background: #171717; color: #fff; }
    .cicm-pdf-section .cicm-section-heading h2 { color: #fff; }
    .cicm-pdf-section .cicm-section-heading p { color: #aaa; }
    .cicm-pdf-list { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    .cicm-pdf-month { min-width: 0; align-self: start; border: 1px solid #414141; background: #202020; transition: border-color .2s ease, background .2s ease; }
    .cicm-pdf-month:hover,
    .cicm-pdf-month[open] { border-color: #e31f24; background: #242424; }
    .cicm-pdf-month summary { display: flex; justify-content: space-between; align-items: center; gap: 14px; min-height: 62px; padding: 15px 17px; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; list-style: none; }
    .cicm-pdf-month summary::-webkit-details-marker { display: none; }
    .cicm-pdf-month summary:after { content: "+"; display: inline-flex; align-items: center; justify-content: center; flex: 0 0 25px; width: 25px; height: 25px; border: 1px solid #555; color: #ff666a; font-size: 18px; font-weight: 400; }
    .cicm-pdf-month[open] summary:after { content: "−"; border-color: #e31f24; }
    .cicm-pdf-days { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px; padding: 0 10px 10px; }
    .cicm-pdf-days a { display: flex; justify-content: space-between; align-items: center; gap: 6px; padding: 10px 8px; background: #2b2b2b; color: #ddd; font-size: 11px; }
    .cicm-pdf-days a:hover { background: #383838; color: #fff; }
    .cicm-pdf-days i { color: #ff666a; }
    .cicm-team-section { padding: 70px 0; border-top: 1px solid #eee; }
    .cicm-team-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 22px; }
    .cicm-team-member { min-width: 0; text-align: center; }
    .cicm-team-member img { display: block; width: 104px; height: 104px; margin: 0 auto 15px; border-radius: 50%; object-fit: cover; background: #eee; }
    .cicm-team-member h3 { margin: 0; font-size: 14px; line-height: 1.4; }
    .cicm-team-member h3 a { color: #171717; }
    .cicm-team-member h3 a:hover { color: var(--cicm-red); }
    .cicm-team-member span { display: block; margin-top: 5px; color: #888; font-size: 11px; }
    .cicm-newsletter { padding: 34px 0; background: var(--cicm-red); color: #fff; }
    .cicm-newsletter-inner { display: flex; justify-content: space-between; align-items: center; gap: 25px; }
    .cicm-newsletter h2 { margin: 0 0 5px; font-family: var(--secondary-font, "Proxima Nova", sans-serif); font-size: 34px; letter-spacing: .04em; }
    .cicm-newsletter p { margin: 0; color: rgba(255,255,255,.85); font-size: 13px; }
    .cicm-newsletter form { display: flex; width: min(440px, 100%); }
    .cicm-newsletter input { flex: 1; min-width: 0; height: 46px; padding: 0 13px; border: 0; border-radius: 0; font: inherit; }
    .cicm-newsletter button { height: 46px; padding: 0 18px; border: 1px solid #fff; background: #171717; color: #fff; font-size: 11px; font-weight: 800; letter-spacing: .08em; cursor: pointer; }
    .cicm-newsletter button:hover { background: #333; }
    @media (max-width: 991px) {
        .cicm-hero-grid { grid-template-columns: 1fr; gap: 30px; }
        .cicm-hero-aside { max-width: 500px; }
        .cicm-team-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); row-gap: 30px; }
        .cicm-pdf-list { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cicm-pdf-days { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 767px) {
        .cicm-page .cicm-container { width: min(100% - 32px, 600px); }
        .cicm-hero { padding: 54px 0 45px; }
        .cicm-hero h1 { font-size: clamp(49px, 15vw, 76px); }
        .cicm-hero-copy { font-size: 15px; }
        .cicm-section { padding: 52px 0; }
        .cicm-section-heading { display: block; }
        .cicm-section-heading p { margin-top: 14px; }
        .cicm-featured { grid-template-columns: 1fr; }
        .cicm-featured-image, .cicm-featured-image img { min-height: 260px; max-height: 300px; }
        .cicm-featured-content { padding: 28px 23px 32px; }
        .cicm-archive-tools { grid-template-columns: 1fr; }
        .cicm-article-row { grid-template-columns: 72px minmax(0, 1fr); gap: 13px; padding: 19px 0; }
        .cicm-article-row h3 { font-size: 16px; }
        .cicm-article-row p { font-size: 12px; }
        .cicm-article-arrow { display: none; }
        .cicm-team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 27px 15px; }
        .cicm-team-member img { width: 88px; height: 88px; }
        .cicm-pdf-list { grid-template-columns: 1fr; gap: 9px; }
        .cicm-pdf-days { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cicm-newsletter-inner { display: block; }
        .cicm-newsletter form { margin-top: 18px; }
    }
</style>

<div class="cicm-page">
    <header class="cicm-hero">
        <div class="cicm-container cicm-hero-grid">
            <div>
                <h1>Conversations<br>in Chinese <span>Media</span></h1>
                <p class="cicm-hero-copy">
                    {{ $category->title ?: 'A daily window into the conversations shaping China’s media landscape. CiCM tracks, translates and contextualises important stories and debates across Chinese-language media.' }}
                </p>
                <div class="cicm-hero-links">
                    <a class="cicm-text-link" href="#cicm-latest">Read the latest <i class="fa-solid fa-arrow-right"></i></a>
                    <a class="cicm-text-link" href="#cicm-archive">Explore the archive <i class="fa-solid fa-arrow-down"></i></a>
                </div>
            </div>
        </div>
    </header>

    @if ($editorialTeam->isNotEmpty())
        <section class="cicm-team-section" id="cicm-team">
            <div class="cicm-container">
                <div class="cicm-section-heading">
                    <div>
                        <span class="cicm-kicker"></span>
                        <h2>Editorial team</h2>
                    </div>
                </div>
                <div class="cicm-team-grid">
                    @foreach ($editorialTeam as $member)
                        @php $memberMeta = $member->meta; @endphp
                        <div class="cicm-team-member">
                            @if ($memberMeta && $memberMeta->slug)
                                <a href="{{ url('author/' . $memberMeta->slug) }}" aria-label="View {{ $member->name }}'s profile">
                                    @if ($memberMeta->avatar)
                                        <img src="{{ orcaImage('images/author/' . $memberMeta->avatar, 'thumbnail') }}" alt="{{ $member->name }}" />
                                    @else
                                        <img src="{{ asset('images/default-avatar.png') }}" alt="{{ $member->name }}">
                                    @endif
                                </a>
                                <h3><a href="{{ url('author/' . $memberMeta->slug) }}">{{ $member->name }}</a></h3>
                            @else
                                @if ($memberMeta && $memberMeta->avatar)
                                    <img src="{{ orcaImage('images/author/' . $memberMeta->avatar, 'thumbnail') }}" alt="{{ $member->name }}" />
                                @endif
                                <h3>{{ $member->name }}</h3>
                            @endif
                            <span>CiCM Editorial Team</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($featured)
        @php
            $featuredAuthor = $featured->authors->first();
            $featuredAuthorMeta = $featuredAuthor ? $featuredAuthor->meta : null;
        @endphp
        <section class="cicm-section" id="cicm-latest">
            <div class="cicm-container">
                <div class="cicm-section-heading">
                    <div>
                        <span class="cicm-kicker"></span>
                        <h2>In focus</h2>
                    </div>
                </div>
                <article class="cicm-featured">
                    <a class="cicm-featured-image" href="{{ $featured->frontend_url }}" aria-label="{{ $featured->title }}">
                        <img src="{{ orcaImage('images/article/' . $featured->title_image, 'card') }}" alt="{{ $featured->title }}" loading="lazy" />
                    </a>
                    <div class="cicm-featured-content">
                        <span class="cicm-kicker">{{ \Carbon\Carbon::parse($featured->created_at)->format('F j, Y') }}</span>
                        <h3><a href="{{ $featured->frontend_url }}">{{ $featured->title }}</a></h3>
                        @if ($featured->subtitle)
                            <p>{{ $featured->subtitle }}</p>
                        @endif
                        <div class="cicm-meta">
                            @if ($featuredAuthor && $featuredAuthorMeta && $featuredAuthorMeta->slug)
                                <a href="{{ url('author/' . $featuredAuthorMeta->slug) }}">
                                    @if ($featuredAuthorMeta->avatar)
                                        <img src="{{ orcaImage('images/author/' . $featuredAuthorMeta->avatar, 'thumbnail') }}" alt="{{ $featuredAuthor->name }}" />
                                    @endif
                                    {{ $featuredAuthor->name }}
                                </a>
                            @elseif ($featuredAuthor)
                                <span>{{ $featuredAuthor->name }}</span>
                            @endif
                        </div>
                        <a class="cicm-featured-cta" href="{{ $featured->frontend_url }}">Read the edition <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
        </section>
    @endif

    <section class="cicm-section cicm-archive-section" id="cicm-archive">
        <div class="cicm-container">
            <div class="cicm-section-heading">
                <div>
                    <span class="cicm-kicker"></span>
                    <h2>From the archive</h2>
                </div>
            </div>

            <div class="cicm-archive-tools">
                <input type="search" id="cicm-search" placeholder="Search editions by title…" aria-label="Search CiCM editions">
                <select id="cicm-year" aria-label="Filter editions by year">
                    <option value="">All years</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>

            <div class="cicm-archive-list" id="cicm-article-list">
                @forelse ($archiveArticles as $article)
                    <article class="cicm-article-row" data-title="{{ strtolower($article->title . ' ' . ($article->subtitle ?? '')) }}" data-year="{{ \Carbon\Carbon::parse($article->created_at)->format('Y') }}">
                        <div class="cicm-article-date">{{ \Carbon\Carbon::parse($article->created_at)->format('d M Y') }}</div>
                        <div>
                            <h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3>
                            @if ($article->subtitle)
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->subtitle), 155) }}</p>
                            @endif
                        </div>
                        <a class="cicm-article-arrow" href="{{ $article->frontend_url }}" aria-label="Read {{ $article->title }}"><i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                @empty
                    <p class="cicm-empty">There are no previous editions to display yet.</p>
                @endforelse
            </div>

            @if ($archiveArticles->isNotEmpty())
                <div class="text-center">
                    <button type="button" class="cicm-load-more" id="cicm-load-more">Load more editions</button>
                </div>
                <p class="cicm-empty" id="cicm-no-results" style="display:none;">No editions match your search.</p>
            @endif
        </div>
    </section>

    <section class="cicm-section cicm-pdf-section" id="cicm-pdf-archive">
        <div class="cicm-container">
            <div class="cicm-section-heading">
                <div>
                    <span class="cicm-kicker"></span>
                    <h2>CiCM PDF archive</h2>
                </div>
            </div>

            <div class="cicm-pdf-list">
                @forelse ($pdfArchive as $month => $monthArticles)
                    <details class="cicm-pdf-month">
                        <summary>{{ $month }}</summary>
                        <div class="cicm-pdf-days">
                            @foreach ($monthArticles as $pdfArticle)
                                <a href="{{ route('cicm.pdf', $pdfArticle->id) }}">
                                    <span>{{ \Carbon\Carbon::parse($pdfArticle->created_at)->format('d M Y') }}</span>
                                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    </details>
                @empty
                    <p class="cicm-empty">No CiCM PDF editions are available yet.</p>
                @endforelse
            </div>
        </div>
    </section>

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
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const search = document.getElementById('cicm-search');
        const year = document.getElementById('cicm-year');
        const list = document.getElementById('cicm-article-list');
        const loadMore = document.getElementById('cicm-load-more');
        const noResults = document.getElementById('cicm-no-results');

        if (!list) return;

        const rows = Array.from(list.querySelectorAll('.cicm-article-row'));
        const pageSize = 9;
        let visibleCount = pageSize;

        function filterRows() {
            const term = (search ? search.value : '').trim().toLowerCase();
            const selectedYear = year ? year.value : '';
            const matches = rows.filter(row => {
                const matchesText = !term || row.dataset.title.includes(term);
                const matchesYear = !selectedYear || row.dataset.year === selectedYear;
                return matchesText && matchesYear;
            });

            rows.forEach(row => row.style.display = 'none');
            matches.slice(0, visibleCount).forEach(row => row.style.display = 'grid');

            if (loadMore) {
                loadMore.style.display = matches.length > visibleCount ? 'inline-flex' : 'none';
            }
            if (noResults) {
                noResults.style.display = matches.length === 0 ? 'block' : 'none';
            }
        }

        if (search) search.addEventListener('input', function () { visibleCount = pageSize; filterRows(); });
        if (year) year.addEventListener('change', function () { visibleCount = pageSize; filterRows(); });
        if (loadMore) loadMore.addEventListener('click', function () { visibleCount += pageSize; filterRows(); });

        filterRows();
    });
</script>
@endsection
