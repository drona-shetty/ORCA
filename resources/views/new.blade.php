@extends('web')
@section('title', 'ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, Organisation for Research on China and Asia, China, research on China, Asia')
@section('meta_description', 'Research and perspectives on China and Asia from the Organisation for Research on China and Asia.')
@section('content')
<meta property="og:image" name="thumbnail" content="{{ asset('images/orcadesign.png') }}">
<link rel="stylesheet" href="{{ asset('css/homepage-video.css') }}">
@php
    $heroArticle = $featuredArticle ?? $latestCategoryArticles->first();
@endphp

<section class="orca-v2-hero">
    <div class="orca-v2-hero-inner">
        <div class="orca-v2-latest-list">
            <span class="orca-v2-kicker">Latest research</span>
            @forelse($latestCategoryArticles as $article)
                <a class="orca-v2-latest-item" href="{{ $article->frontend_url }}">
                    <span class="orca-v2-thumb"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy"></span>
                    <span><strong>{{ $article->title }}</strong><small>{{ optional($article->created_at)->format('M d, Y') }}</small></span>
                </a>
            @empty
                <p class="orca-v2-muted">Latest research and analysis from ORCA.</p>
            @endforelse
        </div>
        <div class="orca-v2-lead">
            @if($heroArticle)
                <a class="orca-v2-lead-image" href="{{ $heroArticle->frontend_url }}"><img src="{{ orcaImage('images/article/' . $heroArticle->title_image, 'original') }}" alt="{{ $heroArticle->title }}"><i></i></a>
                <div class="orca-v2-lead-copy">
                    <span class="orca-v2-kicker">{{ optional($heroArticle->articleCategory)->category ?? 'ORCA Analysis' }}</span>
                    <h1><a href="{{ $heroArticle->frontend_url }}">{{ $heroArticle->title }}</a></h1>
                    @if($heroArticle->subtitle)<p>{{ $heroArticle->subtitle }}</p>@endif
                    <div class="orca-v2-meta"><time>{{ optional($heroArticle->created_at)->format('M d, Y') }}</time>@if($heroArticle->read_time)<span>{{ $heroArticle->read_time }} min read</span>@endif</div>
                </div>
            @else
                <div class="orca-v2-lead-empty"><span>ORCA</span><h1>Research and perspectives on China and Asia</h1></div>
            @endif
        </div>
        <div class="orca-v2-video-stack">
            @forelse($homepageVideos as $video)
                <article class="orca-v2-video-card">
                    <div class="orca-v2-video-frame">
                        @if($video->source_type === 'upload' && $video->video_src)
                            <video controls preload="metadata" poster="{{ $video->thumbnail_src }}"><source src="{{ $video->video_src }}"></video>
                        @elseif($video->video_src)
                            <iframe src="{{ $video->video_src }}" title="{{ $video->title }}" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe>
                        @else
                            <div class="orca-v2-video-placeholder">▶</div>
                        @endif
                    </div>
                    <h3>{{ $video->title }}</h3>
                </article>
            @empty
                <div class="orca-v2-video-empty"><span>ORCA FILMS</span><p>Watch conversations, explainers and perspectives from ORCA.</p><a href="{{ url('/orcafiles') }}">Explore ORCA Files ↗</a></div>
            @endforelse
        </div>
    </div>
</section>

<section class="orca-v2-cicm-strip">
    <strong>CICM · LAST 7 DAYS</strong>
    <div class="orca-v2-strip-track">
        @forelse($latestCicmArticles as $article)
            <a href="{{ $article->frontend_url }}"><time>{{ optional($article->created_at)->format('d M') }}</time>{{ $article->title }}</a>
        @empty
            <span>No new CICM publications in the last seven days.</span>
        @endforelse
    </div>
    <a class="orca-v2-strip-more" href="{{ url('/pages/cicm') }}">All CICM ↗</a>
</section>

<section class="orca-v2-special">
    <div class="orca-v2-section-head"><div><span class="orca-v2-eyebrow">Research collections</span><h2>Special reports</h2><p>In-depth research and special issues on China and Asia.</p></div><a href="{{ url('/category/special-reports') }}">Explore all reports ↗</a></div>
    <div class="orca-v2-report-grid">
        @forelse($carouselArticles as $article)
            <article class="orca-v2-report-card">
                <a class="orca-v2-report-copy" href="{{ $article->frontend_url }}"><span>Special report</span><h3>{{ $article->title }}</h3>@if($article->subtitle)<p>{{ $article->subtitle }}</p>@endif<time>{{ optional($article->created_at)->format('d M Y') }}</time></a>
                <a class="orca-v2-report-image" href="{{ $article->frontend_url }}"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy"></a>
            </article>
        @empty
            <p class="orca-v2-empty">Special reports will appear here.</p>
        @endforelse
    </div>
</section>

