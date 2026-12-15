@extends('gcns26.main')

@section('title', 'Speakers | GCNS 2026 | ORCA')
@section('meta_description', 'Meet the speakers at ORCA’s Global Conference on New Sinology 2026.')
@section('meta_keywords', 'GCNS 2026 speakers, ORCA, New Sinology, China studies')

@section('content')
@php
    $speakerData = App\Models\Event\Speaker::where('gcns', 2026)->orderBy('id', 'asc')->get();
@endphp
<section class="gcns-subpage-hero gcns-subpage-hero--speakers">
    <div class="gcns-subpage-hero__inner">
        <p class="gcns-kicker">ORCA · GLOBAL CONFERENCE ON NEW SINOLOGY · 2026</p>
        <h1>Who's Speaking</h1>
        <p>Meet the scholars, practitioners and experts contributing to GCNS 2026.</p>
        <div class="gcns-subpage-hero__meta"><span>{{ $speakerData->count() }} speakers</span><a href="{{ url('pages/gcns2026') }}">Explore the conference <span aria-hidden="true">↗</span></a></div>
    </div>
</section>
<main class="gcns-subpage gcns-speakers-page">
    <div class="gcns-subpage-heading"><div><p class="gcns-kicker">THE PEOPLE BEHIND THE CONVERSATION</p><h2>Conference speakers</h2></div><p>Explore the profiles of this edition’s speakers.</p></div>
    @if($speakerData->isNotEmpty())
        <div class="gcns-speaker-grid">
            @foreach ($speakerData as $speaker)
                <a class="gcns-speaker-card" href="{{ url('pages/gcns2026/speaker/' . $speaker->id) }}" title="{{ $speaker->name }} — GCNS 2026 Speaker">
                    <div class="gcns-speaker-card__image"><img src="{{ url('images/event/speaker/' . $speaker->image) }}" alt="{{ $speaker->name }}" loading="lazy" decoding="async"></div>
                    <div class="gcns-speaker-card__body"><span class="gcns-card-index">GCNS 2026 · SPEAKER</span><h3>{{ $speaker->name }}</h3><p>{{ $speaker->designation }}</p><span class="gcns-card-link">View profile <span aria-hidden="true">↗</span></span></div>
                </a>
            @endforeach
        </div>
    @else
        <div class="gcns-empty-state"><h3>Speaker details will be announced soon.</h3><p>Please revisit this page for conference updates.</p></div>
    @endif
</main>
@endsection
