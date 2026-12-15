<div class="gcns-media-grid">
    @forelse ($media_files as $file)
        @php $mediaUrl = asset('images/event/media/' . $file->files); @endphp
        <a class="gcns-media-card" href="{{ $mediaUrl }}" data-gcns-lightbox aria-label="Open {{ $file->files }}">
            <img src="{{ $mediaUrl }}" alt="{{ $file->files }}" loading="lazy">
            <span class="gcns-media-card__overlay" aria-hidden="true">View image ↗</span>
        </a>
    @empty
        <p class="gcns-empty-state">Conference photographs will be added soon.</p>
    @endforelse
</div>
