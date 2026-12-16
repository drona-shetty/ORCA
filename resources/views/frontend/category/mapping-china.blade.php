@extends('web')

@section('title', 'Mapping China | ORCA')
@section('meta_keywords', 'Mapping China, China provinces, China regional research, ORCA')
@section('meta_description', 'Explore China’s provinces and autonomous regions through ORCA’s interactive map and latest research.')

@section('meta')
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mapping China | ORCA">
    <meta property="og:description" content="Explore China’s provinces and autonomous regions through ORCA’s interactive map and latest research.">
    <meta property="og:url" content="{{ url()->current() }}">
@endsection

@section('content')
<style>
    .mapping-china-page{background:#f7f7ea;color:#171717}
    .mapping-china-hero{position:relative;overflow:hidden;background:#11151b;color:#fff;padding:86px 0 78px}
    .mapping-china-hero:after{content:"";position:absolute;width:430px;height:430px;border:1px solid rgba(227,31,36,.35);border-radius:50%;right:-120px;top:-205px;box-shadow:0 0 0 48px rgba(227,31,36,.035),0 0 0 100px rgba(227,31,36,.025);pointer-events:none}
    .mapping-china-kicker{display:flex;align-items:center;gap:12px;color:#f05a5e;font-size:11px;font-weight:700;letter-spacing:.2em;text-transform:uppercase}
    .mapping-china-kicker:before{content:"";width:34px;height:2px;background:#e31f24}
    .mapping-china-hero h1{font-family:"Montserrat",sans-serif;font-size:clamp(44px,6.5vw,82px);line-height:.98;letter-spacing:-.045em;font-weight:750;margin:23px 0 20px;color:#fff}
    .mapping-china-hero p{max-width:760px;color:#c7c9ce;font-size:18px;line-height:1.8;margin:0}
    .mapping-china-map-section{padding:68px 0 74px}
    .mapping-china-intro{text-align:center;max-width:850px;margin:0 auto 34px}
    .mapping-china-intro h2{font-size:clamp(28px,3.6vw,44px);line-height:1.12;font-weight:700;margin:0 0 16px;color:#171717}
    .mapping-china-intro h2 .accent{color:#e31f24}
    .mapping-china-intro p{font-size:16px;line-height:1.8;color:#62666d;margin:0 auto}
    .mapping-china-map{background:#fff;padding:clamp(12px,2vw,28px);border:1px solid #e3e3dd}
    .mapping-china-map svg{width:100%;max-width:100%;height:auto;display:block;margin:0 auto}
    .mapping-china-map .zoomer{fill:#e74646!important}
    .mapping-china-map .zoomer:hover{fill:#393939!important;cursor:pointer}
    .mapping-china-map path{transition:fill .25s ease-in-out}

    /* Keep province popups at the same usable card width as the homepage map. */
    .mapping-china-page .mapping-china-map .modalbg.modal{
        position:fixed;
        inset:0;
        z-index:1055;
        width:100%;
        height:100%;
        padding:24px 16px;
        overflow-x:hidden;
        overflow-y:auto;
        background:rgba(0,0,0,.72);
    }
    .mapping-china-page .mapping-china-map .modalbg .modal-dialog{
        width:100%;
        max-width:800px !important;
        min-height:calc(100% - 48px);
        margin:24px auto;
        display:flex;
        align-items:center;
        justify-content:center;
    }
    .mapping-china-page .mapping-china-map .modalbg .basic-intro{
        width:100%;
        max-width:100% !important;
        margin:0 auto;
    }
    .mapping-china-page .mapping-china-map .modalbg .card.boxed{
        width:100%;
        margin:0;
        overflow:hidden;
        background:#030303;
    }
    .mapping-china-page .mapping-china-map .modalbg .image-wrapper{
        width:100%;
        max-height:340px;
        overflow:hidden;
        background:#030303;
    }
    .mapping-china-page .mapping-china-map .modalbg .image-wrapper img{
        display:block;
        width:100%;
        max-height:340px;
        object-fit:contain;
        margin:0 auto;
    }
    .mapping-china-page .mapping-china-map .modalbg .card-body{
        padding:22px 30px !important;
        background:#030303 !important;
    }
    .mapping-china-page .mapping-china-map .modalbg .description{
        color:#c7c7c7 !important;
        font-size:15px;
        line-height:1.75;
        text-align:left;
    }
    .mapping-china-page .mapping-china-map .modalbg .label-text{
        color:#e6e6e6 !important;
    }
    @media(max-width:767px){
        .mapping-china-page .mapping-china-map .modalbg.modal{padding:12px}
        .mapping-china-page .mapping-china-map .modalbg .modal-dialog{
            min-height:calc(100% - 24px);
            margin:12px auto;
        }
        .mapping-china-page .mapping-china-map .modalbg .image-wrapper,
        .mapping-china-page .mapping-china-map .modalbg .image-wrapper img{max-height:220px}
        .mapping-china-page .mapping-china-map .modalbg .card-body{padding:18px !important}
    }
    .mapping-china-map svg .cls-4{font-size:52px!important;font-weight:600}
    .mapping-china-articles{padding:68px 0 85px;background:#16161b;color:#fff}
    .mapping-china-articles-heading{text-align:center;margin-bottom:34px}
    .mapping-china-articles-heading .eyebrow{color:#e31f24;font-size:11px;font-weight:700;letter-spacing:.18em;text-transform:uppercase}
    .mapping-china-articles-heading h2{color:#fff;font-size:clamp(30px,4vw,46px);font-weight:700;margin:10px 0 0}
    .mapping-china-card{height:100%;background:#222229;position:relative;overflow:hidden;display:flex;flex-direction:column}
    .mapping-china-card-image{height:230px;overflow:hidden;background:#303038;display:block}
    .mapping-china-card-image img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .35s ease}
    .mapping-china-card:hover .mapping-china-card-image img{transform:scale(1.04)}
    .mapping-china-card-body{padding:22px;display:flex;flex-direction:column;flex:1}
    .mapping-china-card-date{font-size:11px;color:#aaa;letter-spacing:.08em;text-transform:uppercase}
    .mapping-china-card h3{font-size:21px;line-height:1.3;color:#fff;margin:12px 0}
    .mapping-china-card p{font-size:14px;line-height:1.7;color:#c2c2c8;margin:0 0 18px}
    .mapping-china-card-link{margin-top:auto;color:#ff5559;text-transform:uppercase;letter-spacing:.1em;font-size:11px;font-weight:700;text-decoration:none}
    .mapping-china-empty{color:#bdbdc4;text-align:center;padding:30px 0}
    @media(max-width:767px){.mapping-china-hero{padding:62px 0 58px}.mapping-china-hero p{font-size:16px}.mapping-china-map-section{padding:48px 0}.mapping-china-articles{padding:50px 0 60px}.mapping-china-card-image{height:205px}}
</style>

<main class="mapping-china-page">
    <section class="mapping-china-hero">
        <div class="container">
            <div class="mapping-china-kicker">ORCA · Digital Research</div>
            <h1>Mapping China</h1>
            <p>Explore China’s provincial landscape through an interactive map. Select a province, municipality or autonomous region to discover its profile and key facts.</p>
        </div>
    </section>

    <section class="mapping-china-map-section">
        <div class="container">
            <div class="mapping-china-intro">
                <h2><span class="accent">China’s Provinces</span> at a glance</h2>
                <p>Made with the intention of furthering our audience’s knowledge, our interactive map highlights the distinct characteristics of China’s provincial-level regions. Select any region on the map to explore more.</p>
            </div>
            <div class="mapping-china-map">
                @include('frontend.map.map')
                @include('frontend.mapmodals')
            </div>
            <style>
                /* Mapping China palette sampled from the supplied reference image. */
                .mapping-china-page .mapping-china-map,
                .mapping-china-page .china-map-wrapper,
                .mapping-china-page .china-map-wrapper svg {
                    background: #f7f7ea !important;
                }
                .mapping-china-page .china-map-wrapper .province-link path {
                    fill: #e54645 !important;
                    fill-opacity: 1 !important;
                    stroke: #f7f7ea !important;
                    stroke-width: 4;
                }
                .mapping-china-page .china-map-wrapper .province-link[data-province="xinjiang"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="xizang"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="neimenggu"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="ningxia"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="guangxi"] path {
                    fill: #e96e6c !important;
                }
                .mapping-china-page .china-map-wrapper .province-link[data-province="beijing"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="tianjin"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="shanghai"] path,
                .mapping-china-page .china-map-wrapper .province-link[data-province="chongqing"] path {
                    fill: #762b2b !important;
                }
                .mapping-china-page .china-map-wrapper .province-link:hover path,
                .mapping-china-page .china-map-wrapper .province-link.active path {
                    filter: brightness(.88);
                }
                .mapping-china-page .china-map-wrapper .cls-1 { fill: #e96e6c !important; }
                .mapping-china-page .china-map-wrapper .cls-2 { fill: #e54645 !important; }
                .mapping-china-page .china-map-wrapper .cls-3 { fill: #762b2b !important; }
                .mapping-china-page .china-map-wrapper .cls-4 {
                    fill: #171717 !important;
                    font-size: 52px !important;
                }
            </style>
        </div>
    </section>

    <section class="mapping-china-articles">
        <div class="container">
            <div class="mapping-china-articles-heading">
                <h2>Latest Maps</h2>
            </div>

            @if($articles->isNotEmpty())
                <div class="row g-4">
                    @foreach($articles as $article)
                        @php($articleUrl = url('article/' . $article->slug . '/' . $article->id))
                        <article class="col-12 col-md-6 col-lg-4">
                            <div class="mapping-china-card">
                                <a href="{{ $articleUrl }}" class="mapping-china-card-image">
                                    <x-webp-image src="images/article/{!! $article->title_image !!}" class="image" alt="{{ $article->title }}" loading="lazy" />
                                </a>
                                <div class="mapping-china-card-body">
                                    <span class="mapping-china-card-date">{{ date('F j, Y', strtotime($article->created_at)) }}</span>
                                    <h3>{{ $article->title }}</h3>
                                    @if($article->subtitle)
                                        <p>{{ $article->subtitle }}</p>
                                    @elseif($article->introduction)
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($article->introduction), 150) }}</p>
                                    @endif
                                    <a class="mapping-china-card-link" href="{{ $articleUrl }}">Read article →</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mapping-china-empty">Mapping China articles will appear here as they are published.</p>
            @endif
        </div>
    </section>
</main>
@endsection
