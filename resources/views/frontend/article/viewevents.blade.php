@extends('web')
@section('title', $article->title . ' | ORCA Events')
@section('meta_keywords', $article->keywords ?: 'ORCA events, China, Asia, policy dialogue')
@section('meta_description', $article->introduction ?: $article->subtitle)
@section('og_image', asset('images/article/' . $article->title_image))
@section('meta')
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="event">
<meta property="og:title" content="{{ $article->title }}">
<meta property="og:description" content="{{ $article->introduction ?: $article->subtitle }}">
<meta property="og:image" content="{{ asset('images/article/' . $article->title_image) }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $article->title }}">
<meta name="twitter:description" content="{{ $article->introduction ?: $article->subtitle }}">
<meta name="twitter:image" content="{{ asset('images/article/' . $article->title_image) }}">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": @json($article->title),
  "description": @json($article->introduction ?: $article->subtitle),
  "image": @json(asset('images/article/' . $article->title_image)),
  "url": @json(url()->current()),
  "datePublished": @json($article->created_at->toW3cString()),
  "dateModified": @json(($article->updated_at ?: $article->created_at)->toW3cString()),
  "publisher": {"@type":"Organization","name":"Organisation for Research on China and Asia","url":@json(url('/'))}
}
</script>
@endsection
@section('content')
<style>
.orca-event{background:#f7f7ea;color:#171717}
.orca-event-hero{position:relative;min-height:520px;display:flex;align-items:flex-end;background:#111;overflow:hidden}
.orca-event-hero img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55}
.orca-event-hero:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,.88),rgba(0,0,0,.22))}
.orca-event-hero-inner{position:relative;z-index:1;width:100%;padding:100px 0 75px}
.orca-event-kicker{color:#ff5559;text-transform:uppercase;letter-spacing:.18em;font-size:12px;font-weight:700}
.orca-event-title{color:#fff;font-size:clamp(36px,5.5vw,68px);line-height:1.06;font-weight:700;max-width:980px;margin:20px 0}
.orca-event-subtitle{color:#e6e6e6;font-size:19px;line-height:1.65;max-width:800px}
.orca-event-meta{display:flex;gap:24px;flex-wrap:wrap;color:#fff;font-size:13px;margin-top:28px}
.orca-event-meta span{display:inline-flex;align-items:center;gap:9px}
.orca-event-main{padding:70px 0 90px}
.orca-event-layout{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:55px;align-items:start}
.orca-event-intro{font-size:19px;line-height:1.8;font-weight:500;color:#333;margin-bottom:35px}
.orca-event-content{font-size:16px;line-height:1.85;color:#222}
.orca-event-content img{max-width:100%;height:auto}
.orca-event-content h2,.orca-event-content h3{margin-top:2em;color:#171717}
.orca-event-sidebar{border-top:4px solid #e31f24;background:#fff;padding:26px;position:sticky;top:110px}
.orca-event-sidebar h3{font-size:19px;margin:0 0 16px}
.orca-event-sidebar p{font-size:14px;line-height:1.7;color:#555}
.orca-event-sidebar .date{font-weight:700;color:#171717}
.orca-event-breadcrumb{font-size:12px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:20px}
.orca-event-breadcrumb a{color:#e31f24}
@media(max-width:900px){.orca-event-layout{grid-template-columns:1fr}.orca-event-sidebar{position:static}.orca-event-hero{min-height:450px}}
</style>
<main class="orca-event">
<section class="orca-event-hero">
<img src="{{ asset('images/article/' . $article->title_image) }}" alt="{{ $article->title }}">
<div class="container orca-event-hero-inner">
<div class="orca-event-kicker">ORCA · Events and Dialogues</div>
<h1 class="orca-event-title">{{ $article->title }}</h1>
@if($article->subtitle)<p class="orca-event-subtitle">{{ $article->subtitle }}</p>@endif
<div class="orca-event-meta">
<span><i class="fa-regular fa-calendar"></i> Published {{ $article->created_at->format('d F Y') }}</span>
<span><i class="fa-solid fa-layer-group"></i> {{ $category->category }}</span>
</div>
</div>
</section>
<section class="orca-event-main">
<div class="container">
<div class="orca-event-layout">
<article>
<div class="orca-event-breadcrumb"><a href="{{ url('pages/events') }}">Events</a> / {{ $article->title }}</div>
@if($article->introduction)<p class="orca-event-intro">{{ $article->introduction }}</p>@endif
<div class="orca-event-content">{!! $article->content !!}</div>
</article>
<aside class="orca-event-sidebar">
<h3>Event information</h3>
<p>Event date, time, venue, registration details and programme information are provided in the event description below.</p>
<p class="date">ORCA Events</p>
<p>For further information about ORCA events, please contact the team through the <a href="{{ url('pages/contact') }}" style="color:#e31f24;font-weight:700;">contact page</a>.</p>
</aside>
</div>
</div>
</section>
</main>
@endsection
