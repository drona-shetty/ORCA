@extends('web')
@section('title', 'ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, Organisation for Research on China and Asia, China, research on China, Asia')
@section('meta_description', 'Research and perspectives on China and Asia from the Organisation for Research on China and Asia.')
@section('content')
<meta property="og:image" name="thumbnail" content="{{ asset('images/orcadesign.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Slab:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/homepage.css') }}">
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
                    <div class="orca-v2-meta">@if($heroArticle->authors && $heroArticle->authors->isNotEmpty())<span class="orca-v2-author">{{ $heroArticle->authors->pluck('name')->filter()->implode(', ') }}</span><span class="orca-v2-meta-separator">·</span>@endif<time>{{ optional($heroArticle->created_at)->format('M d, Y') }}</time></div>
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
                    <span><strong>{{ $article->title }}</strong><small><time>{{ optional($article->created_at)->format('M d, Y') }}</time>@if($article->authors && $article->authors->isNotEmpty())<span class="orca-v2-author">{{ $article->authors->pluck('name')->filter()->implode(', ') }}</span>@endif</small></span>
                </a>
            @empty
                <p class="orca-v2-muted">Latest research and analysis from ORCA.</p>
            @endforelse
        </div>
        <div class="orca-v2-video-stack">
            @for($videoSlot = 0; $videoSlot < 2; $videoSlot++)
                @php
                    $video = $homepageVideos[$videoSlot] ?? null;
                    $hasConfiguredVideo = $video && !empty($video->video_src);
                    $demoVideoUrl = 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4';
                    $displayVideoTitle = $hasConfiguredVideo ? $video->title : 'ORCA video preview';
                    $displayVideoUrl = $hasConfiguredVideo ? $video->video_src : $demoVideoUrl;
                    $isUpload = !$hasConfiguredVideo || $video->source_type === 'upload';
                @endphp
                <article class="orca-v2-video-card {{ !$hasConfiguredVideo ? 'orca-v2-video-demo' : '' }}">
                    <div class="orca-v2-video-frame" data-orca-video-frame>
                        @if($isUpload)
                            <video playsinline preload="none" poster="{{ $hasConfiguredVideo ? $video->thumbnail_src : '' }}">
                                <source src="{{ $displayVideoUrl }}" type="video/mp4">
                            </video>
                            <button class="orca-v2-video-play" type="button" aria-label="Play {{ $displayVideoTitle }}"><span>▶</span></button>
                        @else
                            <iframe src="{{ $displayVideoUrl }}" title="{{ $displayVideoTitle }}" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe>
                        @endif
                    </div>
                    <h3>{{ $displayVideoTitle }}</h3>
                    <p class="orca-v2-video-meta">Watch{{ $video->duration ?? ($videoSlot === 0 ? ', 4 min' : ', 6 min') }}</p>
                </article>
            @endfor
        </div>
    </div>
</section>

@if(isset($latestCicmArticles) && $latestCicmArticles->isNotEmpty())
<section class="orca-v2-cicm-strip" aria-label="Latest seven CiCM publications">
    <div class="orca-v2-cicm-strip-inner">
        <div class="orca-v2-strip-label">Explore Our Works On</div>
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
    </div>
</section>
@endif

@if(isset($carouselArticles) && $carouselArticles->isNotEmpty())
<section class="orca-v2-special">
    <div class="orca-v2-section-head">
        <div>
            <h2>Special <span class="orca-v2-heading-accent">Reports</span></h2>
            <p class="orca-v2-section-subtitle">In-depth research reports, conference proceedings and edited special issues on China and Asia.</p>
        </div>
    </div>
    <div class="orca-v2-report-carousel" data-orca-report-carousel>
        <button class="orca-v2-report-nav is-prev" type="button" aria-label="Previous report">‹</button>
        <div class="orca-v2-report-viewport">
            <div class="orca-v2-report-track">
                @foreach($carouselArticles as $article)
                    <div class="orca-v2-report-slide">
                        <a class="orca-v2-report-poster" href="{{ $article->frontend_url }}">
                            <span class="orca-v2-report-info">
                                <small>{{ optional($article->articleCategory)->category ?? 'Special Report' }}</small>
                                <strong>{{ $article->title }}</strong>
                                @if($article->subtitle)<em>{{ $article->subtitle }}</em>@endif
                                <time>{{ optional($article->created_at)->format('d M Y') }}</time>
                            </span>
                            <span class="orca-v2-report-image"><img src="{{ orcaImage('images/article/' . $article->title_image, 'original') }}" alt="{{ $article->title }}" loading="lazy"></span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        <button class="orca-v2-report-nav is-next" type="button" aria-label="Next report">›</button>
        <div class="orca-v2-report-pagination" aria-label="Choose a report"></div>
    </div>
