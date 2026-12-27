@extends('web')
@section('title', 'ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, Organisation for Research on China and Asia, China, research on China, Asia')
@section('meta_description', 'Research and perspectives on China and Asia from the Organisation for Research on China and Asia.')
@section('content')
<meta property="og:image" name="thumbnail" content="{{ asset('images/orcadesign.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Slab:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/homepage-video.css') }}">
@php
    $heroArticle = $featuredArticle ?? $latestCategoryArticles->first();
@endphp

<section class="orca-v2-hero">
    <div class="orca-v2-hero-inner">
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

<section class="orca-v2-cicm-podcast">
    <div class="orca-v2-cp-grid">
        <article class="orca-v2-cp-panel">
            <div class="orca-v2-cp-heading"><h2>CiCM</h2><span></span></div>
            @if($cicmArticle)
                <a class="orca-v2-cicm-feature" href="{{ $cicmArticle->frontend_url }}">
                    <span class="orca-v2-cicm-art"><img src="{{ orcaImage('images/article/' . $cicmArticle->title_image, 'original') }}" alt="{{ $cicmArticle->title }}" loading="lazy"></span>
                    <span class="orca-v2-cp-copy">
                        <small>China-India Centre for Management</small>
                        <strong>{{ $cicmArticle->title }}</strong>
                        @if($cicmArticle->subtitle)<em>{{ $cicmArticle->subtitle }}</em>@endif
                    </span>
                </a>
            @else
                <div class="orca-v2-cicm-art orca-v2-cp-empty">CiCM newsletter</div>
                <p class="orca-v2-cp-empty-copy">Latest updates from the China-India Centre for Management.</p>
            @endif
            <a class="orca-v2-cp-button" href="{{ url('/pages/cicm') }}">Explore CiCM <b>→</b></a>
        </article>
        <article class="orca-v2-cp-panel">
            <div class="orca-v2-cp-heading"><h2>ORCA Files Podcast</h2><span></span></div>
            @if($latestPodcast)
                <div class="orca-v2-podcast-feature">
                    <div class="orca-v2-podcast-cover"><span>ORCA<br>FILES</span></div>
                    <div class="orca-v2-podcast-track"><strong>{{ $latestPodcast->title }}</strong><small>The ORCA China and Asia Files</small></div>
                    <a class="orca-v2-podcast-play" href="{{ $latestPodcast->embed_code }}" target="_blank" rel="noopener" aria-label="Play latest ORCA Files podcast">▶</a>
                </div>
                <small class="orca-v2-cp-label">Latest episode</small>
                <h3 class="orca-v2-cp-episode">{{ $latestPodcast->title }}</h3>
                @if($latestPodcast->description)<p class="orca-v2-cp-description">{{ $latestPodcast->description }}</p>@endif
            @else
                <div class="orca-v2-podcast-feature"><div class="orca-v2-podcast-cover"><span>ORCA<br>FILES</span></div><div class="orca-v2-podcast-track"><strong>ORCA Files Podcast</strong><small>Conversations on China and Asia</small></div></div>
                <p class="orca-v2-cp-description">Listen to conversations on China and Asia in the ORCA Files podcast.</p>
            @endif
            <a class="orca-v2-cp-button" href="{{ url('/orcafiles') }}">Explore all episodes <b>→</b></a>
        </article>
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
    <div class="orca-v2-more-inner">
        <div class="orca-v2-more-heading"><h2>More from ORCA</h2><a href="{{ url('/publications') }}">All publications</a></div>
        <div class="orca-v2-more-grid">
            @forelse($latestPublications->take(4) as $article)
                <article class="orca-v2-more-card">
                    <a class="orca-v2-more-card-link" href="{{ $article->frontend_url }}">
                        <span class="orca-v2-more-card-image"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="{{ $article->title }}" loading="lazy"></span>
                        <span class="orca-v2-more-card-copy">
                            <small>{{ optional($article->articleCategory)->category ?? 'ORCA Publication' }}</small>
                            <strong>{{ $article->title }}</strong>
                            <time>{{ optional($article->created_at)->format('M Y') }}</time>
                        </span>
                    </a>
                </article>
            @empty
                <p class="orca-v2-empty">More ORCA publications will appear here.</p>
            @endforelse
        </div>
    </div>
</section>

@if($secondaryFeaturedArticle)
<section class="orca-v2-spotlight">
        <div class="orca-v2-spotlight-inner">
            <a class="orca-v2-spotlight-image" href="{{ $secondaryFeaturedArticle->frontend_url }}">
                <img src="{{ orcaImage('images/article/' . $secondaryFeaturedArticle->title_image, 'original') }}" alt="{{ $secondaryFeaturedArticle->title }}" loading="lazy">
            </a>
            <div class="orca-v2-spotlight-copy">
                <span>Spotlight: feature of the month</span>
                <h2><a href="{{ $secondaryFeaturedArticle->frontend_url }}">{{ $secondaryFeaturedArticle->title }}</a></h2>
                @if($secondaryFeaturedArticle->subtitle)<p>{{ $secondaryFeaturedArticle->subtitle }}</p>@endif
                <a class="orca-v2-spotlight-button" href="{{ $secondaryFeaturedArticle->frontend_url }}">Read the feature</a>
            </div>
        </div>
    @endif
</section>
<section class="orca-v2-write"><div><span class="orca-v2-eyebrow">Contribute to the conversation</span><h2>Write for ORCA</h2><p>Join us in advancing knowledge and fostering meaningful discussions on China and Asia.</p></div><a href="{{ url('pages/submission') }}">Submission guidelines ↗</a></section>
<div class="orca-v2-top"><a href="#" aria-label="Back to top">↑</a></div>
@endsection
