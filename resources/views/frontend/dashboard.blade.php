@extends('web')
@section('title', 'Dashboards | ORCA')
@section('meta_description', 'Explore ORCA interactive dashboards on India–China trade, China census, provincial data and Chinese public diplomacy.')
@section('content')
<style>
    /* =========================================
       ORCA DASHBOARDS
    ========================================= */
    .orca-dashboard {
        --dashboard-red: #e31f24;
        --dashboard-dark: #171717;
        --dashboard-muted: #686868;
        --dashboard-paper: #f6f5ef;
        background: var(--dashboard-paper);
        padding-bottom: 100px;
    }
    /* Hero */
    .dashboard-hero {
        position: relative;
        overflow: hidden;
        padding: 100px 0 90px;
        background: #171717;
        color: #fff;
    }
    .dashboard-hero::before {
        content: "";
        position: absolute;
        width: 520px;
        height: 520px;
        right: -150px;
        top: -260px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        box-shadow:
            0 0 0 55px rgba(255,255,255,.025),
            0 0 0 110px rgba(255,255,255,.02);
        pointer-events: none;
    }
    .dashboard-hero::after {
        content: "";
        position: absolute;
        width: 5px;
        height: 100%;
        left: 0;
        top: 0;
        background: var(--dashboard-red);
    }
    .dashboard-hero .container {
        position: relative;
        z-index: 1;
    }
    .dashboard-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: #f06b6e;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .2em;
        text-transform: uppercase;
    }
    .dashboard-eyebrow::before {
        content: "";
        width: 28px;
        height: 2px;
        background: var(--dashboard-red);
    }
    .dashboard-hero h1 {
        max-width: 850px;
        margin: 24px 0 22px;
        color: #fff;
        font-size: clamp(42px, 6vw, 76px);
        font-weight: 700;
        line-height: 1.04;
        letter-spacing: -.045em;
    }
    .dashboard-hero h1 span {
        color: #f06b6e;
    }
    .dashboard-hero p {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.68);
        font-size: 17px;
        line-height: 1.85;
    }
    .dashboard-hero-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        margin-top: 55px;
        padding-top: 22px;
        border-top: 1px solid rgba(255,255,255,.15);
    }
    .dashboard-hero-note {
        color: rgba(255,255,255,.55);
        font-size: 12px;
        letter-spacing: .12em;
        text-transform: uppercase;
    }
    .dashboard-count {
        color: #fff;
        font-size: 13px;
        font-weight: 600;
    }
    .dashboard-count strong {
        margin-right: 7px;
        color: #f06b6e;
        font-size: 22px;
    }
    /* Main content */
    .dashboard-content {
        padding-top: 75px;
    }
    .dashboard-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 30px;
    }
    .dashboard-section-heading .eyebrow {
        display: block;
        margin-bottom: 10px;
        color: var(--dashboard-red);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .17em;
        text-transform: uppercase;
    }
    .dashboard-section-heading h2 {
        margin: 0;
        color: var(--dashboard-dark);
        font-size: clamp(27px, 3vw, 38px);
        font-weight: 700;
        letter-spacing: -.035em;
    }
    .dashboard-section-heading p {
        max-width: 390px;
        margin: 0;
        color: var(--dashboard-muted);
        font-size: 14px;
        line-height: 1.7;
    }
    /* Dashboard cards */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }
    .dashboard-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 285px;
        padding: 32px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9e7df;
        text-decoration: none !important;
        transition: transform .25s ease, box-shadow .25s ease,
                    border-color .25s ease;
    }
    .dashboard-card::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: -65px;
        bottom: -75px;
        border: 1px solid rgba(227,31,36,.12);
        border-radius: 50%;
        transition: transform .35s ease;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        border-color: rgba(227,31,36,.35);
        box-shadow: 0 18px 45px rgba(0,0,0,.07);
    }
    .dashboard-card:hover::after {
        transform: scale(1.5);
    }
    .dashboard-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 35px;
    }
    .dashboard-card-number {
        color: #999;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
    }
    .dashboard-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        color: var(--dashboard-red);
        background: #fff1f1;
        border-radius: 50%;
    }
    .dashboard-card-icon svg {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.7;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .dashboard-card h3 {
        position: relative;
        z-index: 1;
        margin: 0 0 13px;
        color: var(--dashboard-dark);
        font-size: 27px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -.025em;
        transition: color .2s ease;
    }
    .dashboard-card:hover h3 {
        color: var(--dashboard-red);
    }
    .dashboard-card p {
        position: relative;
        z-index: 1;
        max-width: 470px;
        margin: 0;
        color: var(--dashboard-muted);
        font-size: 14px;
        line-height: 1.8;
    }
    .dashboard-card-bottom {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: auto;
        padding-top: 30px;
    }
    .dashboard-card-category {
        color: #999;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .13em;
        text-transform: uppercase;
    }
    .dashboard-card-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--dashboard-red);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
    }
    .dashboard-card-link span {
        font-size: 19px;
        line-height: 1;
        transition: transform .2s ease;
    }
    .dashboard-card:hover .dashboard-card-link span {
        transform: translateX(5px);
    }
    /* Bottom note */
    .dashboard-footer-note {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 55px;
        padding: 25px 28px;
        background: #eeede6;
        border-left: 3px solid var(--dashboard-red);
    }
    .dashboard-footer-note p {
        margin: 0;
        color: #555;
        font-size: 13px;
        line-height: 1.7;
    }
    .dashboard-footer-note strong {
        color: var(--dashboard-dark);
    }
    /* Responsive */
    @media (max-width: 767px) {
        .orca-dashboard {
            padding-bottom: 65px;
        }
        .dashboard-hero {
            padding: 75px 0 60px;
        }
        .dashboard-hero p {
            font-size: 15px;
        }
        .dashboard-hero-bottom {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-top: 35px;
        }
        .dashboard-content {
            padding-top: 50px;
        }
        .dashboard-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }
        .dashboard-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .dashboard-card {
            min-height: 260px;
            padding: 25px;
        }
        .dashboard-card h3 {
            font-size: 24px;
        }
        .dashboard-footer-note {
            align-items: flex-start;
            padding: 20px;
        }
    }
