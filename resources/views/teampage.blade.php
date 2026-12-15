@extends('web')
@section('title', 'Team ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA team, ORCA researchers, China research experts, ORCASIA team, India China analysts')
@section('meta_description', 'Meet the team behind ORCA (Organisation for Research on China and Asia), a research
    initiative focused on China, Asia, and India-China relations.')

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
        /* INTRO */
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
        .team-hero-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 45px;
            padding-top: 22px;
            border-top: 1px solid var(--team-border);
        }
        .team-hero-note {
            color: var(--team-muted);
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .team-total {
            color: var(--team-dark);
            font-size: 13px;
            font-weight: 600;
        }
        .team-total span {
            color: var(--team-red);
            font-size: 20px;
            margin-right: 5px;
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
        .team-section-heading p {
            max-width: 380px;
            color: var(--team-muted);
            font-size: 13px;
            line-height: 1.8;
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
        .team-card-image {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4 / 4.5;
            background: #eeece8;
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
        }
        .team-card:hover .team-card-overlay {
            opacity: 1;
        }
        .team-card-content {
            padding: 22px 20px 19px;
        }
        .team-card-content h3 {
            font-size: 19px;
            font-weight: 700;
            color: var(--team-dark);
            line-height: 1.35;
            margin: 0 0 7px;
        }
        .team-card-content p {
            font-size: 12px;
            color: var(--team-muted);
            line-height: 1.6;
            margin: 0;
            min-height: 20px;
        }
        .team-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #efeeeb;
        }
        .team-social {
            display: flex;
            align-items: center;
            gap: 13px;
        }
        .team-social a {
            color: #89898e;
            font-size: 15px;
            transition: color .2s ease;
        }
        .team-social a:hover {
            color: var(--team-red);
        }
        .team-view-profile {
            color: var(--team-red);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        /* LEADERSHIP CARDS */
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
        /* ASSOCIATES */
        .associates-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        /* INTERNS & ADVISORS */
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
        /* MODAL */
        .team-modal-dialog {
            max-width: 920px;
            width: calc(100% - 30px);
            margin: 30px auto;
        }
        .team-modal-content {
            border: 0;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 20px 70px rgba(0,0,0,.2);
        }
        .team-modal-body {
            display: grid;
            grid-template-columns: 1fr 340px;
            min-height: 460px;
            background: #fff;
        }
        .team-modal-info {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .team-modal-label {
            color: var(--team-red);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .team-modal-info h2 {
            font-size: 35px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--team-dark);
            margin-bottom: 12px;
        }
        .team-modal-designation {
            color: var(--team-red);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 28px;
        }
        .team-modal-description {
            color: #66666c;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }
        .team-modal-social {
            display: flex;
            gap: 17px;
            margin-top: 28px;
        }
        .team-modal-social a {
            color: #777;
            font-size: 19px;
            transition: color .2s;
        }
        .team-modal-social a:hover {
            color: var(--team-red);
        }
        .team-modal-image {
            background: #eeece8;
            min-height: 100%;
        }
        .team-modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }
        .team-modal-close {
            position: absolute;
            z-index: 5;
            right: 15px;
            top: 12px;
            border: 0;
            background: rgba(255,255,255,.9);
            width: 35px;
            height: 35px;
            border-radius: 50%;
            font-size: 22px;
            color: var(--team-dark);
        }
        .team-publications {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            margin-top: 28px;
            padding: 12px 19px;
            border: 1px solid var(--team-red);
            color: var(--team-red);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            transition: all .25s ease;
        }
        .team-publications:hover {
            background: var(--team-red);
            color: #fff;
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
            .team-modal-body {
                grid-template-columns: 1fr 280px;
            }
            .team-modal-info {
                padding: 35px;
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
            .team-section-heading p {
                margin-top: 15px;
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
                margin-top: 12px;
            }
            .team-modal-body {
                grid-template-columns: 1fr;
            }
            .team-modal-image {
                grid-row: 1;
                height: 300px;
            }
            .team-modal-info {
                padding: 30px 25px;
            }
            .team-modal-info h2 {
                font-size: 28px;
            }
            .team-modal-dialog {
                margin: 15px auto;
            }
            .team-hero-bottom {
                align-items: flex-start;
                flex-direction: column;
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
                    Meet the <span>Team.</span>
                </h1>
                <p class="team-hero-description">
                    Our team brings together researchers, analysts and emerging scholars
                    committed to advancing research and understanding of China, Asia
                    and India's place in the region.
                </p>
                <div class="team-hero-bottom">
                    <span class="team-hero-note">
                        Research · Analysis · Collaboration
                    </span>
                    <div class="team-total">
                        <span>{{ $teams->count() }}</span> Team Members
                    </div>
                </div>
            </div>
        </section>

        <!-- =====================================================
            SECTION 1 - LEADERSHIP & SENIOR RESEARCHERS
        ====================================================== -->
        <section class="team-section">
            <div class="team-container">
                <div class="team-section-heading">
                    <div>
                        <span class="team-section-label">01 / Leadership</span>
                        <h2>Leadership & Senior Research</h2>
                    </div>
                </div>
                <div class="team-heading-line"></div>
                @if($leadership->count())
                    <div class="team-grid leadership-grid">
                        @foreach($leadership as $team)
                            <div class="team-card"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-{{ $teamSlugs[$team->id] }}"
                                role="button"
                                tabindex="0"
                                aria-label="View {{ $team->name }} profile">
                                <div class="team-card-image">
                                    <x-webp-image
                                        src="{{ $teamImages[$team->id] }}"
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
                                                <a href="{{ $team->twitter }}" target="_blank"
                                                    rel="noopener nofollow"
                                                    onclick="event.stopPropagation()"
                                                    aria-label="Twitter">
                                                    <i class="fab fa-twitter"></i>
                                                </a>
                                            @endif
                                            @if($team->linkedin)
                                                <a href="{{ $team->linkedin }}" target="_blank"
                                                    rel="noopener nofollow"
                                                    onclick="event.stopPropagation()"
                                                    aria-label="LinkedIn">
                                                    <i class="fab fa-linkedin-in"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <span class="team-view-profile">View Profile +</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="team-empty">Leadership profiles will be updated soon.</div>
                @endif
            </div>
        </section>

        <!-- =====================================================
            SECTION 2 - RESEARCH ASSOCIATES
        ====================================================== -->
        <section class="team-section alt">
            <div class="team-container">
                <div class="team-section-heading">
                    <div>
                        <span class="team-section-label">02 / Research Associates</span>
                        <h2>Research Associates</h2>
                    </div>
                </div>
                <div class="team-heading-line"></div>
                @if($associates->count())
                    <div class="team-grid associates-grid">
                        @foreach($associates as $team)
                            <div class="team-card"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-{{ $teamSlugs[$team->id] }}"
                                role="button"
                                tabindex="0"
                                aria-label="View {{ $team->name }} profile">
                                <div class="team-card-image">
                                    <x-webp-image
                                        src="{{ $teamImages[$team->id] }}"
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
                                                <a href="{{ $team->twitter }}" target="_blank"
                                                    rel="noopener nofollow"
                                                    onclick="event.stopPropagation()"
                                                    aria-label="Twitter">
                                                    <i class="fab fa-twitter"></i>
                                                </a>
                                            @endif
                                            @if($team->linkedin)
                                                <a href="{{ $team->linkedin }}" target="_blank"
                                                    rel="noopener nofollow"
                                                    onclick="event.stopPropagation()"
                                                    aria-label="LinkedIn">
                                                    <i class="fab fa-linkedin-in"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <span class="team-view-profile">View Profile +</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="team-empty">Research associate profiles will be updated soon.</div>
                @endif
            </div>
        </section>

        <!-- =====================================================
            SECTION 3 - INTERNS & ADVISORS
        ====================================================== -->
        <section class="team-section">
            <div class="team-container">
                <div class="team-section-heading">
                    <div>
                        <span class="team-section-label">03 / Community</span>
                        <h2>Interns & Advisors</h2>
                    </div>
                </div>
                <div class="team-heading-line"></div>
                @if($projectTeam->count())
                    <div class="team-grid junior-grid">
                        @foreach($projectTeam as $team)
                            <div class="team-card"
                                data-bs-toggle="modal"
                                data-bs-target="#modal-{{ $teamSlugs[$team->id] }}"
                                role="button"
                                tabindex="0"
                                aria-label="View {{ $team->name }} profile">
                                <div class="team-card-image">
                                    <x-webp-image
                                        src="{{ $teamImages[$team->id] }}"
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
                                                <a href="{{ $team->twitter }}" target="_blank"
                                                    rel="noopener nofollow"
                                                    onclick="event.stopPropagation()"
                                                    aria-label="Twitter">
                                                    <i class="fab fa-twitter"></i>
                                                </a>
                                            @endif
                                            @if($team->linkedin)
                                                <a href="{{ $team->linkedin }}" target="_blank"
                                                    rel="noopener nofollow"
                                                    onclick="event.stopPropagation()"
                                                    aria-label="LinkedIn">
                                                    <i class="fab fa-linkedin-in"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <span class="team-view-profile">View Profile +</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="team-empty">Intern and advisor profiles will be updated soon.</div>
                @endif
            </div>
        </section>
    </div>

    <!-- =====================================================
        PROFILE MODALS
    ====================================================== -->
    @foreach($teams as $team)
        <div id="modal-{{ $teamSlugs[$team->id] }}"
            class="modal fade"
            tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered team-modal-dialog">
                <div class="modal-content team-modal-content">
                    <button type="button"
                        class="team-modal-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                        &times;
                    </button>
                    <div class="team-modal-body">
                        <div class="team-modal-info">
                            <span class="team-modal-label">Team ORCA</span>
                            <h2>{{ $team->name }}</h2>
                            <div class="team-modal-designation">
                                {{ $team->designation }}
                            </div>
                            <div class="team-modal-description">
                                {{ $team->content }}
                            </div>
                            <div class="team-modal-social">
                                @if($team->twitter)
                                    <a href="{{ $team->twitter }}"
                                        target="_blank"
                                        rel="noopener nofollow"
                                        aria-label="Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif
                                @if($team->linkedin)
                                    <a href="{{ $team->linkedin }}"
                                        target="_blank"
                                        rel="noopener nofollow"
                                        aria-label="LinkedIn">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                @endif
                            </div>
                            @if($team->instagram)
                                <a href="{{ $team->instagram }}"
                                    target="_blank"
                                    rel="noopener nofollow"
                                    class="team-publications">
                                    View Publications
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                        <div class="team-modal-image">
                            <x-webp-image
                                src="{{ $teamImages[$team->id] }}"
                                alt="{{ $team->name }} - ORCA profile"
                                loading="lazy" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Keyboard accessibility for profile cards.
            document.querySelectorAll('.team-card[role="button"]').forEach(function (card) {
                card.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        const target = card.getAttribute('data-bs-target');
                        const modalElement = document.querySelector(target);
                        if (modalElement && window.bootstrap) {
                            bootstrap.Modal.getOrCreateInstance(modalElement).show();
                        }
                    }
                });
            });
        });
    </script>
@endsection