</section>
@endif

<section class="orca-v2-cicm-podcast">
    <div class="orca-v2-cp-grid">
        <article class="orca-v2-cp-panel">
            <div class="orca-v2-cp-heading"><h2>Conversation In Chinese Media (CiCM)</h2><span></span></div>
            @if($cicmArticle)
                <div class="orca-v2-cicm-feature">
                    <a class="orca-v2-cicm-art" href="{{ $cicmArticle->frontend_url }}"><img src="{{ orcaImage('images/article/' . $cicmArticle->title_image, 'original') }}" alt="{{ $cicmArticle->title }}" loading="lazy"></a>
                    <div class="orca-v2-cp-copy">
                        <strong><a href="{{ $cicmArticle->frontend_url }}">{{ $cicmArticle->title }}</a></strong>
                        @if($cicmArticle->subtitle)
                            <div class="orca-v2-description-toggle">
                                <p>{{ $cicmArticle->subtitle }}</p>
                                <a href="{{ $cicmArticle->frontend_url }}">Read more</a>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="orca-v2-cicm-art orca-v2-cp-empty">CiCM newsletter</div>
                <p class="orca-v2-cp-empty-copy">Latest updates from the China-India Centre for Management.</p>
            @endif
            <a class="orca-v2-cp-button" href="{{ url('/pages/cicm') }}">Explore CiCM <b>→</b></a>
        </article>
        <article class="orca-v2-cp-panel">
            <div class="orca-v2-cp-heading"><h2>The ORCA China & Asia Files</h2><span></span></div>
            @if($latestPodcast)
                <div class="orca-v2-podcast-embed">
                    <iframe
                        src="{{ $latestPodcast->embed_code }}"
                        title="{{ $latestPodcast->title }}"
                        width="100%"
                        height="170"
                        style="border:0; border-radius:12px;"
                        loading="lazy"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
                <h3 class="orca-v2-cp-episode">{{ $latestPodcast->title }}</h3>
                @if($latestPodcast->description)
                    <div class="orca-v2-description-toggle orca-v2-podcast-description">
                        <p class="orca-v2-cp-description">{{ $latestPodcast->description }}</p>
                        <a href="{{ url('pages/orcafiles') }}">Read more</a>
                    </div>
                @endif
            @else
                <div class="orca-v2-podcast-feature"><div class="orca-v2-podcast-cover"><span>ORCA<br>FILES</span></div><div class="orca-v2-podcast-track"><strong>ORCA Files Podcast</strong><small>Conversations on China and Asia</small></div></div>
                <div class="orca-v2-description-toggle orca-v2-podcast-description">
                    <p class="orca-v2-cp-description">Listen to conversations on China and Asia in the ORCA Files podcast.</p>
                    <a href="{{ url('pages/orcafiles') }}">Read more</a>
                </div>
            @endif
            <a class="orca-v2-cp-button" href="{{ url('pages/orcafiles') }}">Explore all episodes <b>→</b></a>
        </article>
    </div>
</section>

