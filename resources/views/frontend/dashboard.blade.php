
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
        padding-bottom: 50px;
    }
    
    /* =========================================
    DASHBOARD HERO
    ========================================= */
    .dashboard-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 105px 0 90px;
        background: #171717;
        color: #fff;
    }
    .dashboard-hero::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 520px;
        height: 520px;
        right: -100px;
        top: -220px;
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 50%;
        box-shadow:
            0 0 0 60px rgba(255,255,255,.025),
            0 0 0 120px rgba(255,255,255,.018);
    }
    .dashboard-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 5px;
        height: 100%;
        top: 0;
        left: 0;
        background: #e31f24;
    }
    .dashboard-hero .container {
        position: relative;
        z-index: 1;
    }
    .dashboard-hero .dashboard-hero-layout {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 50px;
    }
    .dashboard-hero-content {
        max-width: 760px;
    }
    .dashboard-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        color: #f06b6e;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .22em;
        text-transform: uppercase;
    }
    .dashboard-hero-label::before {
        content: "";
        width: 32px;
        height: 2px;
        background: #e31f24;
    }
    .dashboard-hero h1 {
        margin: 0 0 24px;
        color: #fff;
        font-size: clamp(48px, 6vw, 78px);
        font-weight: 750;
        line-height: 1.02;
        letter-spacing: -.055em;
    }
    .dashboard-hero p {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.68);
        font-size: 17px;
        line-height: 1.9;
    }
    /* Decorative graphic */
    .dashboard-hero-graphic {
        position: relative;
        flex: 0 0 260px;
        width: 260px;
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .dashboard-hero-graphic::before,
    .dashboard-hero-graphic::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
    }
    .dashboard-hero-graphic::before {
        width: 190px;
        height: 190px;
    }
    .dashboard-hero-graphic::after {
        width: 135px;
        height: 135px;
    }
    .dashboard-hero-graphic-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: flex-end;
        gap: 10px;
        height: 95px;
        padding: 0 18px;
        border-bottom: 2px solid rgba(255,255,255,.35);
    }
    .dashboard-hero-graphic-inner span {
        display: block;
        width: 17px;
        background: #e31f24;
        opacity: .9;
    }
    .dashboard-hero-graphic-inner span:nth-child(1) {
        height: 35px;
    }
    .dashboard-hero-graphic-inner span:nth-child(2) {
        height: 55px;
    }
    .dashboard-hero-graphic-inner span:nth-child(3) {
        height: 75px;
    }
    .dashboard-hero-graphic-inner span:nth-child(4) {
        height: 48px;
    }
    .dashboard-hero-graphic-inner span:nth-child(5) {
        height: 90px;
    }
    @media (max-width: 767px) {
        .dashboard-hero {
            padding: 80px 0 65px;
        }
        .dashboard-hero .dashboard-hero-layout {
            display: block;
        }
        .dashboard-hero h1 {
            font-size: clamp(43px, 11vw, 60px);
            margin-bottom: 20px;
        }
        .dashboard-hero p {
            font-size: 15px;
            line-height: 1.8;
        }
        .dashboard-hero-graphic {
            display: none;
        }
    }

    /* Main content */
    .dashboard-content {
        padding-top: 40px;
    }
    /* Dashboard grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }
    /* Dashboard card */
    .dashboard-card {
        display: flex;
        align-items: stretch;
        gap: 20px;
        min-width: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9e7df;
        text-decoration: none !important;
        transition:
            transform .25s ease,
            box-shadow .25s ease,
            border-color .25s ease;
    }
    .dashboard-card:hover {
        transform: translateY(-4px);
        border-color: rgba(227,31,36,.35);
        box-shadow: 0 16px 38px rgba(0,0,0,.07);
    }
    /* Square image */
    .dashboard-card-image {
        flex: 0 0 190px;
        width: 190px;
        height: 190px;
        overflow: hidden;
        background: #eee;
    }
    .dashboard-card-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }
    .dashboard-card:hover .dashboard-card-image img {
        transform: scale(1.05);
    }
    /* Card information */
    .dashboard-card-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        min-width: 0;
        padding-top: 10px;
    }
    .dashboard-card h3 {
        margin: 0 0 12px;
        color: var(--dashboard-dark);
        font-size: 23px;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -.025em;
        transition: color .2s ease;
    }
    .dashboard-card:hover h3 {
        color: var(--dashboard-red);
    }
    .dashboard-card p {
        margin: 0 0 18px;
        color: var(--dashboard-muted);
        font-size: 13px;
        line-height: 1.7;
    }
    /* Authors */
    .dashboard-card-bottom {
        margin-top: auto;
        padding-bottom: 5px;
    }
    .dashboard-card-author {
        display: flex;
        flex-wrap: wrap;
        gap: 5px 12px;
        font-size: 14px;
        font-weight: 600;
    }
    .dashboard-card-author a {
        color: #777;
        text-decoration: none;
        transition: color .2s ease;
    }
    .dashboard-card-author a:hover {
        color: var(--dashboard-red);
    }
    /* Responsive */
    @media (max-width: 1100px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 767px) {
        .orca-dashboard {
            padding-bottom: 35px;
        }
        .dashboard-content {
            padding-top: 30px;
        }
        .dashboard-grid {
            gap: 15px;
        }
        .dashboard-card {
            gap: 15px;
            padding: 13px;
        }
        .dashboard-card-image {
            flex: 0 0 125px;
            width: 125px;
            height: 125px;
        }
        .dashboard-card h3 {
            font-size: 19px;
            margin-bottom: 8px;
        }
        .dashboard-card p {
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 12px;
        }
        .dashboard-card-bottom {
            padding-top: 9px;
        }
    }
    @media (max-width: 420px) {
        .dashboard-card {
            gap: 12px;
            padding: 10px;
        }
        .dashboard-card-image {
            flex: 0 0 105px;
            width: 105px;
            height: 105px;
        }
        .dashboard-card h3 {
            font-size: 17px;
        }
        .dashboard-card-author {
            font-size: 11px;
            gap: 4px 8px;
        }
    }
