@extends('web')

@section('title', $article->title . ' | Mapping China | ORCA')
@section('meta_keywords', trim(($article->keywords ?? '') . ', Mapping China, China maps, ORCA'))
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->introduction ?: $article->subtitle ?: $article->title), 160))

@section('meta')
    <meta name="author" content="{{ $authors->pluck('name')->implode(', ') ?: 'ORCA' }}">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="ORCA">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $article->title }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($article->introduction ?: $article->subtitle), 200) }}">
    @if($article->title_image)
        <meta property="og:image" content="{{ url('images/article/' . $article->title_image) }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ url('images/article/' . $article->title_image) }}">
    @endif
    <meta property="article:published_time" content="{{ optional($article->created_at)->toIso8601String() }}">
    @foreach($authors as $author)
        <meta property="article:author" content="{{ $author->name }}">
    @endforeach
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article->title,
            'description' => \Illuminate\Support\Str::limit(strip_tags($article->introduction ?: $article->subtitle), 200),
            'image' => $article->title_image ? [url('images/article/' . $article->title_image)] : [],
            'datePublished' => optional($article->created_at)->toIso8601String(),
            'dateModified' => optional($article->updated_at)->toIso8601String(),
            'articleSection' => 'Mapping China',
            'author' => $authors->map(function ($author) {
                return ['@type' => 'Person', 'name' => $author->name];
            })->values()->all(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'ORCA',
                'url' => url('/'),
                'logo' => ['@type' => 'ImageObject', 'url' => asset('images/ORCA Website Banner Logo PNG.png')]
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
<style>
    .mc-article{background:#fff;color:#202124;font-family:var(--primary-font,Lato,sans-serif);font-size:15px}
    .mc-article *{box-sizing:border-box}
    .mc-article a{color:inherit}
    .mc-article-hero{background:#f5f5f1;padding:42px 0 52px;border-bottom:1px solid #e6e6e1}
    .mc-article-hero-inner{max-width:1080px;margin:0 auto;padding:0 24px}
    .mc-back{display:inline-flex;align-items:center;gap:9px;color:#555!important;text-decoration:none;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:42px}
    .mc-back:before{content:"←";font-size:17px;color:#e31f24}
    .mc-label{display:flex;align-items:center;gap:10px;color:#e31f24;font-size:11px;font-weight:800;letter-spacing:.19em;text-transform:uppercase;margin-bottom:18px}
    .mc-label:before{content:"";width:28px;height:2px;background:#e31f24}
    .mc-article-title{max-width:940px;margin:0 0 18px;color:#151515;font-family:var(--secondary-font,"Proxima Nova",sans-serif);font-size:clamp(34px,5vw,62px);font-weight:750;letter-spacing:-.035em;line-height:1.04}
    .mc-article-subtitle{max-width:850px;margin:0;color:#5d6064;font-size:clamp(16px,1.7vw,20px);line-height:1.65}
    .mc-meta{display:flex;align-items:center;flex-wrap:wrap;gap:10px 22px;margin-top:27px;color:#666;font-size:12px}
    .mc-meta-item{display:inline-flex;align-items:center;gap:7px}
    .mc-meta-item i{color:#e31f24}
    .mc-meta a{text-decoration:none}
    .mc-meta a:hover{color:#e31f24}
    .mc-tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:22px}
    .mc-tag{display:inline-block;padding:7px 11px;border:1px solid #deded8;color:#555!important;text-decoration:none;font-size:10px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
    .mc-tag:hover{border-color:#e31f24;color:#e31f24!important}
    .mc-feature{max-width:1180px;margin:0 auto;padding:38px 24px 0}
    .mc-feature-frame{position:relative;background:#f0f0ed;border:1px solid #e5e5df}
    .mc-feature-frame img{display:block;width:100%;max-height:760px;object-fit:contain;margin:0 auto}
    .mc-feature-actions{position:absolute;right:16px;top:16px;display:flex;gap:8px}
    .mc-feature-action{display:inline-flex;align-items:center;gap:7px;background:#fff;color:#222!important;padding:10px 13px;text-decoration:none;font-size:11px;font-weight:700;box-shadow:0 2px 12px rgba(0,0,0,.12)}
    .mc-feature-action:hover{background:#e31f24;color:#fff!important}
    .mc-caption{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;padding:12px 2px 0;color:#777;font-size:11px;line-height:1.6}
    .mc-caption strong{color:#444;font-weight:700}
    .mc-content-layout{max-width:1180px;margin:0 auto;padding:48px 24px 76px;display:grid;grid-template-columns:minmax(0,760px) 230px;gap:70px;align-items:start}
    .mc-content{min-width:0;color:#282828;font-size:16px;line-height:1.9}
    .mc-introduction{font-size:18px;line-height:1.8;color:#424242;margin:0 0 34px;padding-left:20px;border-left:3px solid #e31f24}
    .mc-content p{margin:0 0 22px;color:#333;line-height:1.9}
    .mc-content h2{font-family:var(--secondary-font,"Proxima Nova",sans-serif);font-size:clamp(25px,3vw,34px);line-height:1.2;color:#171717;margin:48px 0 18px;font-weight:700}
    .mc-content h3{font-family:var(--secondary-font,"Proxima Nova",sans-serif);font-size:23px;line-height:1.3;color:#202020;margin:34px 0 14px;font-weight:700}
    .mc-content h4{font-size:18px;color:#222;margin:28px 0 12px;font-weight:700}
    .mc-content a{color:#c91d23;text-decoration:underline;text-underline-offset:3px}
    .mc-content ul,.mc-content ol{padding-left:24px;margin:0 0 24px}
    .mc-content li{padding-left:4px;margin-bottom:8px;line-height:1.8}
    .mc-content blockquote{margin:30px 0;padding:18px 24px;border-left:3px solid #e31f24;background:#f7f7f4;color:#4b4b4b}
    .mc-content img{max-width:100%;height:auto;display:block;margin:28px auto}
    .mc-content figure{margin:34px 0}
    .mc-content figcaption{font-size:12px;line-height:1.6;color:#777;text-align:center;margin-top:10px}
    .mc-content table{width:100%;border-collapse:collapse;margin:26px 0;font-size:14px}
    .mc-content th,.mc-content td{padding:10px 12px;border:1px solid #deded8;text-align:left}
    .mc-content th{background:#f3f3ef;font-weight:700}
    .mc-content .table-scroll{overflow-x:auto;width:100%}
    .mc-sidebar{position:sticky;top:110px}
    .mc-sidebar-block{padding:18px 0;border-top:2px solid #e31f24;margin-bottom:26px}
    .mc-sidebar-title{font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#777;margin:0 0 14px}
    .mc-share{display:flex;gap:9px}
    .mc-share a{width:34px;height:34px;border:1px solid #deded8;display:flex;align-items:center;justify-content:center;text-decoration:none;color:#444}
    .mc-share a:hover{background:#e31f24;border-color:#e31f24;color:#fff}
    .mc-author{display:flex;gap:12px;align-items:center;margin-bottom:15px}
    .mc-author img{width:48px;height:48px;object-fit:cover;border-radius:50%;background:#eee}
    .mc-author-name{font-size:13px;font-weight:700;margin:0 0 3px}
    .mc-author-name a{text-decoration:none}
    .mc-author-role{font-size:11px;color:#888;margin:0;line-height:1.5}
    .mc-related{background:#f5f5f1;padding:58px 0}
    .mc-related-inner{max-width:1180px;margin:0 auto;padding:0 24px}
    .mc-related-heading{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:25px}
    .mc-related-kicker{font-size:10px;color:#e31f24;font-weight:800;letter-spacing:.18em;text-transform:uppercase}
    .mc-related-heading h2{font-family:var(--secondary-font,"Proxima Nova",sans-serif);font-size:30px;line-height:1.2;margin:8px 0 0;color:#171717}
    .mc-related-heading>a{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#e31f24;text-decoration:none}
    .mc-related-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
    .mc-related-card{background:#fff;min-width:0}
    .mc-related-card-image{display:block;height:175px;background:#e8e8e3;overflow:hidden}
    .mc-related-card-image img{width:100%;height:100%;object-fit:cover;transition:transform .3s}
    .mc-related-card:hover img{transform:scale(1.04)}
    .mc-related-card-body{padding:17px}
    .mc-related-date{font-size:10px;color:#888;text-transform:uppercase;letter-spacing:.08em}
    .mc-related-card h3{font-size:16px;line-height:1.4;margin:9px 0 0;color:#222}
    .mc-related-card h3 a{text-decoration:none}
    .mc-related-card h3 a:hover{color:#e31f24}
    @media(max-width:900px){.mc-content-layout{grid-template-columns:minmax(0,1fr);gap:28px}.mc-sidebar{position:static;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}.mc-sidebar-block{margin:0}}
    @media(max-width:640px){.mc-article-hero{padding:28px 0 35px}.mc-back{margin-bottom:30px}.mc-article-hero-inner,.mc-feature,.mc-content-layout,.mc-related-inner{padding-left:18px;padding-right:18px}.mc-feature{padding-top:22px}.mc-feature-actions{top:9px;right:9px}.mc-feature-action{padding:8px 10px;font-size:10px}.mc-feature-action span{display:none}.mc-content-layout{padding-top:34px;padding-bottom:48px}.mc-content{font-size:15px}.mc-sidebar{grid-template-columns:1fr}.mc-related{padding:42px 0}.mc-related-grid{grid-template-columns:1fr}.mc-related-card-image{height:205px}.mc-related-heading{align-items:start;flex-direction:column}}
    @media print{.mc-back,.mc-feature-actions,.mc-sidebar,.mc-related{display:none!important}.mc-article-hero{background:#fff;padding:20px 0}.mc-content-layout{display:block;padding:20px 0}.mc-feature{padding:15px 0}}
</style>

<main class="mc-article">
    <header class="mc-article-hero">
        <div class="mc-article-hero-inner">
            <a class="mc-back" href="{{ url('category/mapping-china') }}">Back to Mapping China</a>
            <div class="mc-label">Mapping China · ORCA Research</div>
            <h1 class="mc-article-title">{{ $article->title }}</h1>
            @if($article->subtitle)
                <p class="mc-article-subtitle">{{ $article->subtitle }}</p>
            @endif
            <div class="mc-meta">
                @foreach($authors as $author)
                    <span class="mc-meta-item"><i class="fas fa-user"></i>
                        @if($author->meta && $author->meta->slug)
                            <a href="{{ url('author/' . $author->meta->slug) }}">{{ $author->name }}</a>
                        @else
                            {{ $author->name }}
                        @endif
                    </span>
                @endforeach
                <span class="mc-meta-item"><i class="far fa-calendar"></i>{{ optional($article->created_at)->format('j F Y') }}</span>
                <span class="mc-meta-item"><i class="far fa-folder"></i><a href="{{ url('category/mapping-china') }}">Mapping China</a></span>
            </div>
            @if($tags->isNotEmpty())
                <div class="mc-tags">
                    @foreach($tags as $tag)
                        <a class="mc-tag" href="{{ url('tag/' . $tag->slug) }}">{{ $tag->tag }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </header>

    @if($article->title_image)
        <figure class="mc-feature">
            <div class="mc-feature-frame">
                <a href="{{ asset('images/article/' . $article->title_image) }}" target="_blank" rel="noopener" aria-label="Open featured map in full size">
                    <img src="{{ asset('images/article/' . $article->title_image) }}" alt="{{ $article->image_caption ?: $article->title }}" fetchpriority="high" decoding="async">
                </a>
                <div class="mc-feature-actions">
                    <a class="mc-feature-action" href="{{ asset('images/article/' . $article->title_image) }}" target="_blank" rel="noopener"><i class="fas fa-expand-alt"></i><span>Enlarge</span></a>
                    <a class="mc-feature-action" href="{{ asset('images/article/' . $article->title_image) }}" download="{{ $article->title_image }}"><i class="fas fa-download"></i><span>Download</span></a>
                </div>
            </div>
            @if($article->image_caption)
                <figcaption class="mc-caption"><strong>{{ $article->image_caption }}</strong><span>© ORCA · Mapping China</span></figcaption>
            @else
                <figcaption class="mc-caption"><strong>{{ $article->title }}</strong><span>© ORCA · Mapping China</span></figcaption>
            @endif
        </figure>
    @endif

    <section class="mc-content-layout">
        <article class="mc-content">
            @if($article->introduction)
                <p class="mc-introduction">{{ $article->introduction }}</p>
            @endif
            <div class="mc-article-body">{!! $article->content !!}</div>
            <p style="font-size:12px;color:#888;margin-top:42px;padding-top:18px;border-top:1px solid #e5e5e0">The views and analysis presented in this publication are those of the author(s).</p>
        </article>

        <aside class="mc-sidebar">
            <div class="mc-sidebar-block">
                <h2 class="mc-sidebar-title">Share this map</h2>
                <div class="mc-share">
                    <a href="https://www.facebook.com/sharer.php?u={{ urlencode(url()->current()) }}" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" aria-label="Share on X"><i class="fab fa-x-twitter"></i></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' ' . url()->current()) }}" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            @if($authors->isNotEmpty())
                <div class="mc-sidebar-block">
                    <h2 class="mc-sidebar-title">Contributors</h2>
                    @foreach($authors as $author)
                        <div class="mc-author">
                            <img src="{{ asset('images/author/' . optional($author->meta)->avatar) }}" alt="{{ $author->name }}" loading="lazy">
                            <div>
                                <p class="mc-author-name">
                                    @if($author->meta && $author->meta->slug)
                                        <a href="{{ url('author/' . $author->meta->slug) }}">{{ $author->name }}</a>
                                    @else
                                        {{ $author->name }}
                                    @endif
                                </p>
                                <p class="mc-author-role">ORCA contributor</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </aside>
    </section>

    @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
        <section class="mc-related">
            <div class="mc-related-inner">
                <div class="mc-related-heading">
                    <div><div class="mc-related-kicker">Continue exploring</div><h2>More from Mapping China</h2></div>
                    <a href="{{ url('category/mapping-china') }}">View all maps →</a>
                </div>
                <div class="mc-related-grid">
                    @foreach($relatedArticles as $related)
                        <article class="mc-related-card">
                            <a class="mc-related-card-image" href="{{ url('article/' . $related->slug . '/' . $related->id) }}">
                                <x-webp-image src="images/article/{!! $related->title_image !!}" alt="{{ $related->title }}" loading="lazy" />
                            </a>
                            <div class="mc-related-card-body">
                                <span class="mc-related-date">{{ optional($related->created_at)->format('j F Y') }}</span>
                                <h3><a href="{{ url('article/' . $related->slug . '/' . $related->id) }}">{{ $related->title }}</a></h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</main>
@endsection