<section class="orca-v2-briefs">
    <div class="orca-v2-section-head">
        <div>
            <h2>Issue <span class="orca-v2-heading-accent">Briefs</span></h2>
            <p class="orca-v2-section-subtitle">In-depth analysis examining the significance, scope and implications of key issues across Asia.</p>
        </div>
        <a href="{{ url('/category/issue-briefs') }}">All Issue Briefs ↗</a>
    </div>
    @if($latestIssueBriefs->isNotEmpty())
        <div class="orca-v2-brief-grid">
            @foreach($latestIssueBriefs->take(5) as $article)
                <article class="orca-v2-brief-card {{ $loop->index === 2 ? 'is-featured' : '' }}">
                    <a class="orca-v2-brief-card-image" href="{{ $article->frontend_url }}">
                        <img src="{{ orcaImage('images/article/' . $article->title_image, $loop->index === 2 ? 'original' : 'card') }}" alt="{{ $article->title }}" loading="lazy">
                    </a>
                    <div class="orca-v2-brief-card-copy">
                        <small>Issue brief</small>
                        <h3><a href="{{ $article->frontend_url }}">{{ $article->title }}</a></h3>
                        @if($loop->index === 2 && $article->subtitle)<p>{{ $article->subtitle }}</p>@endif
                        <div class="orca-v2-brief-meta">
                            <time>{{ optional($article->created_at)->format('d M Y') }}</time>
                            @if($article->authors && $article->authors->isNotEmpty())
                                <span class="orca-v2-brief-author">{{ $article->authors->pluck('name')->filter()->implode(', ') }}</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else<p class="orca-v2-empty">Issue Briefs will appear here.</p>@endif
</section>

<section class="orca-v2-more">
    <div class="orca-v2-more-inner">
        <div class="orca-v2-more-heading">
            <h2>More from <span class="orca-v2-heading-accent">ORCA</span></h2>
        </div>
        <div class="orca-v2-more-grid">
            @forelse($latestPublications->take(4) as $article)
                <article class="orca-v2-more-card more-card-{{ $loop->index + 1 }}">
                    <a class="orca-v2-more-card-link" href="{{ $article->frontend_url }}">
                        @if($loop->index === 0)
                            <span class="orca-v2-more-artwork orca-v2-more-report-art">
                                <span class="orca-v2-report-cover"><small>ORCA Report</small><strong>{{ $article->title }}</strong></span>
                            </span>
                        @elseif($loop->index === 1)
                            <span class="orca-v2-more-artwork orca-v2-more-special-art">
                                <strong>SPECIAL ISSUE</strong>
                                <span>{{ $article->title }}</span>
                            </span>
                        @elseif($loop->index === 2)
                            <span class="orca-v2-more-artwork orca-v2-more-quote-art"><b>“</b><small>{{ optional($article->articleCategory)->category ?? 'Commentary' }}</small><strong>{{ $article->title }}</strong></span>
                        @else
                            <span class="orca-v2-more-artwork orca-v2-more-infographic-art"><img src="{{ orcaImage('images/article/' . $article->title_image, 'card') }}" alt="" loading="lazy"><small>{{ optional($article->articleCategory)->category ?? 'Infographic' }}</small><strong>{{ $article->title }}</strong></span>
                        @endif
                        <span class="orca-v2-more-card-meta">{{ optional($article->created_at)->format('M Y') }}</span>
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
            <div class="orca-v2-spotlight-image">
                <img src="{{ orcaImage('images/article/' . $secondaryFeaturedArticle->title_image, 'original') }}" alt="{{ $secondaryFeaturedArticle->title }}" loading="lazy">
            </div>
            <div class="orca-v2-spotlight-copy">
                <span>Spotlight: feature of the month</span>
                <h2><span>{{ $secondaryFeaturedArticle->title }}</span></h2>
                @if($secondaryFeaturedArticle->subtitle)<p>{{ $secondaryFeaturedArticle->subtitle }}</p>@endif
                <a class="orca-v2-spotlight-button" href="{{ $secondaryFeaturedArticle->frontend_url }}">Read the feature</a>
            </div>
        </div>
</section>
@endif

