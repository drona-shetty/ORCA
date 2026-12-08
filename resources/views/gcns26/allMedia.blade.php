@extends('gcns26.main')
@section('content')
    <style>
        /* Fullscreen lightbox */
        .gcns-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(0, 0, 0, 0.96);
            align-items: center;
            justify-content: center;
            padding: 55px 20px 20px;
        }

        .gcns-lightbox.active {
            display: flex;
        }

        .gcns-lightbox img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        }

        .gcns-lightbox-close {
            position: absolute;
            top: 12px;
            right: 25px;
            color: #fff;
            background: transparent;
            border: none;
            font-size: 42px;
            line-height: 1;
            cursor: pointer;
            z-index: 2;
        }

        body.gcns-lightbox-open {
            overflow: hidden;
        }

        /* Optional hover effect */
        .media-item img {
            transition: transform 0.3s ease;
        }

        .media-item {
            overflow: hidden;
        }

        .media-item:hover img {
            transform: scale(1.04);
        }
    </style>
    <!--BANNER-->
    <section>
        <div class="lgx-banner"
            style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('gcns25/images/Image_GCNS Speaker Section.jpg') }}') center no-repeat;background-size: cover;">
            <div class="lgx-page-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="lgx-heading-area">
                                <div class="lgx-heading lgx-heading-white">
                                    <h2 class="heading">GCNS 2026 Media</h2>
                                </div>
                            </div>
                        </div>
                    </div><!--//.ROW-->
                </div><!-- //.CONTAINER -->
            </div><!-- //.INNER -->
        </div>
    </section> <!--//.Banner Inner-->
    <!--END BANNER-->

    <main>
        <section class="media" id="media" style="height:auto">
            <div class="black-wrapper">

                @php
                    $media_files = App\Models\Event\Media::where('gcns', 2026)
                        ->orderBy('sequence_no', 'asc')
                        ->paginate(6);
                @endphp

                <div class="media-grid" id="media-grid">
                    @include('gcns26.partials.media', [
                        'media_files' => $media_files,
                    ])
                </div>

                {{-- Infinite scroll loader --}}
                <div id="media-loader" style="display:none; text-align:center; padding:25px;">
                    <span>Loading more media...</span>
                </div>

                {{-- Scroll detection --}}
                @if ($media_files->hasMorePages())
                    <div id="media-sentinel" data-page="{{ $media_files->currentPage() + 1 }}" style="height:1px;">
                    </div>
                @endif

            </div>
        </section>
    </main>

    {{-- Fullscreen image popup --}}
    <div id="gcns-lightbox" class="gcns-lightbox" aria-hidden="true">

        <button type="button" class="gcns-lightbox-close" aria-label="Close image">
            &times;
        </button>

        <img id="gcns-lightbox-image" src="" alt="GCNS media">

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =========================================
            // INFINITE SCROLL
            // =========================================

            const grid = document.getElementById('media-grid');
            const sentinel = document.getElementById('media-sentinel');
            const loader = document.getElementById('media-loader');

            if (grid && sentinel && loader) {

                let nextPage = parseInt(sentinel.dataset.page, 10);
                let loading = false;
                let hasMore = true;

                const observer = new IntersectionObserver(async function(entries) {

                    if (!entries[0].isIntersecting || loading || !hasMore) {
                        return;
                    }

                    loading = true;
                    loader.style.display = 'block';

                    try {

                        const url = new URL(
                            '{{ route("media26.loadMore") }}',
                            window.location.origin
                        );

                        url.searchParams.set('page', nextPage);

                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (!response.ok) {
                            throw new Error('Unable to load media');
                        }

                        const data = await response.json();

                        grid.insertAdjacentHTML('beforeend', data.html);

                        hasMore = data.hasMorePages;
                        nextPage = data.nextPage;

                        if (!hasMore) {
                            observer.disconnect();
                            sentinel.remove();
                        }

                    } catch (error) {

                        console.error('GCNS media loading error:', error);

                        // Retry when the visitor scrolls back to the sentinel
                        observer.unobserve(sentinel);

                        setTimeout(() => {
                            if (sentinel.isConnected && hasMore) {
                                observer.observe(sentinel);
                            }
                        }, 1500);

                    } finally {

                        loading = false;
                        loader.style.display = 'none';

                    }

                }, {
                    root: null,
                    rootMargin: '500px 0px',
                    threshold: 0
                });

                observer.observe(sentinel);
            }


            // =========================================
            // FULLSCREEN IMAGE POPUP
            // =========================================

            const lightbox = document.getElementById('gcns-lightbox');
            const lightboxImage = document.getElementById('gcns-lightbox-image');
            const closeButton = lightbox?.querySelector('.gcns-lightbox-close');

            if (!lightbox || !lightboxImage || !closeButton) return;

            let previousFocus = null;

            function openLightbox(imageLink) {

                previousFocus = imageLink;

                lightboxImage.src = imageLink.dataset.full;
                lightboxImage.alt =
                    imageLink.querySelector('img')?.alt || 'GCNS media';

                lightbox.classList.add('active');
                lightbox.setAttribute('aria-hidden', 'false');

                document.body.classList.add('gcns-lightbox-open');

                closeButton.focus();
            }

            function closeLightbox() {

                lightbox.classList.remove('active');
                lightbox.setAttribute('aria-hidden', 'true');

                document.body.classList.remove('gcns-lightbox-open');

                lightboxImage.removeAttribute('src');

                if (previousFocus) {
                    previousFocus.focus();
                    previousFocus = null;
                }
            }

            // Event delegation supports dynamically loaded images
            document.addEventListener('click', function(event) {

                const imageLink = event.target.closest('.js-media-lightbox');

                if (imageLink) {
                    event.preventDefault();
                    openLightbox(imageLink);
                    return;
                }

                if (
                    event.target === lightbox ||
                    event.target.closest('.gcns-lightbox-close')
                ) {
                    closeLightbox();
                }

            });

            // Escape key closes popup
            document.addEventListener('keydown', function(event) {

                if (
                    event.key === 'Escape' &&
                    lightbox.classList.contains('active')
                ) {
                    closeLightbox();
                }

            });

        });
    </script>
@endsection
