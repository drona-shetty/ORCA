@php
    $speakers = App\Models\Event\Speaker::query()->where('gcns', 2025)->paginate(6);
@endphp

<div class="gcns-speaker-grid">
    @forelse ($speakers as $speaker)
        <a class="gcns-speaker-card" href="{{ url('pages/gcns2025/speaker/' . $speaker->id) }}">
            <div class="gcns-speaker-card__image">
                <img src="{{ asset('images/event/speaker/' . $speaker->image) }}"
                     alt="{{ $speaker->name }}" loading="lazy">
            </div>
            <div class="gcns-speaker-card__body">
                <span class="gcns-card-kicker">GCNS 2025 Speaker</span>
                <h3>{{ $speaker->name }}</h3>
                @if (!empty($speaker->designation))
                    <p>{{ $speaker->designation }}</p>
                @endif
                <span class="gcns-card-arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    @empty
        <p class="gcns-empty-state">Speaker details will be announced soon.</p>
    @endforelse
</div>

@if ($speakers->hasPages())
    <div class="gcns-partial-actions">
        <a class="gcns-outline-button" href="{{ url('pages/gcns2025/all-speakers') }}">View all speakers</a>
    </div>
@endif
