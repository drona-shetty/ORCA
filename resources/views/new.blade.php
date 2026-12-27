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

<section class="orca-v2-cicm-strip" aria-label="Latest seven CiCM publications">
    <strong>LATEST 7 · CICM</strong>
    @if($latestCicmArticles->isNotEmpty())
        <div class="orca-v2-strip-viewport">
            <div class="orca-v2-strip-track">
                @foreach($latestCicmArticles as $article)
                    <a href="{{ $article->frontend_url }}"><time>{{ optional($article->created_at)->format('d M') }}</time>{{ $article->title }}</a>
                @endforeach
                @foreach($latestCicmArticles as $article)
                    <a href="{{ $article->frontend_url }}" tabindex="-1" aria-hidden="true"><time>{{ optional($article->created_at)->format('d M') }}</time>{{ $article->title }}</a>
                @endforeach
            </div>
        </div>
    @else
        <div class="orca-v2-strip-viewport"><span>No CiCM publications available.</span></div>
    @endif
    <a class="orca-v2-strip-more" href="{{ url('/pages/cicm') }}">All CICM ↗</a>
</section>

<section class="orca-v2-special">
    <div class="orca-v2-section-head"><div><span class="orca-v2-eyebrow">Research collections</span><h2>Special reports</h2><p>In-depth research and special issues on China and Asia.</p></div><a href="{{ url('/category/special-reports') }}">Explore all reports ↗</a></div>
    <div class="orca-v2-report-carousel" data-orca-report-carousel>
        <button class="orca-v2-report-nav is-prev" type="button" aria-label="Previous special report">‹</button>
        <div class="orca-v2-report-viewport">
            <div class="orca-v2-report-track">
                @forelse($carouselArticles as $article)
                    <article class="orca-v2-report-slide">
                        <a class="orca-v2-report-poster" href="{{ $article->frontend_url }}">
                            <img src="{{ orcaImage('images/article/' . $article->title_image, 'original') }}" alt="{{ $article->title }}" loading="lazy">
                            <span class="orca-v2-report-overlay">
                                <small>Special report</small>
                                <strong>{{ $article->title }}</strong>
                                @if($article->subtitle)<em>{{ $article->subtitle }}</em>@endif
                                <span class="orca-v2-report-open">Explore report <b>↗</b></span>
                            </span>
                        </a>
                    </article>
                @empty
                    <p class="orca-v2-empty">Special reports will appear here.</p>
                @endforelse
            </div>
        </div>
        <button class="orca-v2-report-nav is-next" type="button" aria-label="Next special report">›</button>
        <div class="orca-v2-report-pagination" aria-label="Special report slider pagination"></div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-orca-report-carousel]').forEach(function (carousel) {
        const viewport = carousel.querySelector('.orca-v2-report-viewport');
        const track = carousel.querySelector('.orca-v2-report-track');
        if (!viewport || !track) return;
        const originals = Array.from(track.children).filter(el => el.classList.contains('orca-v2-report-slide'));
        if (!originals.length) return;
        if (originals.length === 1) {
            originals[0].classList.add('is-active');
            return;
        }
        const firstClone = originals[0].cloneNode(true);
        const lastClone = originals[originals.length - 1].cloneNode(true);
        firstClone.setAttribute('aria-hidden', 'true');
        lastClone.setAttribute('aria-hidden', 'true');
        track.insertBefore(lastClone, originals[0]);
        track.appendChild(firstClone);
        let slides = Array.from(track.querySelectorAll('.orca-v2-report-slide'));
        let index = 1;
        let timer = null;
        let moving = false;
        const dots = carousel.querySelector('.orca-v2-report-pagination');
        originals.forEach(function (_, i) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Go to special report ' + (i + 1));
            dot.addEventListener('click', function () { go(i + 1); restart(); });
            dots.appendChild(dot);
        });
        function paint(animate) {
            const active = slides[index];
            if (!active) return;
            track.style.transition = animate ? 'transform .7s cubic-bezier(.22,.7,.25,1)' : 'none';
            const offset = viewport.clientWidth / 2 - (active.offsetLeft + active.offsetWidth / 2);
            track.style.transform = 'translate3d(' + offset + 'px,0,0)';
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === index);
                slide.classList.toggle('is-near', Math.abs(i-index) === 1);
            });
            Array.from(dots.children).forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === ((index - 1 + originals.length) % originals.length));
            });
        }
        function go(next) {
            if (moving) return;
            moving = true;
            index = next;
            paint(true);
        }
        function restart() {
            window.clearInterval(timer);
            timer = window.setInterval(function () { go(index + 1); }, 5200);
        }
        carousel.querySelector('.is-prev').addEventListener('click', function () { go(index - 1); restart(); });
        carousel.querySelector('.is-next').addEventListener('click', function () { go(index + 1); restart(); });
        track.addEventListener('transitionend', function () {
            if (index === slides.length - 1) index = 1;
            else if (index === 0) index = slides.length - 2;
            paint(false);
            moving = false;
        });
        carousel.addEventListener('mouseenter', function () { window.clearInterval(timer); });
        carousel.addEventListener('mouseleave', restart);
        carousel.addEventListener('focusin', function () { window.clearInterval(timer); });
        carousel.addEventListener('focusout', restart);
        window.addEventListener('resize', function () { paint(false); });
        paint(false);
        restart();
    });
});
</script>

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
