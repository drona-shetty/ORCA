@php
    $convenors = App\Models\Event\Convenor::where('gcns', 2025)->get();
@endphp

<div class="gcns-organisation-grid gcns-convenor-grid">
    @forelse ($convenors as $convenor)
        <a class="gcns-organisation-card" href="{{ $convenor->link ?: '#' }}" @if($convenor->link) target="_blank" rel="noopener" @endif>
            <div class="gcns-organisation-card__logo">
                <img src="{{ asset('images/event/convenor/' . $convenor->logo) }}" alt="{{ $convenor->title }}" loading="lazy">
            </div>
            <div class="gcns-organisation-card__body">
                @if ($convenor->type)
                    <span class="gcns-card-kicker">{{ $convenor->type }}</span>
                @endif
                <h3>{{ $convenor->title }}</h3>
                @if ($convenor->content)
                    <p>{{ $convenor->content }}</p>
                @endif
                <span class="gcns-card-arrow" aria-hidden="true">↗</span>
            </div>
        </a>
    @empty
        <p class="gcns-empty-state">Convenor information will be updated soon.</p>
    @endforelse
</div>
