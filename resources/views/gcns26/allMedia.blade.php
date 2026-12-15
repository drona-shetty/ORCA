@extends('gcns26.main')

@section('title', 'GCNS 2026 Media Gallery | ORCA')
@section('meta_description', 'Photographs and highlights from ORCA’s Global Conference on New Sinology 2026.')
@section('meta_keywords', 'GCNS 2026 media, conference photographs, ORCA, New Sinology')

@section('content')
@php
    $media_files = App\Models\Event\Media::where('gcns', 2026)->orderBy('sequence_no', 'asc')->paginate(6);
@endphp
<section class="gcns-subpage-hero gcns-subpage-hero--media">
    <div class="gcns-subpage-hero__inner">
        <p class="gcns-kicker">ORCA · GLOBAL CONFERENCE ON NEW SINOLOGY · 2026</p>
        <h1>Conference in focus</h1>
        <p>Moments, conversations and highlights from GCNS 2026.</p>
        <div class="gcns-subpage-hero__meta"><span>Photo archive</span><a href="{{ url('pages/gcns2026') }}">Back to conference <span aria-hidden="true">↗</span></a></div>
    </div>
</section>
<main class="gcns-subpage gcns-media-page">
    <div class="gcns-subpage-heading"><div><p class="gcns-kicker">THE CONFERENCE, DOCUMENTED</p><h2>Media gallery</h2></div><p>Browse the visual archive of the 2026 conference.</p></div>
    <div id="media-grid">
        @include('gcns26.partials.media', ['media_files' => $media_files])
    </div>
    @if ($media_files->hasMorePages())
        <button id="load-more" data-page="{{ $media_files->currentPage() + 1 }}" class="gcns-load-more rdf-button-1 editions w-button" type="button">Load more <span aria-hidden="true">↓</span></button>
    @endif
</main>
@endsection