<section class="orca-v2-dark-band">
    <div class="orca-v2-dark-grid">
        <div>
            <div class="orca-v2-dark-heading"><h2>CICM</h2><i></i><a href="{{ url('/pages/cicm') }}">Explore CICM ↗</a></div>
            @if($cicmArticle)
                <a class="orca-v2-cicm-story" href="{{ $cicmArticle->frontend_url }}"><img src="{{ orcaImage('images/article/' . $cicmArticle->title_image, 'card') }}" alt="{{ $cicmArticle->title }}" loading="lazy"><span><small>China-India Centre for Management</small><strong>{{ $cicmArticle->title }}</strong><em>{{ optional($cicmArticle->created_at)->format('d M Y') }}</em></span></a>
            @endif
            <div class="orca-v2-cicm-list">@foreach($latestCicmArticles->take(3) as $article)<a href="{{ $article->frontend_url }}"><time>{{ optional($article->created_at)->format('d M') }}</time>{{ $article->title }}</a>@endforeach</div>
        </div>
        <div>
            <div class="orca-v2-dark-heading"><h2>ORCA Files Podcast</h2><i></i><a href="{{ url('/orcafiles') }}">All episodes ↗</a></div>
            @if($latestPodcast)
                <div class="orca-v2-podcast-player"><iframe src="{{ $latestPodcast->embed_code }}" title="{{ $latestPodcast->title }}" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"></iframe></div>
                <small class="orca-v2-podcast-label">Latest episode</small><h3 class="orca-v2-podcast-title">{{ $latestPodcast->title }}</h3>
                @if($latestPodcast->description)<p class="orca-v2-podcast-description">{{ $latestPodcast->description }}</p>@endif
            @else
                <p class="orca-v2-podcast-description">Listen to conversations on China and Asia in the ORCA Files podcast.</p>
            @endif
        </div>
    </div>
</section>

<section class="orca-v2-briefs">
    <div class="orca-v2-section-head"><div><span class="orca-v2-eyebrow">Quick reads · Policy updates</span><h2>Issue Briefs</h2></div><a href="{{ url('/category/issue-briefs') }}">All Issue Briefs ↗</a></div>
    @if($latestIssueBriefs->isNotEmpty())
        @php($briefFeature = $latestIssueBriefs->first())
        <div class="orca-v2-brief-grid">
            <div class="orca-v2-brief-side">@foreach($latestIssueBriefs->slice(1, 2) as $article)<article class="orca-v2-brief-small"><a href="{{ $article->frontend_url }}"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy"></a><div><small>Issue brief</small><h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3><time>{{ optional($article->created_at)->format('d M Y') }}</time></div></article>@endforeach</div>
            <article class="orca-v2-brief-feature"><a href="{{ $briefFeature->frontend_url }}"><img src="{{ orcaImage('images/article/' . $briefFeature->title_image, 'original') }}" alt="{{ $briefFeature->title }}" loading="lazy"></a><div><small>Issue brief</small><h3><a href="{{ $briefFeature->frontend_url }}">{{ $briefFeature->title }}</a></h3>@if($briefFeature->subtitle)<p>{{ $briefFeature->subtitle }}</p>@endif<time>{{ optional($briefFeature->created_at)->format('d M Y') }}</time></div></article>
            <div class="orca-v2-brief-side">@foreach($latestIssueBriefs->slice(3, 2) as $article)<article class="orca-v2-brief-small"><a href="{{ $article->frontend_url }}"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy"></a><div><small>Issue brief</small><h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3><time>{{ optional($article->created_at)->format('d M Y') }}</time></div></article>@endforeach</div>
        </div>
    @else<p class="orca-v2-empty">Issue Briefs will appear here.</p>@endif
</section>

<section class="orca-v2-more">
    <div class="orca-v2-section-head"><div><span class="orca-v2-eyebrow">Discover more</span><h2>More from ORCA</h2></div><a href="{{ url('/publications') }}">All publications ↗</a></div>
    <div class="orca-v2-more-grid">
        @forelse($latestPublications as $article)
            <article class="orca-v2-more-card"><a class="orca-v2-more-image" href="{{ $article->frontend_url }}"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy"></a><div><small>{{ optional($article->articleCategory)->category ?? 'ORCA' }}</small><h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3><time>{{ optional($article->created_at)->format('d M Y') }}</time></div></article>
        @empty<p class="orca-v2-empty">More ORCA publications will appear here.</p>@endforelse
    </div>
</section>

<section class="orca-v2-write"><div><span class="orca-v2-eyebrow">Contribute to the conversation</span><h2>Write for ORCA</h2><p>Join us in advancing knowledge and fostering meaningful discussions on China and Asia.</p></div><a href="{{ url('pages/submission') }}">Submission guidelines ↗</a></section>
<div class="orca-v2-top"><a href="#" aria-label="Back to top">↑</a></div>
@endsection
