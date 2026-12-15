@extends('gcns26.main')

@section('title', $speaker->name . ' | GCNS 2026 Speaker | ORCA')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($speaker->content), 155))
@section('meta_keywords', 'GCNS 2026 speaker, ORCA, ' . $speaker->name . ', New Sinology')

@section('content')
@php
    $speakerImage = url('images/event/speaker/' . $speaker->image);
    $speakerDescription = \Illuminate\Support\Str::limit(strip_tags($speaker->content), 155);
@endphp
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="{{ $speaker->name }} | GCNS 2026 Speaker">
<meta property="og:description" content="{{ $speakerDescription }}">
<meta property="og:image" content="{{ $speakerImage }}">
<meta property="og:type" content="profile">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $speaker->name }} | GCNS 2026 Speaker">
<meta name="twitter:description" content="{{ $speakerDescription }}">
<meta name="twitter:image" content="{{ $speakerImage }}">
<script type="application/ld+json">@json([
    '@context' => 'https://schema.org', '@type' => 'Person',
    'name' => $speaker->name, 'jobTitle' => $speaker->designation,
    'image' => $speakerImage, 'description' => $speakerDescription,
    'url' => url()->current(), 'worksFor' => ['@type' => 'Organization', 'name' => 'ORCA']
])</script>
<section class="gcns-subpage-hero gcns-subpage-hero--profile">
    <div class="gcns-subpage-hero__inner">
        <p class="gcns-kicker">ORCA · GLOBAL CONFERENCE ON NEW SINOLOGY · 2026</p>
        <h1>{{ $speaker->name }}</h1>
        <p>{{ $speaker->designation }}</p>
        <div class="gcns-subpage-hero__meta"><a href="{{ url('pages/gcns2026/allspeakers') }}">← All speakers</a><span>Speaker profile</span></div>
    </div>
</section>
<main class="gcns-subpage gcns-profile-page">
    <article class="gcns-profile-card">
        <figure class="gcns-profile-card__image"><img src="{{ $speakerImage }}" alt="{{ $speaker->name }} — GCNS 2026 speaker" loading="eager" decoding="async"></figure>
        <div class="gcns-profile-card__content"><p class="gcns-kicker">SPEAKER PROFILE</p><h2>{{ $speaker->name }}</h2><p class="gcns-profile-role">{{ $speaker->designation }}</p><div class="gcns-profile-bio">{!! $speaker->content !!}</div><a class="gcns-text-link" href="{{ url('pages/gcns2026/allspeakers') }}">← Back to all speakers</a></div>
    </article>
</main>
@endsection
