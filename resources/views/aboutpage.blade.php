@extends('web')
@section('title', 'ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, China research, Asia research, India-China relations, geopolitics, policy research, China analysis, ORCASIA')
@section('meta_description', 'ORCA (Organisation for Research on China and Asia) is a leading research initiative focused on China’s domestic discourse, India-China relations, and geopolitical developments across Asia.')

@section('content')
    <style>
        /* =====================================================
        ORCA ABOUT PAGE - EDITORIAL DESIGN
        ===================================================== */
        :root {
            --orca-red: #a52a35;
            --orca-red-dark: #7e2029;
            --orca-dark: #191a1e;
            --orca-text: #242424;
            --orca-muted: #777;
            --orca-light: #f5f5f3;
            --orca-border: #e7e7e5;
        }
        /* General */
        .shock-header .navbar .navbar-nav .nav-link {
            color: black !important;
        }
        .about-editorial {
            width: 100%;
            overflow: visible;
            color: var(--orca-text);
        }
        .about-editorial img {
            max-width: 100%;
        }
        .about-editorial a {
            text-decoration: none;
        }
        .about-editorial .about-page-layout,
        .about-editorial .about-main {
            overflow: visible;
        }
        .about-editorial .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--orca-red);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 17px;
        }
        .about-editorial .section-eyebrow::before {
            content: "";
            width: 27px;
            height: 2px;
            background: var(--orca-red);
        }
        .about-editorial .section-title {
            font-size: clamp(30px, 3.2vw, 43px);
            font-weight: 750;
            line-height: 1.15;
            letter-spacing: -1.5px;
            color: var(--orca-dark);
            margin-bottom: 20px;
        }
        .about-editorial .section-description {
            font-size: 15px;
            line-height: 1.9;
            color: #666;
        }
        /* =====================================================
        HERO SECTION
        ===================================================== */
        .orca-about-hero {
            position: relative;
            background: #f4f3f0;
            max-height: 560px;
            overflow: hidden;
        }
        .orca-about-hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 490px;
            align-items: stretch;
        }
        .orca-about-hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 75px 7% 75px max(35px, calc((100vw - 1450px) / 2));
            position: relative;
            z-index: 2;
        }
        .orca-about-hero-label {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--orca-red);
            margin-bottom: 28px;
        }
        .orca-about-hero-label::before {
            content: "";
            width: 35px;
            height: 2px;
            background: var(--orca-red);
        }
        .orca-about-hero h1 {
            font-size: clamp(46px, 5.2vw, 72px);
            line-height: 1.03;
            font-weight: 800;
            letter-spacing: -3px;
            color: #202126;
            margin: 0 0 25px;
        }
        .orca-about-hero h1 span {
            display: block;
            color: var(--orca-red);
        }
        .orca-about-hero-description {
            max-width: 490px;
            font-size: 17px;
            line-height: 1.8;
            color: #666;
            margin-bottom: 30px;
        }
        .orca-about-hero-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            width: fit-content;
            padding: 14px 23px;
            background: var(--orca-red);
            color: #fff !important;
            font-size: 13px;
            font-weight: 700;
            transition: all .3s ease;
        }
        .orca-about-hero-button:hover {
            background: var(--orca-red-dark);
            transform: translateY(-3px);
        }
        .orca-about-hero-button i {
            font-size: 12px;
        }
        .orca-about-hero-image {
            position: relative;
            max-height: 560px;
            overflow: hidden;
        }
        .orca-about-hero-image img {
            width: 100%;
            height: 100%;
            min-height: 560px;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .orca-about-hero-image::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(244,243,240,.18),
                transparent 35%
            );
            pointer-events: none;
        }
        /* =====================================================
        HOMEPAGE STATISTICS SECTION
        White Editorial Design
        ===================================================== */
        .orca-about-stats {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 75px 30px;
            background: #ffffff;
            color: #242424;
            border-top: 1px solid #eeeeec;
            border-bottom: 1px solid #eeeeec;
        }
        .orca-about-stats::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border: 1px solid rgba(165, 42, 53, .07);
            border-radius: 50%;
            top: -220px;
            right: -100px;
            z-index: -1;
            pointer-events: none;
        }
        .orca-about-stats-inner {
            max-width: 1250px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        /* Heading */
        .orca-stats-heading {
            max-width: 700px;
            margin: 0 auto 45px;
            text-align: center;
        }
        .orca-stats-heading > span {
            display: inline-block;
            color: var(--orca-red);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 14px;
        }
        .orca-stats-heading h2 {
            color: #191a1e;
            font-size: clamp(30px, 4vw, 46px);
            font-weight: 750;
            line-height: 1.2;
            margin-bottom: 14px;
        }
        .orca-stats-heading h2 strong {
            color: var(--orca-red);
        }
        .orca-stats-heading p {
            color: #777;
            font-size: 15px;
            line-height: 1.8;
            margin: 0;
        }
        /* Stats grid */
        .orca-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            text-align: center;
        }
        /* Individual cards */
        .orca-stat-card {
            position: relative;
            overflow: hidden;
            min-height: 285px;
            padding: 32px 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #fff;
            border: 1px solid #e9e5e5;
            border-radius: 14px;
            box-shadow: 0 5px 22px rgba(0, 0, 0, .035);
            transition: all .35s ease;
        }
        .orca-stat-card:hover {
            transform: translateY(-8px);
            border-color: rgba(165, 42, 53, .35);
            box-shadow: 0 16px 38px rgba(0, 0, 0, .09);
        }
        /* Icon */
        .orca-stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9eeee;
            border: 1px solid #f0d9db;
            border-radius: 12px;
            color: var(--orca-red);
            font-size: 19px;
            margin-bottom: 23px;
            transition: all .3s ease;
        }
        .orca-stat-card:hover .orca-stat-icon {
            background: var(--orca-red);
            border-color: var(--orca-red);
            color: #fff;
        }
        /* Counter */
        .orca-stat-number {
            display: block;
            color: var(--orca-red);
            font-size: clamp(42px, 5vw, 60px);
            line-height: 1;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 13px;
        }
        .orca-stat-number::after {
            content: "+";
            color: #242424;
            font-size: .65em;
            margin-left: 3px;
        }
        /* Labels */
        .orca-stat-label {
            color: #242424;
            font-size: 17px;
            font-weight: 750;
            line-height: 1.4;
            margin-bottom: 10px;
        }
        .orca-stat-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }
        /* Bottom hover accent */
        .orca-stat-line {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--orca-red);
            transition: width .4s ease;
        }
        .orca-stat-card:hover .orca-stat-line {
            width: 100%;
        }
        /* Responsive */
        @media (max-width: 991px) {
            .orca-about-stats {
                padding: 60px 22px;
            }
            .orca-stat-card {
                padding: 26px 22px;
            }
            .orca-stat-number {
                font-size: 45px;
            }
        }
        @media (max-width: 767px) {
            .orca-about-stats {
                padding: 55px 18px;
            }
            .orca-stats-heading {
                margin-bottom: 32px;
            }
            .orca-stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .orca-stat-card {
                min-height: auto;
                padding: 26px;
            }
            .orca-stat-number {
                font-size: 48px;
            }
        }
        @media (max-width: 480px) {
            .orca-stats-heading h2 {
                font-size: 30px;
            }
            .orca-stat-number {
                font-size: 43px;
            }
        }
        /* =====================================================
        MAIN PAGE LAYOUT
        ===================================================== */
        .about-page-layout {
            max-width: 1500px;
            margin: 0 auto;
            padding: 65px 30px 85px;
            display: grid;
            grid-template-columns: 245px minmax(0, 1fr);
            gap: 45px;
            align-items: start;
            overflow: visible;
        }
        .about-main {
            min-width: 0;
            overflow: visible;
        }
        .about-main section {
            scroll-margin-top: 110px;
        }
        /* =====================================================
        STICKY SIDEBAR
        ===================================================== */
        .about-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 110px;
            align-self: start;
            z-index: 5;
            height: fit-content;
        }
        .about-sidebar-inner {
            background: #fff;
            border: 1px solid #e9e9e9;
            padding: 26px 18px;
            box-shadow: 0 8px 35px rgba(0,0,0,.06);
        }
        .about-sidebar-label {
            display: block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #999;
            margin: 0 0 20px 12px;
        }
        .about-sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .about-sidebar-nav a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 12px;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            border-left: 3px solid transparent;
            transition: all .25s ease;
        }
        .about-sidebar-nav a span {
            transition: transform .25s ease;
        }
        .about-sidebar-nav a i {
            font-size: 12px;
            opacity: 0;
            transform: translateX(-5px);
            transition: all .25s ease;
        }
        .about-sidebar-nav a:hover,
        .about-sidebar-nav a.active {
            background: #f8eeee;
            color: var(--orca-red);
            border-left-color: var(--orca-red);
        }
        .about-sidebar-nav a:hover span {
            transform: translateX(3px);
        }
        .about-sidebar-nav a:hover i,
        .about-sidebar-nav a.active i {
            opacity: 1;
            transform: translateX(0);
        }
        .about-sidebar-footer {
            border-top: 1px solid #eee;
            margin-top: 20px;
            padding: 18px 10px 0;
        }
        .about-sidebar-footer p {
            font-size: 11px;
            line-height: 1.8;
            color: #999;
            margin: 0;
        }
        /* =====================================================
        MISSION SECTION
        ===================================================== */
        .orca-mission-section {
            background: #111114;
            padding: 55px 45px;
            color: #fff;
        }
        .orca-mission-heading {
            margin-bottom: 35px;
        }
        .orca-mission-heading .section-eyebrow {
            color: #d98b91;
        }
        .orca-mission-heading .section-eyebrow::before {
            background: #d98b91;
        }
        .orca-mission-heading .section-title {
            color: #fff;
            margin-bottom: 10px;
        }
        .orca-mission-heading p {
            max-width: 550px;
            font-size: 14px;
            line-height: 1.8;
            color: #b8b8bd;
        }
        .orca-mission-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            border-top: 1px solid #38383d;
            border-left: 1px solid #38383d;
        }
        .orca-mission-item {
            padding: 27px 25px 30px;
            min-height: 190px;
            background: transparent;
            border-right: 1px solid #38383d;
            border-bottom: 1px solid #38383d;
            transition: background .3s ease;
        }
        .orca-mission-item:hover {
            background: #202025;
        }
        .orca-mission-number {
            display: block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #d98b91;
            margin-bottom: 17px;
        }
        .orca-mission-item h3 {
            font-size: 21px;
            font-weight: 750;
            color: #fff;
            margin-bottom: 12px;
        }
        .orca-mission-item p {
            font-size: 13px;
            line-height: 1.85;
            color: #b8b8bd;
            margin: 0;
        }
        /* =====================================================
        TEAM EDITORIAL SECTION
        ===================================================== */
        .orca-team-section {
            margin-top: 65px;
        }
        .orca-team-layout {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            background: #f5f5f3;
            overflow: hidden;
            min-height: 390px;
        }
        .orca-team-image {
            position: relative;
            min-height: 390px;
            overflow: hidden;
        }
        .orca-team-image img {
            width: 100%;
            height: 100%;
            min-height: 390px;
            object-fit: cover;
            display: block;
            transition: transform .6s ease;
        }
        .orca-team-layout:hover .orca-team-image img {
            transform: scale(1.035);
        }
        .orca-team-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 45px;
        }
        .orca-team-content .section-title {
            font-size: clamp(30px, 3vw, 40px);
        }
        .orca-team-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #777;
            margin-bottom: 25px;
        }
        .orca-editorial-button {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            width: fit-content;
            background: var(--orca-red);
            color: #fff !important;
            padding: 13px 22px;
            font-size: 12px;
            font-weight: 700;
            transition: all .3s ease;
        }
        .orca-editorial-button:hover {
            background: var(--orca-red-dark);
            color: #fff;
            transform: translateY(-3px);
        }
        /* =====================================================
        LOGO / IDENTITY SECTION
        ===================================================== */
        .orca-identity-section {
            margin-top: 65px;
            background: white;
            overflow: hidden;
            color: #fff;
        }
        .orca-identity-layout {
            display: grid;
            grid-template-columns: .85fr 1.15fr;
            align-items: stretch;
        }
        .orca-identity-image {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 340px;
        }
        .orca-identity-image img {
            width: 100%;
            max-width: 330px;
            height: auto;
            object-fit: contain;
        }
        .orca-identity-content {
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--orca-dark);
        }
        .orca-identity-content .section-title {
            color: #fff;
        }
        .orca-identity-content .section-eyebrow {
            color: #d98b91;
        }
        .orca-identity-content .section-eyebrow::before {
            background: #d98b91;
        }
        .orca-identity-content p {
            color: #bdbdc2;
            font-size: 14px;
            line-height: 2;
            margin: 0;
        }
        /* =====================================================
        PARTNERS CAROUSEL
        ===================================================== */
        .orca-partners-section {
            margin-top: 65px;
            background: #f5f5f3;
            padding: 45px 35px 35px;
            overflow: hidden;
        }
        .orca-partners-heading {
            margin-bottom: 30px;
        }
        .orca-partners-heading .section-title {
            margin-bottom: 10px;
        }
        .orca-partners-heading p {
            max-width: 650px;
            font-size: 14px;
            line-height: 1.8;
            color: #777;
        }
        .orca-partners-slider-wrapper {
            position: relative;
            overflow: hidden;
        }
        .orca-partners-slider {
            padding: 5px 2px 35px;
            overflow: visible;
        }
        .orca-partners-slider .swiper-slide {
            height: auto;
        }
        .orca-partner-card {
            height: 100%;
            min-height: 310px;
            display: flex;
            flex-direction: column;
            padding: 25px;
            background: #fff;
            border: 1px solid #e8e8e8;
            border-top: 3px solid var(--orca-red);
            border-radius: 14px;
            transition: all .3s ease;
        }
        .orca-partner-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            border-color: #d8d8d8;
            border-top-color: var(--orca-red);
        }
        .orca-partner-logo {
            height: 125px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            margin-bottom: 20px;
            background: #fafafa;
            border-radius: 10px;
        }
        .orca-partner-logo img {
            max-width: 100%;
            max-height: 90px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .orca-partner-content {
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .orca-partner-type {
            display: block;
            color: var(--orca-red);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
            line-height: 1.5;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .orca-partner-content h3,
        .orca-partner-card h3 {
            color: #242424;
            font-size: 18px;
            font-weight: 750;
            line-height: 1.4;
            margin-bottom: 13px;
        }
        .orca-partner-content p,
        .orca-partner-card p {
            color: #777;
            font-size: 12px;
            line-height: 1.8;
            margin: 0 0 20px;
            flex-grow: 1;
        }
        .orca-partner-content a,
        .orca-partner-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            width: fit-content;
            color: var(--orca-red) !important;
            font-size: 12px;
            font-weight: 750;
            margin-top: auto;
        }
        .orca-partner-content a i,
        .orca-partner-link i {
            transition: transform .3s ease;
        }
        .orca-partner-content a:hover i,
        .orca-partner-link:hover i {
            transform: translateX(5px);
        }
        .orca-partners-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            margin-top: 10px;
        }
        .orca-partners-controls button {
            width: 39px;
            height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #d5d5d2;
            border-radius: 50%;
            background: transparent;
            color: #333;
            cursor: pointer;
            transition: all .25s ease;
        }
        .orca-partners-controls button:hover {
            background: var(--orca-red);
            border-color: var(--orca-red);
            color: #fff;
        }
        .orca-partners-pagination {
            width: auto !important;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .orca-partners-pagination .swiper-pagination-bullet {
            width: 7px;
            height: 7px;
            background: #aaa;
            opacity: 1;
        }
        .orca-partners-pagination .swiper-pagination-bullet-active {
            width: 22px;
            border-radius: 5px;
            background: var(--orca-red);
        }
        /* =====================================================
        RESPONSIVE - TABLET
        ===================================================== */
        @media (max-width: 1199px) {
            .about-page-layout {
                grid-template-columns: 220px minmax(0, 1fr);
                gap: 30px;
            }
            .orca-mission-section {
                padding: 40px 30px;
            }
            .orca-identity-content {
                padding: 40px 35px;
            }
            .orca-partners-section {
                padding: 40px 25px 30px;
            }
        }
        @media (max-width: 991px) {
            .about-page-layout {
                display: block;
                padding: 35px 22px 65px;
            }
            .about-sidebar {
                position: -webkit-sticky;
                position: sticky;
                top: 75px;
                margin-bottom: 30px;
                z-index: 100;
            }
            .about-sidebar-inner {
                padding: 12px;
            }
            .about-sidebar-label,
            .about-sidebar-footer {
                display: none;
            }
            .about-sidebar-nav {
                flex-direction: row;
                overflow-x: auto;
                gap: 8px;
                scrollbar-width: none;
                white-space: nowrap;
            }
            .about-sidebar-nav::-webkit-scrollbar {
                display: none;
            }
            .about-sidebar-nav a {
                flex-shrink: 0;
                padding: 12px 15px;
                border-left: none;
                border-bottom: 2px solid transparent;
                font-size: 13px;
            }
            .about-sidebar-nav a:hover,
            .about-sidebar-nav a.active {
                border-left: none;
                border-bottom-color: var(--orca-red);
            }
            .about-sidebar-nav a i {
                display: none;
            }
            .orca-about-hero-inner {
                grid-template-columns: 1fr 1fr;
            }
            .orca-about-hero-content {
                padding: 55px 35px;
            }
            .orca-about-stats {
                padding: 60px 22px;
            }
            .orca-stat-card {
                padding: 26px 22px;
            }
            .orca-stat-number {
                font-size: 45px;
            }
        }
        /* =====================================================
        RESPONSIVE - MOBILE
        ===================================================== */
        @media (max-width: 767px) {
            .orca-about-hero {
                max-height: none;
                min-height: auto;
            }
            .orca-about-hero-inner {
                display: flex;
                flex-direction: column;
                min-height: auto;
            }
            .orca-about-hero-content {
                padding: 65px 25px 45px;
            }
            .orca-about-hero h1 {
                font-size: 48px;
                letter-spacing: -2px;
            }
            .orca-about-hero-description {
                font-size: 15px;
            }
            .orca-about-hero-image {
                min-height: 280px;
                height: 280px;
            }
            .orca-about-hero-image img {
                min-height: 280px;
                height: 280px;
            }
            .orca-about-hero-image::after {
                background: linear-gradient(
                    0deg,
                    rgba(0,0,0,.12),
                    transparent
                );
            }
            .orca-about-stats {
                padding: 55px 18px;
            }
            .orca-stats-heading {
                margin-bottom: 32px;
            }
            .orca-stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .orca-stat-card {
                min-height: auto;
                padding: 26px;
            }
            .orca-stat-number {
                font-size: 48px;
            }
            .about-page-layout {
                padding: 25px 15px 50px;
            }
            .orca-mission-section {
                padding: 35px 22px;
            }
            .orca-mission-grid {
                grid-template-columns: 1fr;
            }
            .orca-mission-item {
                min-height: auto;
                padding: 24px 20px;
            }
            .orca-team-layout {
                grid-template-columns: 1fr;
            }
            .orca-team-image {
                min-height: 300px;
                height: 300px;
            }
            .orca-team-image img {
                min-height: 300px;
                height: 300px;
            }
            .orca-team-content {
                padding: 35px 25px;
            }
            .orca-identity-layout {
                grid-template-columns: 1fr;
            }
            .orca-identity-image {
                min-height: 260px;
                padding: 40px 25px;
            }
            .orca-identity-image img {
                max-width: 240px;
            }
            .orca-identity-content {
                padding: 35px 25px;
            }
            .orca-partners-section {
                padding: 35px 20px;
            }
            .orca-partner-card {
                min-height: 275px;
            }
            .about-main section {
                scroll-margin-top: 100px;
            }
        }
        /* =====================================================
        SMALL MOBILE
        ===================================================== */
        @media (max-width: 480px) {
            .about-page-layout {
                padding-left: 10px;
                padding-right: 10px;
            }
            .orca-about-hero h1 {
                font-size: 41px;
            }
            .orca-mission-heading .section-title,
            .orca-team-content .section-title,
            .orca-identity-content .section-title,
            .orca-partners-heading .section-title {
                font-size: 30px;
            }
            .orca-about-hero-label {
                font-size: 9px;
                letter-spacing: 1.5px;
            }
            .orca-stats-heading h2 {
                font-size: 30px;
            }
            .orca-stat-number {
                font-size: 43px;
            }
        }
    </style>
    <div class="about-editorial">
        <!-- =================================================
            HERO SECTION
        ================================================== -->
        <section class="orca-about-hero">
            <div class="orca-about-hero-inner">
                <!-- Hero Text -->
                <div class="orca-about-hero-content">
                    <div class="orca-about-hero-label">
                        Organisation for Research on China and Asia
                    </div>
                    <h1>
                        Huānyíng
                        <span>to ORCA!</span>
                    </h1>
                    <p class="orca-about-hero-description">
                        Organisation for Research on China and Asia (ORCA) is a
                        Delhi NCR based research institute focusing on domestic
                        Chinese politics and policy.
                    </p>
                </div>
                <!-- Hero Photograph -->
                <div class="orca-about-hero-image">
                    <img 
                        src="{{ asset('gcns/img/GCNS 2026 Conference Report.png') }}"
                        alt="Organisation for Research on China and Asia"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </section>
        <!-- =================================================
            HOMEPAGE STATISTICS
            Update the numbers below if the homepage counters
            have different current values.
        ================================================== -->
        <section class="orca-about-stats">
            <div class="orca-about-stats-inner">
                <div class="orca-stats-heading">
                    <span>ORCA IN NUMBERS</span>
                    <h2>Our Reach. <strong>Our Research.</strong></h2>
                </div>
                <div class="orca-stats-grid">
                    <div class="orca-stat-card">
                        <div class="orca-stat-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="orca-stat-number" data-count="1100">0</div>
                        <div class="orca-stat-label">Publications</div>
                        <p>Research and analysis by our community of scholars.</p>
                        <div class="orca-stat-line"></div>
                    </div>
                    <div class="orca-stat-card">
                        <div class="orca-stat-icon">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <div class="orca-stat-number" data-count="1500">0</div>
                        <div class="orca-stat-label">Daily CiCM Newsletters</div>
                        <p>Daily insights into China's social media, regional news and India Watch.</p>
                        <div class="orca-stat-line"></div>
                    </div>
                    <div class="orca-stat-card">
                        <div class="orca-stat-icon">
                            <i class="fas fa-globe-asia"></i>
                        </div>
                        <div class="orca-stat-number" data-count="205">0</div>
                        <div class="orca-stat-label">Countries Reached</div>
                        <p>Connecting with readers and audiences across continents.</p>
                        <div class="orca-stat-line"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- =================================================
            ABOUT PAGE CONTENT + SIDEBAR
        ================================================== -->
        <div class="about-page-layout">
            <!-- =============================================
                STICKY SIDEBAR
            ============================================== -->
            <aside class="about-sidebar">
                <div class="about-sidebar-inner">
                    <span class="about-sidebar-label">
                        Explore ORCA
                    </span>
                    <nav class="about-sidebar-nav">
                        <a href="#our-mission">
                            <span>Our Mission</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="#our-team">
                            <span>Team</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="#our-partners">
                            <span>Our Partners</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ url ('pages/consultancy') }}" target="_blank">
                            <span>Consultancy</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ url ('pages/onv') }}" target="_blank">
                            <span>Output &amp; Ventures</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </nav>
                </div>
            </aside>
            <!-- =============================================
                MAIN CONTENT
            ============================================== -->
            <main class="about-main">
                <!-- =========================================
                    OUR MISSION
                ========================================== -->
                <section class="orca-mission-section" id="our-mission">
                    <div class="orca-mission-heading">
                        <span class="section-eyebrow">
                        </span>
                        <h2 class="section-title">
                            Our Mission
                        </h2>
                    </div>
                    <div class="orca-mission-grid">
                        <!-- Mission 1 -->
                        <div class="orca-mission-item">
                            <h3>To build</h3>
                            <p>
                                Knowledge, interest and understanding across sectors,
                                professionals and laypeople regarding China’s innate
                                perceptions of —and responses to—Asia and especially India
                            </p>
                        </div>
                        <!-- Mission 2 -->
                        <div class="orca-mission-item">
                            <h3>To assess</h3>
                            <p>
                                Data/resources that narrate the daily ‘chatter’ of China’s
                                domestic circles on happenings both within China and
                                involving China beyond its own borders.
                            </p>
                        </div>
                        <!-- Mission 3 -->
                        <div class="orca-mission-item">
                            <h3>To link</h3>
                            <p>
                                Data with the broader political, diplomatic, cultural,
                                economic and social developments taking place and their
                                impact on India’s national security, regional power,
                                and India-China ties.
                            </p>
                        </div>
                        <!-- Mission 4 -->
                        <div class="orca-mission-item">
                            <h3>To ensure</h3>
                            <p>
                                The venture emerges as a go-to resource tool for
                                policymakers, scholars, students and enthusiasts alike.
                            </p>
                        </div>
                        <!-- Mission 5 -->
                        <div class="orca-mission-item">
                            <h3>To implement</h3>
                            <p>
                                Research and data from social media ‘chatter’ in China
                                to dedicated subsections focused on India and its concerns
                            </p>
                        </div>
                        <!-- Mission 6 -->
                        <div class="orca-mission-item">
                            <h3>To publish</h3>
                            <p>
                                Daily newsletters, monthly reports and frequent publications
                                that are dedicated to deciphering broader strategic
                                chatter and data
                            </p>
                        </div>
                    </div>
                </section>
                <!-- =========================================
                    TEAM SECTION
                ========================================== -->
                <section class="orca-team-section" id="our-team">
                    <div class="orca-team-layout">
                        <!-- Team Photograph -->
                        <div class="orca-team-image">
                            <img
                                src="{{ asset('gcns/img/ORCA2026.jfif') }}"
                                alt="Team ORCA"
                                loading="lazy"
                            >
                        </div>
                        <!-- Team Content -->
                        <div class="orca-team-content">
                            <span class="section-eyebrow">
                                
                            </span>
                            <h2 class="section-title">
                                Meet our Team
                            </h2>
                            <p>
                                Get to know the people behind the Organisation
                                for Research on China and Asia.
                            </p>
                            <a href="/pages/team" class="orca-editorial-button">
                                Explore Our Team
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </section>
                <!-- =========================================
                    ORCA LOGO / IDENTITY
                ========================================== -->
                <section class="orca-identity-section" id="our-identity">
                    <div class="orca-identity-layout">
                        <!-- Logo -->
                        <div class="orca-identity-image">
                            <img
                                src="{{ asset('images/team/ORCA.png') }}"
                                alt="ORCA Logo"
                                loading="lazy"
                            >
                        </div>
                        <!-- Explanation -->
                        <div class="orca-identity-content">
                            <span class="section-eyebrow">
                            </span>
                            <h2 class="section-title">
                                Rationale behind
                                <br>
                                our logo
                            </h2>
                            <p>
                                Now that you are here, we would also love for you
                                to understand our rationale behind our logo and
                                namesake acronym. The orca is considered one of
                                the deadliest mammals, while concurrently ranking
                                as amongst one of the most intelligent species,
                                on the planet. Orca’s are also called ‘Pandas of
                                the Sea’ –allowing a parallel to China’s unofficial
                                diplomats, the giant pandas. This allows ORCA a
                                link to China with its own identity creation in mind.
                                Furthermore, as orcas —despite being ferocious—
                                only defend rather than attack and are known to be
                                great at conflict resolution, our logo’s mascot
                                draws parallels to India’s own strategic autonomy,
                                no-attack policy and role as a promoter of peace
                                and the rules-based order.
                            </p>
                        </div>
                    </div>
                </section>
                <!-- =========================================
                    OUR COLLABORATION PARTNERS
                    Replaces the old milestones section
                ========================================== -->
                <section class="orca-partners-section" id="our-partners">
                    <div class="orca-partners-heading">
                        <span class="section-eyebrow">
                        </span>
                        <h2 class="section-title">
                            Our Collaboration Partners
                        </h2>
                    </div>
                    @php
                        $orcaPartners = [
                            [
                                'name' => 'Society for Policy Studies (SPS)',
                                'role' => 'Dialogue Partner',
                                'url' => 'http://spsindia.in/',
                                'image' => 'images/spss.png',
                                'description' => 'Society for Policy Studies (SPS) is a New Delhi-based independent think tank focused on India. It analyses India’s relations with the world, its place in South Asia and in the larger Indo-Pacific dynamic; its public policies and their strategic, security, economic, social and geopolitical impact. Through its various platforms, it provides a non-partisan forum for policymakers, opinion leaders and civil society to foster dialogue and engagement on critical issues, affecting India and the region.'
                            ],
                            [
                                'name' => 'Initiative for Peace and Security in Africa (IPSA)',
                                'role' => 'Research Cooperation Partner',
                                'url' => 'https://www.ipsa-afrique.org/page/2/',
                                'image' => 'images/ipsaa.png',
                                'description' => 'Initiative for Peace and Security in Africa (IPSA), a think-tank specializing in defense, security and peace studies based in Dakar, Senegal.'
                            ],
                            [
                                'name' => 'Asian Pathfinders',
                                'role' => 'Dialogue Partner',
                                'url' => 'https://www.linkedin.com/company/fireside-chats-of-asian-pathfinders/',
                                'image' => 'images/aps.png',
                                'description' => 'Asian Pathfinders is a knowledge sharing and networking forum to bring together scholars and practitioners working on the Asian region for a constructive dialogue.'
                            ],
                            [
                                'name' => 'WICCI India-EU Business Council',
                                'role' => 'Promotional Cooperation Partner',
                                'url' => 'https://indiaeuwomencouncil.com/',
                                'image' => 'images/wicci.png',
                                'description' => 'WICCI’s India-EU Business Council is an up-to-date and diverse community of businesswomen, female entrepreneurs, and change-makers from all over India and the European Union. It serves as a networking platform to highlight their accomplishments and unique experiences. By sharing knowledge, business opportunities, and best practices the Council generates awareness of women’s contributions in developing the India-EU relations.'
                            ],
                            [
                                'name' => 'Nepal Institute for International Cooperation and Engagement (NIICE)',
                                'role' => 'Research Cooperation Partner',
                                'url' => 'https://niice.org.np/',
                                'image' => 'images/niice.png',
                                'description' => 'Nepal Institute for International Cooperation and Engagement (NIICE) is an independent, apolitical and non-partisan think tank based in Nepal, which believes in freedom, democracy and a world free from conflict. We envision a world, where sources of insecurity are identified and understood, conflicts are prevented or resolved, and peace is advocated.'
                            ],
                            [
                                'name' => 'FLAME University',
                                'role' => 'Academic and Research Cooperation Partner',
                                'url' => 'https://www.flame.edu.in/',
                                'image' => 'images/flame.png',
                                'description' => 'Flame University is an exceptional platform for students who can explore their academic journeys but not without the help of its renowned faculty and solid leadership. Experts from diverse backgrounds and qualifications and phenomenal industry experience guide the students at FLAME.'
                            ],
                            [
                                'name' => 'Policy Perspectives Foundation (PPF)',
                                'role' => 'Research and Event Cooperation Partner',
                                'url' => 'https://ppf.org.in/',
                                'image' => 'images/PPF_Logo.png',
                                'description' => 'The Policy Perspectives Foundation (PPF) was founded in 2005 as a non-profit and apolitical think-tank on matters of national interest. The organisation’s activities focus on complex and inter-connected challenges to internal peace, stability and development in India.'
                            ],
                            [
                                'name' => 'KW Publishers Pvt Ltd',
                                'role' => 'Event and Publishing Cooperation Partner',
                                'url' => 'http://kwpub.in/',
                                'image' => 'images/KCW Logo.png',
                                'description' => 'KW Publishers Pvt Ltd is one of the pioneers in publishing books on International Relations, Strategic Studies, Military Science, National Security, Management and Commerce.'
                            ],
                            [
                                'name' => 'Chennai Centre for China Studies (C3S)',
                                'role' => 'Research Cooperation Partner',
                                'url' => 'https://www.c3sindia.org/',
                                'image' => 'images/cs3.png',
                                'description' => 'Chennai Centre for China Studies (C3S) conducts in-depth research on developments related to China, focusing on areas of strategic interest to India.'
                            ],
                            [
                                'name' => 'StratNews Global',
                                'role' => 'Media Partner',
                                'url' => 'https://www.stratnewsglobal.com/',
                                'image' => 'allfiles/StratNews.jpg',
                                'description' => 'StratNews Global is an Indian niche venture that provides on-ground reporting and in-depth analysis in strategic affairs.'
                            ],
                            [
                                'name' => 'Diplomania',
                                'role' => 'Academic Initiative',
                                'url' => 'https://diplomania.wixsite.com/website',
                                'image' => 'allfiles/Diplomania.jpg',
                                'description' => 'Diplomania is a student-led initiative that promotes exchange of ideas in international relations and politics.'
                            ],
                            [
                                'name' => 'Ministry of External Affairs, India',
                                'role' => 'Institutional Partner',
                                'url' => 'https://www.mea.gov.in/',
                                'image' => 'allfiles/ministryOfExternalAffairs.png',
                                'description' => 'India’s Ministry of External Affairs manages foreign relations and diplomatic affairs.'
                            ],
                            [
                                'name' => 'Geostrata',
                                'role' => 'Youth Think Tank',
                                'url' => 'https://www.thegeostrata.com/',
                                'image' => 'allfiles/Geostrata.png',
                                'description' => 'The Geostrata is a youth-led think tank promoting Indian perspectives on global affairs.'
                            ],
                            [
                                'name' => 'Signadyne Labs',
                                'role' => 'AI Research Partner',
                                'url' => 'https://signadynelabs.com/',
                                'image' => 'images/Consultancy/SignadyneLabs.webp',
                                'description' => 'Signadyne Labs is an applied AI research lab building intelligent systems for real-world challenges.'
                            ],
                            [
                                'name' => 'The Pathfinder Foundation',
                                'role' => 'Research Partner',
                                'url' => 'https://pathfinderfoundation.org/',
                                'image' => 'allfiles/ThePathfinderFoundation.png',
                                'description' => 'The Pathfinder Foundation is an independent, non-partisan research and advocacy think-tank whose primary focus is on policy research and action-oriented policy reform.'
                            ],
                            [
                                'name' => 'BRICS+ Thinking',
                                'role' => 'Research Partner',
                                'url' => 'https://bricsplusthinking.org/',
                                'image' => 'allfiles/BricsPlusThinking.jpeg',
                                'description' => 'BRICS+ Thinking is a London-based not-for-profit platform aiming to bring together leading institutions as well as scholars working on the changing international order, emerging economies, the evolving role of the BRICS+ group and their interactions with the political West.'
                            ],
                        ];
                    @endphp
                    <div class="orca-partners-slider-wrapper">
                        <div class="swiper orca-partners-slider">
                            <div class="swiper-wrapper">
                                @foreach($orcaPartners as $partner)
                                    <div class="swiper-slide">
                                        <div class="orca-partner-card">
                                            <div class="orca-partner-logo">
                                                <img src="{{ url(asset($partner['image'])) }}"
                                                    alt="{{ $partner['name'] }}"
                                                    loading="lazy">
                                            </div>
                                            <div class="orca-partner-content">
                                                <span class="orca-partner-type">{{ $partner['role'] }}</span>
                                                <h3>{{ $partner['name'] }}</h3>
                                                <a href="{{ $partner['url'] }}"
                                                target="_blank"
                                                rel="noopener noreferrer">
                                                    Visit Website <i class="fas fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- Carousel Controls -->
                    <div class="orca-partners-controls">
                        <button
                            type="button"
                            class="orca-partners-prev"
                            aria-label="Previous partners"
                        >
                            <i class="fa-solid fa-arrow-left"></i>
                        </button>
                        <div class="orca-partners-pagination"></div>
                        <button
                            type="button"
                            class="orca-partners-next"
                            aria-label="Next partners"
                        >
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </section>
            </main>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        /* =====================================================
        ORCA ABOUT PAGE - JAVASCRIPT
        ===================================================== */
        (function () {
            function initAboutPage() {
                /* ================================================
                1. SIDEBAR ACTIVE STATE - SCROLL BASED
                ================================================ */
                const sidebarLinks = document.querySelectorAll(
                    '.about-sidebar-nav a'
                );
                const sectionIds = [
                    'our-mission',
                    'our-team',
                    'our-partners'
                ];
                const sections = sectionIds
                    .map(id => document.getElementById(id))
                    .filter(Boolean);
                const currentPath = window.location.pathname.replace(/\/+$/, '');
                function setActiveLink(hash) {
                    sidebarLinks.forEach(function (link) {
                        link.classList.remove('active');
                        link.removeAttribute('aria-current');
                    });
                    const activeLink = Array.from(sidebarLinks).find(function (link) {
                        const url = new URL(link.href);
                        return url.pathname.replace(/\/+$/, '') === currentPath &&
                            url.hash === hash;
                    });
                    if (activeLink) {
                        activeLink.classList.add('active');
                        activeLink.setAttribute('aria-current', 'location');
                    }
                }
                // Normal page links: Consultancy and Output & Ventures
                sidebarLinks.forEach(function (link) {
                    const url = new URL(link.href);
                    const linkPath = url.pathname.replace(/\/+$/, '');
                    if (!url.hash && currentPath === linkPath) {
                        link.classList.add('active');
                        link.setAttribute('aria-current', 'page');
                    }
                });
                // Determine the active section based on scroll position
                function updateSidebarActive() {
                    if (!sections.length) return;
                    const activationPoint = 140;
                    let activeSection = sections[0];
                    sections.forEach(function (section) {
                        const sectionTop = section.getBoundingClientRect().top;
                        if (sectionTop <= activationPoint) {
                            activeSection = section;
                        }
                    });
                    setActiveLink('#' + activeSection.id);
                }
                // Immediately activate the clicked sidebar link
                sidebarLinks.forEach(function (link) {
                    const url = new URL(link.href);
                    if (url.hash && sectionIds.includes(url.hash.substring(1))) {
                        link.addEventListener('click', function () {
                            setActiveLink(url.hash);
                        });
                    }
                });
                // Update active link while scrolling
                let scrollTicking = false;
                window.addEventListener('scroll', function () {
                    if (!scrollTicking) {
                        window.requestAnimationFrame(function () {
                            updateSidebarActive();
                            scrollTicking = false;
                        });
                        scrollTicking = true;
                    }
                }, { passive: true });
                // Update on page load and resize
                window.addEventListener('resize', updateSidebarActive);
                updateSidebarActive();

                /* ================================================
                2. STATISTICS COUNTER
                ================================================ */
                const statsSection = document.querySelector('.orca-about-stats');
                if (statsSection && 'IntersectionObserver' in window) {
                    const counters = statsSection.querySelectorAll('.orca-stat-number');
                    let started = false;
                    const statsObserver = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting && !started) {
                                started = true;
                                counters.forEach(function (counter) {
                                    const target = parseInt(counter.dataset.count, 10);
                                    const duration = 1800;
                                    const startTime = performance.now();
                                    function updateCounter(currentTime) {
                                        const progress = Math.min(
                                            (currentTime - startTime) / duration,
                                            1
                                        );
                                        const eased = 1 - Math.pow(1 - progress, 3);
                                        counter.textContent = Math.floor(
                                            target * eased
                                        ).toLocaleString('en-IN');
                                        if (progress < 1) {
                                            requestAnimationFrame(updateCounter);
                                        }
                                    }
                                    requestAnimationFrame(updateCounter);
                                });
                                statsObserver.disconnect();
                            }
                        });
                    }, { threshold: 0.25 });
                    statsObserver.observe(statsSection);
                }

                /* ================================================
                3. PARTNERS SWIPER
                ================================================ */
                const partnersSlider = document.querySelector(
                    '.orca-partners-slider'
                );
                if (partnersSlider && typeof Swiper !== 'undefined') {
                    new Swiper(partnersSlider, {
                        slidesPerView: 3,
                        spaceBetween: 20,
                        speed: 650,
                        loop: true,
                        watchOverflow: true,
                        autoplay: {
                            delay: 1500,
                            disableOnInteraction: false,
                            pauseOnMouseEnter: true
                        },
                        navigation: {
                            nextEl: '.orca-partners-next',
                            prevEl: '.orca-partners-prev'
                        },
                        pagination: {
                            el: '.orca-partners-pagination',
                            clickable: true
                        },
                        breakpoints: {
                            0: {
                                slidesPerView: 1,
                                spaceBetween: 15
                            },
                            576: {
                                slidesPerView: 2,
                                spaceBetween: 18
                            },
                            992: {
                                slidesPerView: 2,
                                spaceBetween: 20
                            },
                            1200: {
                                slidesPerView: 3,
                                spaceBetween: 20
                            }
                        }
                    });
                } else if (partnersSlider) {
                    console.warn(
                        'ORCA Partners Slider: Swiper JS is not loaded.'
                    );
                }
            }
            // Ensure initialization works regardless of script loading time
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAboutPage);
            } else {
                initAboutPage();
            }
        })();
    </script>
@endsection