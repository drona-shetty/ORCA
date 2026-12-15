@extends('web')
@section('title', 'Mapping China | ORCA')
@section('meta_keywords', 'Mapping China, China map, China provinces, ORCA')
@section('meta_description', 'Explore China's provinces and regional characteristics through ORCA interactive mapping and research.')
@section('content')
<style>
    .mapping-hero{background:#111;color:#fff;padding:90px 0 70px}
    .mapping-hero .eyebrow{font-size:12px;letter-spacing:.2em;text-transform:uppercase;color:#e31f24;font-weight:700}
    .mapping-hero h1{font-size:clamp(42px,6vw,76px);line-height:1.02;font-weight:700;max-width:900px;margin:20px 0}
    .mapping-hero p{font-size:18px;line-height:1.8;color:#d0d0d0;max-width:760px}
    .mapping-map-section{background:#f7f7ea;padding:55px 0 85px}
    .mapping-map-heading{max-width:900px;margin:0 auto 35px;text-align:center}
    .mapping-map-heading h2{font-size:34px;color:#161616}
    .mapping-map-heading p{color:#666;line-height:1.8}
</style>
<section class="mapping-hero">
    <div class="container">
        <div class="eyebrow">ORCA · Digital Media · Interactive Observatory</div>
        <h1>Mapping China</h1>
        <p>Explore the geography of China through an interactive provincial map. Select a province to discover its profile and related research, bringing regional context into sharper focus.</p>
    </div>
</section>
<section class="mapping-map-section">
    <div class="container">
        <div class="mapping-map-heading">
            <h2>China's provinces at a glance</h2>
            <p>Select a province on the map to explore its details. The interactive map below is the same province visualisation previously featured on the ORCA homepage.</p>
        </div>
        @include('frontend.map')
    </div>
</section>
@include('frontend.mapmodals')
@endsection
