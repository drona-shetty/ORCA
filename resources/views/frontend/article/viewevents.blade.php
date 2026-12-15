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
.orca-event-content{font-size:16px;line-height:1.85;color:#222;max-width:1000px}
.orca-event-content img{max-width:100%;height:auto}
.orca-event-content h2,.orca-event-content h3{margin-top:2em;color:#171717}
.orca-event-intro{font-size:19px;line-height:1.8;font-weight:500;color:#333;margin-bottom:35px;max-width:1000px}
.orca-event-breadcrumb{font-size:12px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:20px}
.orca-event-breadcrumb a{color:#e31f24}
.orca-speakers{margin-top:76px;padding-top:38px;border-top:1px solid #d9d9cf}
.orca-speakers-heading{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:30px}
.orca-speakers-kicker{color:#e31f24;font-size:11px;font-weight:800;letter-spacing:.18em;text-transform:uppercase}
.orca-speakers-title{font-size:clamp(30px,4vw,44px);line-height:1.1;font-weight:750;margin:9px 0 0;color:#171717}
.orca-speakers-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:28px}
.orca-speaker-card{background:#fff;border-top:3px solid #e31f24;padding:0 0 22px;min-width:0}
.orca-speaker-image{width:100%;aspect-ratio:4/3;object-fit:cover;display:block;background:#e8e8e0}
.orca-speaker-placeholder{width:100%;aspect-ratio:4/3;background:#e8e8e0;display:flex;align-items:center;justify-content:center;color:#777;font-size:42px}
.orca-speaker-details{padding:20px 22px 0}
.orca-speaker-name{font-size:21px;line-height:1.25;font-weight:750;margin:0 0 7px;color:#171717}
.orca-speaker-designation{font-size:14px;line-height:1.5;color:#555;margin:0}
.orca-speaker-organisation{font-size:14px;line-height:1.5;color:#e31f24;font-weight:700;margin:3px 0 0}
.orca-speaker-bio{font-size:14px;line-height:1.7;color:#444;margin:14px 0 0}
@media(max-width:900px){.orca-event-hero{min-height:450px}.orca-speakers-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575px){.orca-event-hero{min-height:420px}.orca-event-hero-inner{padding:80px 0 48px}.orca-event-main{padding:45px 0 60px}.orca-speakers-grid{grid-template-columns:1fr;gap:20px}.orca-speakers-heading{display:block}}
</style>

<main class="orca-event">
    <section class="orca-event-hero">
        <img src="{{ asset('images/article/' . $article->title_image) }}" alt="{{ $article->title }}">
        <div class="container orca-event-hero-inner">
            <div class="orca-event-kicker">ORCA · Events and Dialogues</div>
            <h1 class="orca-event-title">{{ $article->title }}</h1>
            @if($article->subtitle)
                <p class="orca-event-subtitle">{{ $article->subtitle }}</p>
            @endif
            <div class="orca-event-meta">
                <span><i class="fa-regular fa-calendar"></i> Published {{ $article->created_at->format('d F Y') }}</span>
                <span><i class="fa-solid fa-layer-group"></i> {{ $category->category }}</span>
            </div>
        </div>
    </section>

    <section class="orca-event-main">
        <div class="container">
            <div class="orca-event-breadcrumb">
                <a href="{{ url('pages/events') }}">Events</a> / {{ $article->title }}
            </div>

            @if($article->introduction)
                <p class="orca-event-intro">{{ $article->introduction }}</p>
            @endif

            <div class="orca-event-content">{!! $article->content !!}</div>

            @if(isset($eventSpeakers) && $eventSpeakers->isNotEmpty())
                <section class="orca-speakers" aria-labelledby="orca-speakers-title">
                    <div class="orca-speakers-heading">
                        <div>
                            <div class="orca-speakers-kicker">The people behind the conversation</div>
                            <h2 class="orca-speakers-title" id="orca-speakers-title">Speakers</h2>
                        </div>
                    </div>
                    <div class="orca-speakers-grid">
                        @foreach($eventSpeakers as $speaker)
                            <article class="orca-speaker-card">
                                @if($speaker->image)
                                    <img class="orca-speaker-image" src="{{ asset('storage/' . $speaker->image) }}" alt="{{ $speaker->name }}" loading="lazy">
                                @else
                                    <div class="orca-speaker-placeholder" aria-hidden="true">
                                        <i class="fa-regular fa-user"></i>
                                    </div>
                                @endif
                                <div class="orca-speaker-details">
                                    <h3 class="orca-speaker-name">{{ $speaker->name }}</h3>
                                    @if($speaker->designation)
                                        <p class="orca-speaker-designation">{{ $speaker->designation }}</p>
                                    @endif
                                    @if($speaker->organisation)
                                        <p class="orca-speaker-organisation">{{ $speaker->organisation }}</p>
                                    @endif
                                    @if($speaker->biography)
                                        <p class="orca-speaker-bio">{{ $speaker->biography }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
</main>
@endsection