{{-- Write for ORCA: adapted from the original homepage banner --}}
<section class="orca-v2-write" aria-labelledby="orca-v2-write-title">
    <div class="orca-v2-write-inner">
        <div class="orca-v2-write-art" aria-hidden="true">
            <span class="orca-v2-write-art-kicker">Ideas. Research. Perspectives.</span>
            <span class="orca-v2-write-art-word">ORCA</span>
            <span class="orca-v2-write-art-line"></span>
            <span class="orca-v2-write-art-note">A platform for informed conversations on China and Asia</span>
        </div>
        <div class="orca-v2-write-copy">
            <span class="orca-v2-write-eyebrow">Contribute to the conversation</span>
            <h2 id="orca-v2-write-title">Write for <span>ORCA</span></h2>
            <p>Join us in advancing knowledge and fostering meaningful discussions on China and Asia. Explore ORCA's submission guidelines and share your work with our community.</p>
            <a class="orca-v2-write-button" href="{{ url('pages/submission') }}">
                <span>Get started</span>
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-orca-report-carousel]').forEach(function (carousel) {
        const viewport = carousel.querySelector('.orca-v2-report-viewport');
        const track = carousel.querySelector('.orca-v2-report-track');
        const prev = carousel.querySelector('.orca-v2-report-nav.is-prev');
        const next = carousel.querySelector('.orca-v2-report-nav.is-next');
        const pagination = carousel.querySelector('.orca-v2-report-pagination');
        if (!viewport || !track) return;
        const originals = Array.from(track.children);
        if (originals.length < 2) {
            if (prev) prev.hidden = true;
            if (next) next.hidden = true;
            return;
        }
        // Keep two real-looking cards available on either side of the active
        // slide so the coverflow never runs out of cards at the loop boundary.
        const beforeClones = originals.slice(-2).map(function (slide) {
            const clone = slide.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            return clone;
        });
        const afterClones = originals.slice(0, 2).map(function (slide) {
            const clone = slide.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            return clone;
        });
        beforeClones.slice().reverse().forEach(function (clone) { track.insertBefore(clone, track.firstChild); });
        afterClones.forEach(function (clone) { track.appendChild(clone); });
        const slides = Array.from(track.children);
        const cloneCount = beforeClones.length;
        let index = cloneCount;
        let timer = null;
        let moving = false;
        originals.forEach(function (_, i) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Go to report ' + (i + 1));
            dot.addEventListener('click', function () { go(i + cloneCount); restart(); });
            pagination.appendChild(dot);
        });
        const dots = Array.from(pagination.children);
        function paint() {
            slides.forEach(function (slide, i) {
                const distance = i - index;
                const isLeft = distance < 0 && distance >= -2;
                const isRight = distance > 0 && distance <= 2;
                slide.classList.toggle('is-active', distance === 0);
                slide.classList.toggle('is-near', Math.abs(distance) === 1);
                slide.classList.toggle('is-fold', isLeft || isRight);
                slide.classList.toggle('is-left', isLeft);
                slide.classList.toggle('is-right', isRight);
            });
            const realIndex = (index - cloneCount + originals.length) % originals.length;
            dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === realIndex); });
        }
        function position(animate) {
            const slide = slides[index];
            if (!slide) return;
            track.style.transition = animate ? 'transform .7s cubic-bezier(.22,.7,.25,1)' : 'none';
            const offset = viewport.clientWidth / 2 - (slide.offsetLeft + slide.offsetWidth / 2);
            track.style.transform = 'translate3d(' + offset + 'px,0,0)';
            paint();
        }
        function go(nextIndex) {
            if (moving) return;
            moving = true;
            index = nextIndex;
            position(true);
        }
        track.addEventListener('transitionend', function () {
            if (index < cloneCount) { index += originals.length; position(false); }
            else if (index >= cloneCount + originals.length) { index -= originals.length; position(false); }
            moving = false;
        });
        function restart() { clearInterval(timer); timer = setInterval(function () { if (!moving) go(index + 1); }, 5200); }
        prev.addEventListener('click', function () { go(index - 1); restart(); });
        next.addEventListener('click', function () { go(index + 1); restart(); });
        carousel.addEventListener('mouseenter', function () { clearInterval(timer); });
        carousel.addEventListener('mouseleave', restart);
        window.addEventListener('resize', function () { position(false); });
        position(false);
        restart();
    });
});
</script>

<script>
document.addEventListener('click', function (event) {
    const playButton = event.target.closest('.orca-v2-video-play');
    if (!playButton) return;
    const frame = playButton.closest('[data-orca-video-frame]');
    const video = frame ? frame.querySelector('video') : null;
    if (!video) return;
    playButton.remove();
    video.setAttribute('controls', 'controls');
    video.play().catch(function () {});
});
</script>
<div class="orca-v2-top"><a href="#" aria-label="Back to top">↑</a></div>
@endsection
