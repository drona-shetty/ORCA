@extends('web')
@section('title', 'Digital Media | ORCA')
@section('meta_description', 'Explore ORCA digital research through interactive dashboards, Mapping China and infographics.')
@section('content')
<style>
    .dm-landing{background:#f7f7ea;padding:90px 0 100px}
    .dm-eyebrow{color:#e31f24;font-size:12px;font-weight:700;letter-spacing:.18em;text-transform:uppercase}
    .dm-title{font-size:clamp(38px,5vw,66px);line-height:1.05;font-weight:700;color:#171717;max-width:850px;margin:16px auto}
    .dm-intro{max-width:720px;margin:0 auto;color:#555;font-size:17px;line-height:1.8}
    .dm-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;margin-top:55px}
    .dm-card{display:flex;flex-direction:column;justify-content:space-between;min-height:300px;padding:32px;background:#fff;border-top:4px solid #e31f24;box-shadow:0 12px 35px rgba(0,0,0,.06);text-decoration:none!important;transition:transform .25s,box-shadow .25s}
    .dm-card:hover{transform:translateY(-6px);box-shadow:0 18px 42px rgba(0,0,0,.1)}
    .dm-number{font-size:13px;color:#e31f24;letter-spacing:.14em;font-weight:700}
    .dm-card h2{font-size:29px;line-height:1.15;color:#171717;margin:30px 0 14px}
    .dm-card p{color:#666;line-height:1.7;margin:0}
    .dm-link{margin-top:30px;color:#e31f24;font-weight:700;text-transform:uppercase;letter-spacing:.08em;font-size:12px}
    @media(max-width:767px){.dm-landing{padding:65px 0}.dm-grid{grid-template-columns:1fr}.dm-card{min-height:240px}}
</style>
<section class="dm-landing">
    <div class="container">
        <div class="text-center">
            <div class="dm-eyebrow">ORCA · Digital Research</div>
            <h1 class="dm-title">Digital Media</h1>
            <p class="dm-intro">Explore data-led research and visual storytelling on China and Asia through ORCA's interactive dashboards, mapping projects and infographics.</p>
        </div>
        <div class="dm-grid">
            <a id="dashboards" class="dm-card" href="{{ url('pages/india-china-trade-dashboard') }}">
                <div><span class="dm-number">01 / DATA</span><h2>Dashboards</h2><p>Explore interactive datasets and research dashboards on China's economy, society and external engagement.</p>
                    <ul style="margin:18px 0 0;padding-left:18px;line-height:2;color:#555;">
                        <li><a href="{{ url('pages/india-china-trade-dashboard') }}">India–China Trade</a></li>
                        <li><a href="{{ url('pages/china-census-dashboard') }}">China Census</a></li>
                        <li><a href="{{ url('pages/china-provinces-dashboard') }}">China's Provinces</a></li>
                        <li><a href="{{ url('pages/china-public-diplomacy-dashboard') }}">China Public Diplomacy</a></li>
                    </ul></div>
                <span class="dm-link">Explore dashboards →</span>
            </a>
            <a class="dm-card" href="{{ url('pages/mapping-china') }}">
                <div><span class="dm-number">02 / MAPS</span><h2>Mapping China</h2><p>Discover China's provinces and geographic patterns through interactive maps and visual research.</p></div>
                <span class="dm-link">Explore the map →</span>
            </a>
            <a class="dm-card" href="{{ url('pages/infographics') }}">
                <div><span class="dm-number">03 / VISUALS</span><h2>Infographics</h2><p>Browse visual explainers and research graphics that make complex developments easier to understand.</p></div>
                <span class="dm-link">View infographics →</span>
            </a>
        </div>
    </div>
</section>
@endsection
