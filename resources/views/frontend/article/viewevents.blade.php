@extends('web')

@section('title', $article->title)
@section('meta_keywords', $article->keywords)
@section('meta_description', $article->introduction)
@section('og_image', asset('images/article/' . $article->title_image))

@section('meta')
    {{-- =========================================
        BASIC SEO
    ========================================== --}}
    <meta name="googlebot" content="index, follow">
    <link rel="preload" as="image" href="{{ asset('images/article/' . $article->title_image) }}">

    {{-- =========================================
        OPEN GRAPH / FACEBOOK
    ========================================== --}}

    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="ORCA" />
    <meta property="og:image:secure_url" content="{{ url('images/article/' . $article->title_image) }}" />
    <meta property="og:image:alt" content="{{ $article->title }}" />
    <meta property="article:published_time" content="{{ $article->created_at->toIso8601String() }}" />
    <meta property="article:modified_time" content="{{ $article->updated_at->toIso8601String() }}" />

    @foreach ($authors as $author)
        <meta property="article:author" content="{{ $author->name }}">
    @endforeach

    {{-- SEO: Article Schema (CRITICAL FOR GOOGLE) --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "{{ $article->title }}",
        "description": "{{ $article->introduction }}",
        "image": "{{ asset('images/article/' . $article->title_image) }}",
        "url": "{{ url()->current() }}",
        "datePublished": "{{ $article->created_at->toW3cString() }}",
        "dateModified": "{{ $article->updated_at ? $article->updated_at->toW3cString() : $article->created_at->toW3cString() }}",

        "author": [
            @foreach ($authors as $author)
                <?php $author_meta = App\Models\UserMeta::where('user_id', $author->id)->first(); ?>
                {
                    "@type": "Person",
                    "name": "{{ $author->name }}",
                    "url": "{{ url('author/' . $author_meta->slug) }}"
                }@if(!$loop->last),@endif
            @endforeach
        ],

        "publisher": {
            "@type": "Organization",
            "name": "ORCA",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('images/ORCA Website Banner Logo PNG.png') }}"
            }
        }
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
        .orca-event-layout{display:grid;grid-template-columns:minmax(0,1fr) 310px;gap:56px;align-items:start}
        .orca-event-article{min-width:0}
        .orca-event-content{font-size:16px;line-height:1.85;color:#222;max-width:1000px}
        .orca-event-content img{max-width:100%;height:auto}
        .orca-event-content h2,.orca-event-content h3{margin-top:2em;color:#171717}
        .orca-event-intro{font-size:19px;line-height:1.8;font-weight:500;color:#333;margin-bottom:35px;max-width:1000px}
        .orca-event-breadcrumb{font-size:12px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:20px}
        .orca-event-breadcrumb a{color:#e31f24}
        .orca-speakers{position:sticky;top:110px;border-top:3px solid #e31f24;padding-top:20px}
        .orca-speakers-heading{margin-bottom:22px}
        .orca-speakers-title{font-size:27px;line-height:1.1;font-weight:750;margin:0;color:#171717}
        .orca-speakers-grid{display:flex;flex-direction:column;gap:22px}
        .orca-speaker-card{display:grid;grid-template-columns:76px minmax(0,1fr);gap:14px;align-items:center;min-width:0;padding-bottom:20px;border-bottom:1px solid #d9d9cf}
        .orca-speaker-avatar-link{display:block;width:76px;height:76px;border-radius:50%;overflow:hidden;flex-shrink:0}
        .orca-speaker-image,.orca-speaker-placeholder{width:76px;height:76px;border-radius:50%;object-fit:cover;display:flex;align-items:center;justify-content:center;background:#e8e8e0;color:#777;font-size:27px}
        .orca-speaker-details{min-width:0}
        .orca-speaker-name{font-size:16px;line-height:1.3;font-weight:750;margin:0 0 6px;color:#171717}
        .orca-speaker-name a{color:inherit;text-decoration:none;transition:color .2s ease}
        .orca-speaker-name a:hover{color:#e31f24}
        .orca-speaker-bio{font-size:12px;line-height:1.6;color:#555;margin:8px 0 0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
        @media(max-width:991px){.orca-event-layout{grid-template-columns:minmax(0,1fr) 270px;gap:32px}}
        @media(max-width:767px){.orca-event-hero{min-height:450px}.orca-event-layout{grid-template-columns:1fr;gap:48px}.orca-speakers{position:static;border-top:1px solid #d9d9cf;padding-top:28px}.orca-speakers-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.orca-speaker-card{grid-template-columns:64px minmax(0,1fr);gap:11px}.orca-speaker-avatar-link,.orca-speaker-image,.orca-speaker-placeholder{width:64px;height:64px}}
        @media(max-width:575px){.orca-event-hero{min-height:420px}.orca-event-hero-inner{padding:80px 0 48px}.orca-event-main{padding:45px 0 60px}.orca-speakers-grid{grid-template-columns:1fr;gap:16px}}
    </style>

    <main class="orca-event">
        <section class="orca-event-hero">
            <img src="{{ asset('images/article/' . $article->title_image) }}" alt="{{ $article->title }}">
            <div class="container orca-event-hero-inner">
                <h1 class="orca-event-title">{{ $article->title }}</h1>
                @if($article->subtitle)
                    <p class="orca-event-subtitle">{{ $article->subtitle }}</p>
                @endif
                <div class="orca-event-meta">
                    <span><i class="fa-regular fa-calendar"></i>{{ $article->created_at->format('d F Y') }}</span>
                    <span><i class="fa-solid fa-layer-group"></i> {{ $category->category }}</span>
                </div>
            </div>
        </section>

        <section class="orca-event-main">
            <div class="container">
                <div class="orca-event-layout">
                    <article class="orca-event-article">
                        @if($article->introduction)
                            <p class="orca-event-intro">{{ $article->introduction }}</p>
                        @endif
                        <div class="orca-event-content">{!! $article->content !!}</div>
                    </article>

                    @if(isset($speakers) && $speakers->isNotEmpty())
                        <aside class="orca-speakers" aria-labelledby="orca-speakers-title">
                            <div class="orca-speakers-heading">
                                <h2 class="orca-speakers-title" id="orca-speakers-title">Participants</h2>
                            </div>
                            <div class="orca-speakers-grid">
                                @foreach($speakers as $speaker)
                                    @php
                                        $speakerProfileUrl = url('author/' . ($speaker->meta->slug ?? ''));
                                    @endphp
                                    <article class="orca-speaker-card">
                                        <a href="{{ $speakerProfileUrl }}" class="orca-speaker-avatar-link" aria-label="View {{ $speaker->name }}'s profile">
                                            @if($speaker->meta && $speaker->meta->avatar)
                                                <img class="orca-speaker-image" src="{{ asset('images/author/' . $speaker->meta->avatar) }}" alt="{{ $speaker->name }}" loading="lazy">
                                            @else
                                                <span class="orca-speaker-placeholder" aria-hidden="true">
                                                    <i class="fa-regular fa-user"></i>
                                                </span>
                                            @endif
                                        </a>
                                        <div class="orca-speaker-details">
                                            <h3 class="orca-speaker-name"><a href="{{ $speakerProfileUrl }}">{{ $speaker->name }}</a></h3>
                                            @if($speaker->meta && $speaker->meta->about)
                                                <p class="orca-speaker-bio">{{ $speaker->meta->about }}</p>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </aside>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection

@php
    App\Models\Article::where('id', $article->id)->update(['views' => $article->views + 1]);
@endphp
