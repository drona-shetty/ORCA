@forelse ($articles as $article)
    <article class="orca-event-card">
        <!-- Event Image -->
        <div class="orca-event-image">
            <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}"
                aria-label="Read {{ $article->title }}">
                <x-webp-image
                    src="{{ asset('images/article/' . $article->title_image) }}"
                    alt="{{ $article->title }}"
                    class="image" />
            </a>
        </div>

        <!-- Event Content -->
        <div class="orca-event-content">
            <!-- Date -->
            <span class="orca-event-date">
                <i class="fa-regular fa-calendar me-2"></i>
                {{ \Carbon\Carbon::parse($article->created_at)->format('d F Y') }}
            </span>

            <!-- Title -->
            <h3 class="orca-event-title">
                <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}">
                    {{ $article->title }}
                </a>
            </h3>

            <!-- Description -->
            @if($article->subtitle)
                <p class="orca-event-description">
                    {{ $article->subtitle }}
                </p>
            @endif
        </div>
    </article>
@empty
    <div class="orca-events-empty">
        <h3>No Events Found</h3>
        <p>Check back later for updates on ORCA events.</p>
    </div>
@endforelse
