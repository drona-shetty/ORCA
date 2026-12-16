
@extends('web')

@section('title', 'Team ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA team, ORCA researchers, China research experts, ORCASIA team, India China analysts')
@section('meta_description', 'Meet the team behind ORCA (Organisation for Research on China and Asia), a research initiative focused on China, Asia, and India-China relations.')

@section('content')

<style>
    /* =====================================================
       TEAM ORCA - EDITORIAL DESIGN
    ===================================================== */

    :root {
        --team-red: #a52a35;
        --team-dark: #191a1e;
        --team-text: #303036;
        --team-muted: #77777d;
        --team-light: #f6f5f2;
        --team-border: #e9e7e3;
    }

    .shock-header .navbar .navbar-nav .nav-link {
        color: black !important;
    }

    .team-page {
        background: #fff;
        color: var(--team-text);
        overflow: hidden;
    }

    .team-container {
        max-width: 1320px;
        margin: auto;
        padding: 0 30px;
    }

    /* HERO */

    .team-hero {
        padding: 95px 0 65px;
        background: var(--team-light);
        position: relative;
    }

    .team-hero::after {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        right: 5%;
        bottom: -100px;
        border: 1px solid rgba(165,42,53,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .team-eyebrow {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--team-red);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .team-eyebrow::before {
        content: '';
        width: 32px;
        height: 2px;
        background: var(--team-red);
    }

    .team-hero h1 {
        font-size: clamp(42px, 6vw, 76px);
        line-height: 1.05;
        font-weight: 700;
        letter-spacing: -2.5px;
        color: var(--team-dark);
        margin-bottom: 22px;
    }

    .team-hero h1 span {
        color: var(--team-red);
    }

    .team-hero-description {
        max-width: 680px;
        color: #68686d;
        font-size: 16px;
        line-height: 1.9;
        margin: 0;
    }

    /* COMMON SECTION */

    .team-section {
        padding: 30px 0;
    }

    .team-section.alt {
        background: #faf9f7;
    }

    .team-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 42px;
    }

    .team-section-label {
        color: var(--team-red);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: block;
    }

    .team-section-heading h2 {
        font-size: clamp(30px, 4vw, 43px);
        font-weight: 700;
        letter-spacing: -1.5px;
        color: var(--team-dark);
        margin: 0;
    }

    .team-heading-line {
        height: 1px;
        background: var(--team-border);
        margin-bottom: 32px;
    }

    /* TEAM GRID */

    .team-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 28px;
    }

    /* PROFILE CARD */

    .team-card {
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--team-border);
        transition: transform .35s ease, box-shadow .35s ease;
        overflow: hidden;
        cursor: pointer;
    }

    .team-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 16px 38px rgba(0,0,0,.08);
    }

    /* Full-card author link */

    .team-profile-link {
        position: absolute;
        inset: 0;
        z-index: 1;
        border-radius: inherit;
    }

    .team-profile-link:focus-visible {
        outline: 3px solid var(--team-red);
        outline-offset: -4px;
    }

    .team-card-image {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4 / 4.5;
        background: #eeece8;
        pointer-events: none;
    }

    .team-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform .6s ease;
    }

    .team-card:hover .team-card-image img {
        transform: scale(1.045);
    }

    .team-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(20,20,24,.45),
            transparent 45%
        );
        opacity: 0;
        transition: opacity .3s ease;
        pointer-events: none;
    }

    .team-card:hover .team-card-overlay {
        opacity: 1;
    }

    .team-card-content {
        padding: 22px 20px 19px;
        flex: 1;
        display: flex;
        flex-direction: column;
        pointer-events: none;
    }

    .team-card-content h3 {
        font-size: 19px;
        font-weight: 700;
        color: var(--team-dark);
        line-height: 1.35;
        margin: 0 0 7px;
    }

    .team-card-content p {
        font-size: 18px;
        color: var(--team-muted);
        line-height: 1.6;
        margin: 0;
        min-height: 20px;
    }

    .team-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid #efeeeb;
    }

    /* SOCIAL LINKS */

    .team-social {
        display: flex;
        align-items: center;
        gap: 13px;
        position: relative;
        z-index: 3;
        pointer-events: auto;
    }

    .team-social a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        color: #89898e;
        font-size: 15px;
        text-decoration: none;
        transition: color .2s ease;
        pointer-events: auto;
    }

    .team-social a:hover {
        color: var(--team-red);
    }

    .team-social a:focus-visible {
        outline: 2px solid var(--team-red);
        outline-offset: 3px;
    }

    .team-view-profile {
        color: var(--team-red);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* LEADERSHIP */

    .leadership-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .leadership-grid .team-card-image {
        aspect-ratio: 4 / 3.8;
    }

    .leadership-grid .team-card-content {
        padding: 25px;
    }

    .leadership-grid .team-card-content h3 {
        font-size: 21px;
    }

    /* RESEARCH STAFF */

    .associates-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    /* CONSULTANTS */

    .junior-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .junior-grid .team-card-image {
        aspect-ratio: 4 / 4.2;
    }

    .junior-grid .team-card-content {
        padding: 17px;
    }

    .junior-grid .team-card-content h3 {
        font-size: 16px;
    }

    /* EMPTY STATE */

    .team-empty {
        padding: 30px;
        background: #fff;
        border: 1px dashed var(--team-border);
        color: var(--team-muted);
        text-align: center;
        font-size: 14px;
    }

    /* RESPONSIVE */

    @media(max-width: 991px) {
        .team-grid,
        .associates-grid,
        .junior-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .leadership-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 767px) {
        .team-container {
            padding: 0 20px;
        }

        .team-hero {
            padding: 65px 0 45px;
        }

        .team-hero h1 {
            letter-spacing: -1.5px;
        }

        .team-section {
            padding: 20px 0;
        }

        .team-section-heading {
            display: block;
        }

        .team-grid,
        .leadership-grid,
        .associates-grid,
        .junior-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .team-card-content {
            padding: 15px;
        }

        .team-card-content h3 {
            font-size: 16px;
        }

        .team-card-content p {
            font-size: 11px;
        }

        .team-card-footer {
            padding-top: 12px;
        }
    }

    @media(max-width: 380px) {
        .team-grid,
        .leadership-grid,
        .associates-grid,
        .junior-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="team-page">

    <!-- =====================================================
         HERO
    ====================================================== -->

    <section class="team-hero">
        <div class="team-container">

            <span class="team-eyebrow">The People Behind ORCA</span>

            <h1>
                Meet the <span>Team!</span>
            </h1>

            <p class="team-hero-description">
                Researchers and analysts whose diverse expertise and perspectives shape our research and publications.
            </p>

        </div>
    </section>


    <!-- =====================================================
         SECTION 1 - SENIOR LEADERSHIP
    ====================================================== -->

    <section class="team-section">
        <div class="team-container">

            <div class="team-section-heading">
                <div>
                    <span class="team-section-label"></span>
                    <h2>Senior Leadership</h2>
                </div>
            </div>

            <div class="team-heading-line"></div>

            @if($leadership->count())

                <div class="team-grid leadership-grid">

                    @foreach($leadership as $team)

                        @php
                            $authorSlug = $authorSlugs[strtolower(trim($team->name))] ?? null;
                        @endphp

                        <article class="team-card">

                            @if($authorSlug)
                                <a href="{{ url('author/' . $authorSlug) }}"
                                   class="team-profile-link"
                                   aria-label="View {{ $team->name }}'s author profile">
                                </a>
                            @endif

                            <div class="team-card-image">

                                <x-webp-image
                                    src="{{ asset('images/graph/' . $team->image) }}"
                                    alt="{{ $team->name }} - ORCA"
                                    loading="lazy" />

                                <div class="team-card-overlay"></div>

                            </div>

                            <div class="team-card-content">

                                <h3>{{ $team->name }}</h3>

                                <p>{{ $team->designation }}</p>

                                <div class="team-card-footer">

                                    <div class="team-social">

                                        @if($team->twitter)
                                            <a href="{{ $team->twitter }}"
                                               target="_blank"
                                               rel="noopener nofollow"
                                               aria-label="{{ $team->name }} on Twitter">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        @endif

                                        @if($team->linkedin)
                                            <a href="{{ $team->linkedin }}"
                                               target="_blank"
                                               rel="noopener nofollow"
                                               aria-label="{{ $team->name }} on LinkedIn">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        @endif

                                    </div>

                                    @if($authorSlug)
                                        <span class="team-view-profile">
                                            View Profile +
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="team-empty">
                    Leadership profiles will be updated soon.
                </div>

            @endif

        </div>
    </section>


    <!-- =====================================================
         SECTION 2 - RESEARCH STAFF
    ====================================================== -->

    <section class="team-section alt">
        <div class="team-container">

            <div class="team-section-heading">
                <div>
                    <span class="team-section-label"></span>
                    <h2>Research Staff</h2>
                </div>
            </div>

            <div class="team-heading-line"></div>

            @if($associates->count())

                <div class="team-grid associates-grid">

                    @foreach($associates as $team)

                        @php
                            $authorSlug = $authorSlugs[strtolower(trim($team->name))] ?? null;
                        @endphp

                        <article class="team-card">

                            @if($authorSlug)
                                <a href="{{ url('author/' . $authorSlug) }}"
                                   class="team-profile-link"
                                   aria-label="View {{ $team->name }}'s author profile">
                                </a>
                            @endif

                            <div class="team-card-image">

                                <x-webp-image
                                    src="{{ asset('images/graph/' . $team->image) }}"
                                    alt="{{ $team->name }} - ORCA"
                                    loading="lazy" />

                                <div class="team-card-overlay"></div>

                            </div>

                            <div class="team-card-content">

                                <h3>{{ $team->name }}</h3>

                                <p>{{ $team->designation }}</p>

                                <div class="team-card-footer">

                                    <div class="team-social">

                                        @if($team->twitter)
                                            <a href="{{ $team->twitter }}"
                                               target="_blank"
                                               rel="noopener nofollow"
                                               aria-label="{{ $team->name }} on Twitter">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        @endif

                                        @if($team->linkedin)
                                            <a href="{{ $team->linkedin }}"
                                               target="_blank"
                                               rel="noopener nofollow"
                                               aria-label="{{ $team->name }} on LinkedIn">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        @endif

                                    </div>

                                    @if($authorSlug)
                                        <span class="team-view-profile">
                                            View Profile +
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="team-empty">
                    Research staff profiles will be updated soon.
                </div>

            @endif

        </div>
    </section>


    <!-- =====================================================
         SECTION 3 - CONSULTANTS
    ====================================================== -->

    <section class="team-section">
        <div class="team-container">

            <div class="team-section-heading">
                <div>
                    <span class="team-section-label"></span>
                    <h2>Consultants</h2>
                </div>
            </div>

            <div class="team-heading-line"></div>

            @if($projectTeam->count())

                <div class="team-grid junior-grid">

                    @foreach($projectTeam as $team)

                        @php
                            $authorSlug = $authorSlugs[strtolower(trim($team->name))] ?? null;
                        @endphp

                        <article class="team-card">

                            @if($authorSlug)
                                <a href="{{ url('author/' . $authorSlug) }}"
                                   class="team-profile-link"
                                   aria-label="View {{ $team->name }}'s author profile">
                                </a>
                            @endif

                            <div class="team-card-image">

                                <x-webp-image
                                    src="{{ asset('images/graph/' . $team->image) }}"
                                    alt="{{ $team->name }} - ORCA"
                                    loading="lazy" />

                                <div class="team-card-overlay"></div>

                            </div>

                            <div class="team-card-content">

                                <h3>{{ $team->name }}</h3>

                                <p>{{ $team->designation }}</p>

                                <div class="team-card-footer">

                                    <div class="team-social">

                                        @if($team->twitter)
                                            <a href="{{ $team->twitter }}"
                                               target="_blank"
                                               rel="noopener nofollow"
                                               aria-label="{{ $team->name }} on Twitter">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        @endif

                                        @if($team->linkedin)
                                            <a href="{{ $team->linkedin }}"
                                               target="_blank"
                                               rel="noopener nofollow"
                                               aria-label="{{ $team->name }} on LinkedIn">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        @endif

                                    </div>

                                    @if($authorSlug)
                                        <span class="team-view-profile">
                                            View Profile +
                                        </span>
                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="team-empty">
                    Consultant profiles will be updated soon.
                </div>

            @endif

        </div>
    </section>

    <!-- SECTION 4 - Interns -->
    <section class="team-section">
        <div class="team-container">

            <div class="team-section-heading">
                <div>
                    <span class="team-section-label"></span>
                    <h2>Interns</h2>
                </div>
            </div>

            <div class="team-heading-line"></div>

            @if($interns->count())
                <div class="team-grid junior-grid">

                    @foreach($interns as $team)
                        <a href="{{ !empty($authorSlugs[strtolower(trim($team->name))])
                                ? url('author/' . $authorSlugs[strtolower(trim($team->name))])
                                : '#' }}"
                           class="team-card-link"
                           aria-label="View {{ $team->name }}'s author profile">

                            <article class="team-card">
                                <div class="team-card-content">

                                    <h3>{{ $team->name }}</h3>
                                    <p>{{ $team->designation }}</p>

                                    <div class="team-card-footer">

                                        <span class="team-view-profile">
                                            View Profile +
                                        </span>

                                    </div>
                                </div>

                            </article>
                        </a>
                    @endforeach

                </div>
            @else
                <div class="team-empty">
                    Project team profiles will be updated soon.
                </div>
            @endif

        </div>
    </section>

</div>

@endsection
