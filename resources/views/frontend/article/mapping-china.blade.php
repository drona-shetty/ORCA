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
    .shock-header .nav-link {
        color: #000 !important;
    }
    .mc-article{background:#fff;color:#202124;font-family:var(--primary-font,Lato,sans-serif);font-size:15px}
    .mc-article *{box-sizing:border-box}
    .mc-article a{color:inherit}
    .mc-article-hero{background:#f5f5f1;padding:80px 0 35px;border-bottom:1px solid #e6e6e1}
    .mc-article-hero-inner{max-width:1080px;margin:0 auto;padding:0 24px}
    .mc-title-rule{width:34px;height:3px;background:#e31f24;margin:0 0 22px}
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
    .mc-feature-frame{position:relative;}
    .mc-feature-frame img{display:block;width:100%;max-height:calc(100vh - 140px);object-fit:contain;margin:0 auto}
    .mc-feature-actions{position:absolute;right:0px;top:-36px;display:flex;gap:8px}
    .mc-feature-action{display:inline-flex;align-items:center;gap:7px;background:#fff;color:#222!important;padding:10px 13px;text-decoration:none;font-size:11px;font-weight:700;box-shadow:0 2px 12px rgba(0,0,0,.12)}
    .mc-feature-action:hover{background:#e31f24;color:#fff!important}
    .mc-caption{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;padding:12px 2px 0;color:#777;font-size:11px;line-height:1.6}
    .mc-caption strong{color:#444;font-weight:700}
    .mc-content-layout{max-width:1440px;margin:0 auto;padding:48px 24px 76px;display:grid;grid-template-columns:42px minmax(0,1fr) 285px;gap:34px;align-items:start}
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
    .mc-share-sidebar{position:sticky;top:110px;grid-column:1;grid-row:1;align-self:start}
    .mc-share-sidebar .mc-share{display:flex;flex-direction:column;align-items:center;gap:17px}
    .mc-share-sidebar .mc-share a{width:28px;height:28px;display:flex;align-items:center;justify-content:center;text-decoration:none;color:#333;font-size:16px}
    .mc-share-sidebar .mc-share a:hover{color:#e31f24}
    .mc-share-sidebar .mc-share-line{display:block;width:1px;height:38px;background:#333;margin-top:2px}
    .mc-explore-sidebar{position:sticky;top:110px;grid-column:3;grid-row:1;align-self:start;min-width:0;padding:22px;background:#f5f5f1}
    .mc-related-kicker{font-size:10px;color:#e31f24;font-weight:800;letter-spacing:.18em;text-transform:uppercase}
    .mc-related-grid{display:flex;flex-direction:column;gap:18px}
    .mc-related-card{display:grid;grid-template-columns:88px minmax(0,1fr);gap:12px;align-items:start;min-width:0;padding-top:15px;border-top:1px solid #deded8}
    .mc-related-card-image{display:block;width:88px;height:74px;background:#e8e8e3;overflow:hidden}
    .mc-related-card-image img{width:100%;height:100%;object-fit:cover;transition:transform .3s}
    .mc-related-card:hover img{transform:scale(1.04)}
    .mc-related-card-body{min-width:0;padding:0}
    .mc-related-date{font-size:9px;color:#888;text-transform:uppercase;letter-spacing:.06em}
    .mc-related-card h3{font-size:13px;line-height:1.4;margin:6px 0 0;color:#222}
    .mc-related-card h3 a{text-decoration:none}
    .mc-related-card h3 a:hover{color:#e31f24}    
    .mc-author-list {
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #e5e5e0;
    }

    .mc-author-card {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 20px;
    }

    .mc-author-avatar {
        flex: 0 0 90px;
        width: 90px;
        height: 90px;
        display: block;
    }

    .mc-author-avatar img {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
        margin: 0;
    }

    .mc-author-info {
        flex: 1;
        min-width: 0;
    }

    .mc-author-info h5 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.4;
    }

    .mc-author-info h5 a {
        color: #222;
        text-decoration: none;
    }

    .mc-author-info h5 a:hover {
        color: #e31f24;
    }

    .mc-author-info p {
        margin: 0;
        color: #777;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Collapsed author biography */
    .mc-author-bio.is-collapsed {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Read More / Read Less button */
    .mc-bio-toggle {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 7px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #e31f24;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .mc-bio-toggle:hover {
        color: #a9161b;
    }

    .mc-bio-toggle i {
        font-size: 11px;
    }

    @media (max-width: 576px) {
        .mc-author-avatar,
        .mc-author-avatar img {
            width: 70px;
            height: 70px;
        }

        .mc-author-avatar {
            flex-basis: 70px;
        }

        .mc-author-card {
            gap: 14px;
        }
    }
    @media(max-width:1100px){.mc-content-layout{grid-template-columns:34px minmax(0,1fr);gap:28px}.mc-explore-sidebar{position:static;grid-column:2;grid-row:2}.mc-related-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:900px){.mc-content-layout{grid-template-columns:minmax(0,1fr);gap:28px}.mc-share-sidebar{position:static;grid-column:1;grid-row:auto}.mc-share-sidebar .mc-share{flex-direction:row;justify-content:flex-start;gap:16px}.mc-share-sidebar .mc-share-line{width:38px;height:1px;margin:0 0 0 2px}.mc-explore-sidebar{grid-column:1;grid-row:auto}.mc-related-grid{grid-template-columns:1fr}}
    @media(max-width:640px){.mc-article-hero{padding:28px 0 35px}.mc-title-rule{margin-bottom:18px}.mc-article-hero-inner,.mc-feature,.mc-content-layout,.mc-related-inner{padding-left:18px;padding-right:18px}.mc-feature{padding-top:22px}.mc-feature-actions{top:9px;right:9px}.mc-feature-action{padding:8px 10px;font-size:10px}.mc-feature-action span{display:none}.mc-content-layout{padding-top:34px;padding-bottom:48px}.mc-content{font-size:15px}.mc-related{padding:42px 0}.mc-related-grid{grid-template-columns:1fr}.mc-related-card-image{height:205px}.mc-related-heading{align-items:start;flex-direction:column}}
    @media print{.mc-back,.mc-feature-actions,.mc-sidebar,.mc-related{display:none!important}.mc-article-hero{background:#fff;padding:20px 0}.mc-content-layout{display:block;padding:20px 0}.mc-feature{padding:15px 0}}
</style>

<main class="mc-article">
    <header class="mc-article-hero">
        <div class="mc-article-hero-inner">
            <h1 class="mc-article-title">{{ $article->title }}</h1>
            @if($article->subtitle)
                <p class="mc-article-subtitle">{{ $article->subtitle }}</p>
            @endif
            <div class="mc-meta">
                <span class="mc-meta-item"><i class="far fa-calendar"></i>{{ optional($article->created_at)->format('j F Y') }}</span>
                <span class="mc-meta-item"><i class="far fa-folder"></i><a href="{{ url('category/mapping-china') }}">Mapping China</a></span>
            </div>
        </div>
    </header>

    @if($article->title_image)
        <figure class="mc-feature">
            <div class="mc-feature-frame">
                <a href="{{ asset('images/article/' . $article->title_image) }}" target="_blank" rel="noopener" aria-label="Open featured map in full size">
                    <img src="{{ orcaImage('images/article/' . $article->title_image, 'original') }}" alt="{{ $article->image_caption ?: $article->title }}" fetchpriority="high" decoding="async">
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
        <aside class="mc-share-sidebar" aria-label="Share this article">
            <div class="mc-share">
                <a href="https://www.facebook.com/sharer.php?u={{ urlencode(url()->current()) }}" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com/share?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" aria-label="Share on X"><i class="fab fa-twitter"></i></a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <span class="mc-share-line" aria-hidden="true"></span>
            </div>
        </aside>
        <article class="mc-content">
            @if($article->introduction)
                <p class="mc-introduction">{{ $article->introduction }}</p>
            @endif
            <div class="mc-article-body">{!! $article->content !!}</div>
            <p style="font-size:12px;color:#888;margin-top:42px;padding-top:18px;border-top:1px solid #e5e5e0">The views and analysis presented in this publication are those of the author(s).</p>
            @if($tags->isNotEmpty())
                <div class="mc-tags" aria-label="Article tags">
                    @foreach($tags as $tag)
                        <a class="mc-tag" href="{{ url('tag/' . $tag->slug) }}">{{ $tag->tag }}</a>
                    @endforeach
                </div>
            @endif

            @if($authors->isNotEmpty())
                <div class="mc-author-list">
                    @foreach($authors as $author)
                        @if($author->meta)
                            <div class="mc-author-card">
                                <a href="{{ url('author/' . $author->meta->slug) }}"
                                class="mc-author-avatar"
                                rel="author">
                                    <img
                                        src="{{ orcaImage('images/author/' . $author->meta->avatar, 'thumbnail') }}"
                                        alt="{{ $author->name }}"
                                        loading="lazy">
                                </a>

                                <div class="mc-author-info">
                                    <h5>
                                        <a href="{{ url('author/' . $author->meta->slug) }}"
                                        rel="author">
                                            {{ $author->name }}
                                        </a>
                                    </h5>

                                    @php
                                        $authorBioId = 'mc-author-bio-' . $loop->index;
                                    @endphp

                                    <p
                                        id="{{ $authorBioId }}"
                                        class="mc-author-bio is-collapsed"
                                    >{{ strip_tags($author->meta->about ?? '') }}</p>

                                    <button
                                        type="button"
                                        class="mc-bio-toggle"
                                        aria-expanded="false"
                                        aria-controls="{{ $authorBioId }}"
                                    >
                                        <i class="fas fa-plus" aria-hidden="true"></i>
                                        <span>Read More</span>
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

        </article>
        @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
            <aside class="mc-explore-sidebar" aria-label="Continue exploring Mapping China">
                <div class="mc-related-heading">
                    <div class="mc-related-kicker">Continue exploring</div>
                </div>
                <div class="mc-related-grid">
                    @foreach($relatedArticles as $related)
                        <article class="mc-related-card">
                            <a class="mc-related-card-image" href="{{ $related->frontend_url }}">
                                <img src="{{ orcaImage('images/article/' . $related->title_image, 'card') }}" alt="{{ $related->title }}" loading="lazy" decoding="async">
                            </a>
                            <div class="mc-related-card-body">
                                <span class="mc-related-date">{{ optional($related->created_at)->format('j F Y') }}</span>
                                <h3><a href="{{ $related->frontend_url }}">{{ $related->title }}</a></h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </aside>
        @endif

    </section>

</main>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.mc-bio-toggle').forEach(function (button) {

        button.addEventListener('click', function () {

            const bio = document.getElementById(
                button.getAttribute('aria-controls')
            );

            if (!bio) return;

            const expanded =
                button.getAttribute('aria-expanded') === 'true';

            bio.classList.toggle('is-collapsed', expanded);

            button.setAttribute('aria-expanded', String(!expanded));

            const icon = button.querySelector('i');
            const text = button.querySelector('span');

            icon.className = expanded ? 'fas fa-plus' : 'fas fa-minus';
            text.textContent = expanded ? 'Read More' : 'Read Less';

        });

    });

});
</script>
@endsection
