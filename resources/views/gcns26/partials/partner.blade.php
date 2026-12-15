@php
    $partners = App\Models\Event\Partner::query()->where('gcns', 2026)->orderBy('id', 'asc')->get();
@endphp

<div class="gcns-organisation-grid gcns-partner-grid">
    @forelse ($partners as $partner)
        <a class="gcns-organisation-card" href="{{ $partner->link ?: '#' }}" @if($partner->link) target="_blank" rel="noopener" @endif>
            <div class="gcns-organisation-card__logo">
                <img src="{{ asset('images/event/partner/' . $partner->logo) }}" alt="{{ $partner->title }}" loading="lazy">
            </div>
            <div class="gcns-organisation-card__body">
                <h3>{{ $partner->title }}</h3>
                @if ($partner->content)
                    <p>{{ $partner->content }}</p>
                @endif
                <span class="gcns-card-arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    @empty
        <p class="gcns-empty-state">Partner information will be updated soon.</p>
    @endforelse
</div>