</style>
<main class="orca-dashboard">
    <!-- Hero -->
    <section class="dashboard-hero">
        <div class="container">
            <div class="dashboard-eyebrow"></div>
            <h1>
                Understanding China<br>
                through <span>data.</span>
            </h1>
            <p>
                Explore interactive research and data-driven insights on
                China's economy, society, provinces and engagement with
                the world through ORCA's collection of dashboards.
            </p>
            <div class="dashboard-hero-bottom">
                <div class="dashboard-hero-note">
                    Interactive research · Data · Insights
                </div>
                <div class="dashboard-count">
                    <strong>04</strong> Research dashboards
                </div>
            </div>
        </div>
    </section>
    <!-- Dashboard listing -->
    <section class="dashboard-content">
        <div class="container">
            <div class="dashboard-section-heading">
                <div>
                    <span class="eyebrow">Explore the collection</span>
                    <h2>Research dashboards</h2>
                </div>
                <p>
                    Navigate through ORCA's interactive projects and
                    explore the data behind important developments
                    concerning China and India.
                </p>
            </div>
            <div class="dashboard-grid">
                <!-- India-China Trade -->
                <a class="dashboard-card"
                   href="{{ url('pages/india-china-trade-dashboard') }}">
                    <div class="dashboard-card-top">
                        <span class="dashboard-card-number">01 / 04</span>
                        <span class="dashboard-card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 7h18M5 7l2 13h10l2-13M9 7V4h6v3"/>
                                <path d="M9 12h6M12 9v6"/>
                            </svg>
                        </span>
                    </div>
                    <h3>India–China Trade</h3>
                    <p>
                        Explore trade patterns and economic exchanges
                        between India and China through interactive
                        data and visual analysis.
                    </p>
                    <div class="dashboard-card-bottom">
                        <span class="dashboard-card-category">Trade and Economy</span>
                        <span class="dashboard-card-link">
                            Explore dashboard <span>→</span>
                        </span>
                    </div>
                </a>
                <!-- China Census -->
                <a class="dashboard-card"
                   href="{{ url('pages/china-census-dashboard') }}">
                    <div class="dashboard-card-top">
                        <span class="dashboard-card-number">02 / 04</span>
                        <span class="dashboard-card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 20V5l8-3 8 3v15"/>
                                <path d="M8 9h2M14 9h2M8 13h2M14 13h2M10 20v-3h4v3"/>
                            </svg>
                        </span>
                    </div>
                    <h3>China Census</h3>
                    <p>
                        Examine China's demographic landscape and
                        population trends through census data and
                        interactive visualisations.
                    </p>
                    <div class="dashboard-card-bottom">
                        <span class="dashboard-card-category">Population and Society</span>
                        <span class="dashboard-card-link">
                            Explore dashboard <span>→</span>
                        </span>
                    </div>
                </a>
                <!-- China's Provinces -->
                <a class="dashboard-card"
                   href="{{ url('pages/china-provinces-dashboard') }}">
                    <div class="dashboard-card-top">
                        <span class="dashboard-card-number">03 / 04</span>
                        <span class="dashboard-card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M3 5l6-2 6 2 6-2v16l-6 2-6-2-6 2z"/>
                                <path d="M9 3v16M15 5v16"/>
                            </svg>
                        </span>
                    </div>
                    <h3>China's Provinces</h3>
                    <p>
                        Discover regional differences across China
                        through provincial profiles, data and
                        comparative research.
                    </p>
                    <div class="dashboard-card-bottom">
                        <span class="dashboard-card-category">Regional Research</span>
                        <span class="dashboard-card-link">
                            Explore dashboard <span>→</span>
                        </span>
                    </div>
                </a>
                <!-- China Public Diplomacy -->
                <a class="dashboard-card"
                   href="{{ url('pages/china-public-diplomacy-dashboard') }}">
                    <div class="dashboard-card-top">
                        <span class="dashboard-card-number">04 / 04</span>
                        <span class="dashboard-card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>
                            </svg>
                        </span>
                    </div>
                    <h3>China Public Diplomacy</h3>
                    <p>
                        Explore China's public diplomacy initiatives
                        and international engagement through
                        research-led data and analysis.
                    </p>
                    <div class="dashboard-card-bottom">
                        <span class="dashboard-card-category">Foreign Policy</span>
                        <span class="dashboard-card-link">
                            Explore dashboard <span>→</span>
                        </span>
                    </div>
                </a>
            </div>
            <div class="dashboard-footer-note">
                <p>
                    <strong>About this collection</strong><br>
                    ORCA's dashboards bring together data and research
                    to support a deeper understanding of China and
                    its relationship with India and the wider region.
                </p>
            </div>
        </div>
    </section>
</main>
@endsection