</style>
<main class="orca-dashboard">
    <!-- Hero -->    
    <section class="dashboard-hero">
        <div class="container">
            <div class="dashboard-hero-layout">
                <div class="dashboard-hero-content">
                    <h1>Dashboards</h1>
                    <p>
                        Explore China through interactive dashboards that translate data into insights on its evolving political, economic and strategic landscape.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Dashboard listing -->
    <section class="dashboard-content">
        <div class="container">
            <div class="dashboard-grid">
                <!-- India-China Trade -->
                <div class="dashboard-card">
                    <a class="dashboard-card-image"
                       href="{{ url('pages/india-china-trade-dashboard') }}">
                        <img src="https://orcasia.org/images/jpg/dashboard1.png"
                             alt="India-China Trade Dashboard"
                             loading="lazy">
                    </a>
                    <div class="dashboard-card-content">
                        <h3>
                            <a href="{{ url('pages/india-china-trade-dashboard') }}"
                               style="color:inherit;text-decoration:none;">
                                India-China Trade Dashboard
                            </a>
                        </h3>
                        <p>
                            Explore trade patterns and economic exchanges
                            between India and China through interactive
                            data and visual analysis.
                        </p>
                        <div class="dashboard-card-bottom">
                            <span class="dashboard-card-author">
                                <span class="author-label">By</span>
                                <a href="{{ url('author/rahul-karan-reddy') }}">
                                    Rahul Karan Reddy
                                </a>
                                <a href="{{ url('author/omkar-bhole') }}">
                                    Omkar Bhole
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- China Census -->
                <div class="dashboard-card">
                    <a class="dashboard-card-image"
                       href="{{ url('pages/china-census-dashboard') }}">
                        <img src="https://orcasia.org/images/jpg/dashboard2.png"
                             alt="China Census Dashboard"
                             loading="lazy">
                    </a>
                    <div class="dashboard-card-content">
                        <h3>
                            <a href="{{ url('pages/china-census-dashboard') }}"
                               style="color:inherit;text-decoration:none;">
                                China Census Dashboard
                            </a>
                        </h3>
                        <p>
                            Examine China's demographic landscape and
                            population trends through census data and
                            interactive visualisations.
                        </p>
                        <div class="dashboard-card-bottom">
                            <span class="dashboard-card-author">
                                <span class="author-label">By</span>
                                <a href="{{ url('author/rahul-karan-reddy') }}">
                                    Rahul Karan Reddy
                                </a>
                                <a href="{{ url('author/omkar-bhole') }}">
                                    Omkar Bhole
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- China's Provinces -->
                <div class="dashboard-card">
                    <a class="dashboard-card-image"
                       href="{{ url('pages/china-provinces-dashboard') }}">
                        <img src="https://orcasia.org/images/jpg/dashboard3.png"
                             alt="China's Provinces Dashboard"
                             loading="lazy">
                    </a>
                    <div class="dashboard-card-content">
                        <h3>
                            <a href="{{ url('pages/china-provinces-dashboard') }}"
                               style="color:inherit;text-decoration:none;">
                                China's Provinces Dashboard
                            </a>
                        </h3>
                        <p>
                            Discover regional differences across China
                            through provincial profiles, data and
                            comparative research.
                        </p>
                        <div class="dashboard-card-bottom">
                            <span class="dashboard-card-author">
                                <span class="author-label">By</span>
                                <a href="{{ url('author/rahul-karan-reddy') }}">
                                    Rahul Karan Reddy
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
                <!-- China Public Diplomacy -->
                <div class="dashboard-card">
                    <a class="dashboard-card-image"
                       href="{{ url('pages/china-public-diplomacy-dashboard') }}">
                        <img src="https://orcasia.org/images/jpg/dashboard4.png"
                             alt="China's Public Diplomacy Dashboard"
                             loading="lazy">
                    </a>
                    <div class="dashboard-card-content">
                        <h3>
                            <a href="{{ url('pages/china-public-diplomacy-dashboard') }}"
                               style="color:inherit;text-decoration:none;">
                                China's Public Diplomacy Dashboard
                            </a>
                        </h3>
                        <p>
                            Explore China's public diplomacy initiatives
                            and international engagement through
                            research-led data and analysis.
                        </p>
                        <div class="dashboard-card-bottom">
                            <span class="dashboard-card-author">
                                <span class="author-label">By</span>
                                <a href="{{ url('author/rahul-karan-reddy') }}">
                                    Rahul Karan Reddy
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
