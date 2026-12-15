@extends('web')

@section('title', 'Mapping China | Interactive Provincial Atlas | ORCA')
@section('meta_keywords', 'Mapping China, China provinces map, China provincial atlas, China regional research, ORCA')
@section('meta_description', 'Explore China through ORCA’s interactive provincial atlas. Select a region to view its administrative profile and research data.')

@section('meta')
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mapping China | ORCA">
    <meta property="og:description" content="Explore China through ORCA’s interactive provincial atlas and regional research.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Mapping China | ORCA">
    <meta name="twitter:description" content="Explore China through ORCA’s interactive provincial atlas and regional research.">
@endsection

@section('content')
<style>
    .mc-page{background:#f5f5f0;color:#17191d}
    .mc-hero{position:relative;overflow:hidden;background:#11151b;color:#fff;padding:76px 0 70px}
    .mc-hero:after{content:"";position:absolute;width:420px;height:420px;border:1px solid rgba(227,31,36,.35);border-radius:50%;right:-110px;top:-180px;box-shadow:0 0 0 45px rgba(227,31,36,.035),0 0 0 95px rgba(227,31,36,.025);pointer-events:none}
    .mc-kicker{display:flex;align-items:center;gap:12px;color:#f05a5e;font-size:11px;font-weight:700;letter-spacing:.2em;text-transform:uppercase}
    .mc-kicker:before{content:"";display:block;width:34px;height:2px;background:#e31f24}
    .mc-hero h1{font-size:clamp(44px,6.2vw,82px);line-height:.98;letter-spacing:-.045em;font-weight:750;margin:23px 0 22px;max-width:850px;color:#fff}
    .mc-hero-copy{max-width:740px;color:#c7c9ce;font-size:18px;line-height:1.85;margin:0}
    .mc-hero-bottom{display:flex;align-items:center;gap:28px;margin-top:38px;flex-wrap:wrap}
    .mc-stat{border-left:2px solid #e31f24;padding-left:14px}
    .mc-stat strong{display:block;color:#fff;font-size:25px;line-height:1.1}
    .mc-stat span{display:block;color:#9da2aa;font-size:11px;letter-spacing:.12em;text-transform:uppercase;margin-top:6px}
    .mc-intro{padding:64px 0 30px}
    .mc-section-label{font-size:11px;text-transform:uppercase;letter-spacing:.18em;font-weight:700;color:#e31f24}
    .mc-intro h2{font-size:clamp(28px,3.5vw,42px);line-height:1.12;letter-spacing:-.025em;margin:12px 0;color:#17191d;font-weight:700}
    .mc-intro p{max-width:790px;color:#62666d;line-height:1.85;font-size:16px;margin:0}
    .mc-map-section{padding:20px 0 78px}
    .mc-map-toolbar{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:20px;flex-wrap:wrap}
    .mc-map-toolbar h3{font-size:22px;font-weight:700;margin:0;color:#17191d}
    .mc-map-toolbar p{font-size:13px;color:#737780;margin:6px 0 0}
    .mc-select-wrap{min-width:min(100%,300px)}
    .mc-select-wrap label{display:block;font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#62666d;margin-bottom:7px}
    .mc-select-wrap select{width:100%;border:1px solid #d7d8d3;background:#fff;padding:12px 14px;color:#202329;outline:none;border-radius:0}
    .mc-map-frame{background:#fff;border:1px solid #e3e3dd;padding:clamp(12px,2.5vw,30px);box-shadow:0 15px 45px rgba(22,25,30,.045)}
    .mc-map-stage{width:100%;overflow:hidden}
    .mc-map-stage svg{display:block;width:100%!important;height:auto!important;max-width:100%}
    .mc-map-stage a path{transition:fill .18s ease,stroke .18s ease}
    .mc-map-stage a:hover path,.mc-map-stage a.mc-active path{fill:#e31f24!important;stroke:#fff!important;stroke-width:5!important}
    .mc-map-hint{display:flex;align-items:center;gap:9px;color:#737780;font-size:12px;margin-top:14px}
    .mc-map-hint span{width:9px;height:9px;background:#e31f24;display:inline-block}
    .mc-detail{margin-top:24px;background:#171b22;color:#fff;display:grid;grid-template-columns:minmax(220px,.8fr) minmax(0,2fr);min-height:220px}
    .mc-detail-heading{padding:30px;border-right:1px solid rgba(255,255,255,.12);display:flex;flex-direction:column;justify-content:space-between}
    .mc-detail-heading small{color:#f05a5e;text-transform:uppercase;letter-spacing:.16em;font-size:10px;font-weight:700}
    .mc-detail-heading h3{font-size:clamp(26px,3vw,38px);line-height:1.08;color:#fff;margin:22px 0 8px}
    .mc-detail-heading p{font-size:13px;color:#aeb3bc;margin:0}
    .mc-detail-content{padding:30px}
    .mc-detail-placeholder{color:#aeb3bc;line-height:1.8;max-width:560px;margin:0}
    .mc-meta-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 28px}
    .mc-meta-item{padding:14px 0;border-bottom:1px solid rgba(255,255,255,.12)}
    .mc-meta-item span{display:block;color:#f05a5e;font-size:10px;letter-spacing:.12em;text-transform:uppercase;font-weight:700;margin-bottom:6px}
    .mc-meta-item p{color:#e1e3e7;font-size:14px;line-height:1.65;margin:0;white-space:pre-line}
    .mc-footer-note{padding:0 0 70px;color:#777d85;font-size:12px;line-height:1.7}
    @media(max-width:767px){
        .mc-hero{padding:58px 0 52px}
        .mc-hero-copy{font-size:16px}
        .mc-intro{padding:48px 0 22px}
        .mc-detail{grid-template-columns:1fr}
        .mc-detail-heading{border-right:0;border-bottom:1px solid rgba(255,255,255,.12);padding:24px}
        .mc-detail-content{padding:22px}
        .mc-meta-grid{grid-template-columns:1fr}
    }
</style>

<div class="mc-page">
    <section class="mc-hero">
        <div class="container">
            <div class="mc-kicker">ORCA · Digital Research · Interactive Atlas</div>
            <h1>Mapping<br>China</h1>
            <p class="mc-hero-copy">
                A province-level view of China’s geography, political administration and regional characteristics.
                Explore the map to move from national scale to the distinct profiles of its provincial-level divisions.
            </p>
            <div class="mc-hero-bottom">
                <div class="mc-stat"><strong>31</strong><span>Mapped regions</span></div>
                <div class="mc-stat"><strong>01</strong><span>Interactive atlas</span></div>
                <div class="mc-stat"><strong>ORCA</strong><span>Research & analysis</span></div>
            </div>
        </div>
    </section>

    <section class="mc-intro">
        <div class="container">
            <div class="mc-section-label">Explore the regions</div>
            <h2>Understand China, one region at a time.</h2>
            <p>
                China’s provincial-level divisions differ in geography, population, economic profile and political
                significance. Select a region on the map—or use the selector—to view the information currently
                available in ORCA’s provincial database. Province profiles will expand as additional data is added.
            </p>
        </div>
    </section>

    <section class="mc-map-section">
        <div class="container">
            <div class="mc-map-toolbar">
                <div>
                    <h3>Interactive provincial map</h3>
                    <p>Choose any highlighted region to explore its profile below.</p>
                </div>
                <div class="mc-select-wrap">
                    <label for="mc-region-select">Find a region</label>
                    <select id="mc-region-select">
                        <option value="">Select a province or region</option>
                        <option value="anhui">Anhui</option>
                        <option value="beijing">Beijing</option>
                        <option value="chongqing">Chongqing</option>
                        <option value="fujian">Fujian</option>
                        <option value="gansu">Gansu</option>
                        <option value="guangdong">Guangdong</option>
                        <option value="guangxi">Guangxi</option>
                        <option value="guizhou">Guizhou</option>
                        <option value="hainan">Hainan</option>
                        <option value="hebei">Hebei</option>
                        <option value="heilongjiang">Heilongjiang</option>
                        <option value="henan">Henan</option>
                        <option value="hubei">Hubei</option>
                        <option value="hunan">Hunan</option>
                        <option value="innermongolia">Inner Mongolia</option>
                        <option value="jiangsu">Jiangsu</option>
                        <option value="jiangxi">Jiangxi</option>
                        <option value="jilin">Jilin</option>
                        <option value="liaoning">Liaoning</option>
                        <option value="ningxia">Ningxia</option>
                        <option value="qinghai">Qinghai</option>
                        <option value="shaanxi">Shaanxi</option>
                        <option value="shandong">Shandong</option>
                        <option value="shanghai">Shanghai</option>
                        <option value="shanxi">Shanxi</option>
                        <option value="sichuan">Sichuan</option>
                        <option value="tianjin">Tianjin</option>
                        <option value="tibet">Tibet</option>
                        <option value="xinjiang">Xinjiang</option>
                        <option value="yunnan">Yunnan</option>
                        <option value="zhejiang">Zhejiang</option>
                    </select>
                </div>
            </div>

            <div class="mc-map-frame">
                <div class="mc-map-stage" id="mc-china-map">
                    @include('frontend.map')
                </div>
                <div class="mc-map-hint"><span></span> Selected region · Click a region to view its profile below</div>
            </div>

            <section class="mc-detail" id="mc-province-details" aria-live="polite">
                <div class="mc-detail-heading">
                    <div>
                        <small>Regional profile</small>
                        <h3 id="mc-selected-name">Explore a region</h3>
                        <p id="mc-selected-type">China · Provincial-level divisions</p>
                    </div>
                </div>
                <div class="mc-detail-content" id="mc-detail-content">
                    <p class="mc-detail-placeholder">
                        Select a region on the map above or use the region selector. Available provincial metadata
                        will appear here without opening a popup.
                    </p>
                </div>
            </section>
        </div>
    </section>

    <div class="container mc-footer-note">
        Provincial information is drawn from ORCA’s province metadata records. Where a field has not yet been added
        to the database, it is intentionally left unpublished rather than inferred.
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = document.getElementById('mc-china-map');
    const select = document.getElementById('mc-region-select');
    const nameNode = document.getElementById('mc-selected-name');
    const typeNode = document.getElementById('mc-selected-type');
    const contentNode = document.getElementById('mc-detail-content');
    const provinceData = @json($provinceData);

    const regionTypes = {
        beijing: 'Municipality',
        chongqing: 'Municipality',
        shanghai: 'Municipality',
        tianjin: 'Municipality',
        guangxi: 'Autonomous region',
        innermongolia: 'Autonomous region',
        ningxia: 'Autonomous region',
        tibet: 'Autonomous region',
        xinjiang: 'Autonomous region'
    };

    const regionNames = {
        innermongolia: 'Inner Mongolia'
    };

    function normalizedKey(value) {
        return String(value || '').toLowerCase().replace(/[^a-z0-9]/g, '');
    }

    function selectRegion(regionId, anchor) {
        if (!regionId) return;

        const key = normalizedKey(regionId);
        const name = regionNames[key] || (anchor ? anchor.getAttribute('title') : key);
        const type = regionTypes[key] || 'Province';
        const record = provinceData[key];

        map.querySelectorAll('a[data-bs-target^="#modal-"]').forEach(function (link) {
            link.classList.remove('mc-active');
            link.setAttribute('aria-pressed', 'false');
        });

        const selectedLink = anchor || map.querySelector('a[data-bs-target="#modal-' + key + '"]');
        if (selectedLink) {
            selectedLink.classList.add('mc-active');
            selectedLink.setAttribute('aria-pressed', 'true');
        }

        nameNode.textContent = (record && record.name) ? record.name : name;
        typeNode.textContent = 'China · ' + type;
        select.value = key;

        while (contentNode.firstChild) contentNode.removeChild(contentNode.firstChild);

        if (!record || !record.meta || record.meta.length === 0) {
            const message = document.createElement('p');
            message.className = 'mc-detail-placeholder';
            message.textContent = 'A profile for this region has not been added to ORCA’s provincial database yet. Please check back as the atlas is expanded.';
            contentNode.appendChild(message);
            return;
        }

        const grid = document.createElement('div');
        grid.className = 'mc-meta-grid';

        record.meta.forEach(function (item) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mc-meta-item';

            const label = document.createElement('span');
            label.textContent = item.key;

            const value = document.createElement('p');
            value.textContent = item.value;

            wrapper.appendChild(label);
            wrapper.appendChild(value);
            grid.appendChild(wrapper);
        });

        contentNode.appendChild(grid);
    }

    map.querySelectorAll('a[data-bs-target^="#modal-"]').forEach(function (link) {
        const target = link.getAttribute('data-bs-target') || '';
        const regionId = target.replace('#modal-', '');

        link.setAttribute('href', '#mc-province-details');
        link.setAttribute('role', 'button');
        link.setAttribute('aria-label', 'View ' + (link.getAttribute('title') || regionId));

        link.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopImmediatePropagation();
            selectRegion(regionId, link);
            document.getElementById('mc-province-details').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }, true);
    });

    select.addEventListener('change', function () {
        const key = normalizedKey(this.value);
        if (!key) return;
        selectRegion(key);
        document.getElementById('mc-province-details').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });
});
</script>
@endsection
