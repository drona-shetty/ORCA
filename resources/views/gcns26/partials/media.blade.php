@foreach ($media_files as $file)
    <a href="{{ asset('gcns/GCNS 2026/' . $file->files) }}"
       class="grid-4 js-media-lightbox"
       data-full="{{ asset('gcns/GCNS 2026/' . $file->files) }}">
        <div class="media-item">
            <img
                src="{{ orcaImage('gcns/GCNS 2026/' . $file->files, 'card') }}"
                loading="lazy"
                decoding="async"
                alt="{{ $file->files }}">
        </div>
    </a>
@endforeach
