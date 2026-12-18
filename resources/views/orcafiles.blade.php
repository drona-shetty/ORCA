@extends('web')

@section('title', 'Podcast | ORCA – Organisation for Research on China and Asia')

@section('meta_keywords', 'ORCA podcast, China research podcast, Asia geopolitics podcast, ORCA Files')

@section('meta_description', 'Listen to The ORCA Files podcast featuring expert discussions on China, geopolitics, and Asia by ORCA.')
@section('og_image', asset('orcafiles/The ORCA Files.png'))

@section('content')
    <style>
        .txtfont2 {
            font-size: 25px;
        }

        .publicationbody {
            background-color: #fff !important;
        }

        .shock-header .navbar .navbar-nav .nav-link {
            color: black !important;
        }

        .orcafile-title {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            overflow: hidden;
        }

        .description-wrapper {
            line-height: 1.6;
        }

        .description-content {
            overflow: hidden;
            text-align: justify;
            text-justify: inter-word;
        }

        .description-content p {
            margin: 0;
            text-align: justify;
        }

        .description-wrapper .description-content .ellipsis {
            color: #007bff;
            cursor: pointer;
            white-space: nowrap;
            font-weight: 600;
        }

        .description-wrapper.expanded .description-content {
            max-height: none;
        }

        /* Circular ORCA Files emblem */
        .circular-text {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .circular-text .emblem {
            position: static;
            text-align: center;
        }

        .description-toggle {
            color: #000;
            font-size: 13px;
            margin-left: 4px;
            cursor: pointer;
            vertical-align: middle;
        }

        .podcast-filter-wrapper {
            margin: 25px 0 35px;
        }

        .podcast-filter-tabs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .podcast-filter-btn {
            border: 1px solid #dce2e9;
            background: #fff;
            color: #263449;
            padding: 10px 22px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .podcast-filter-btn:hover {
            background: #172638;
            border-color: #172638;
            color: #fff;
        }

        .podcast-filter-btn.active {
            background: #172638;
            border-color: #172638;
            color: #fff;
        }

        .podcast-item {
            transition: opacity 0.2s ease;
        }

        @media (max-width: 576px) {
            .podcast-filter-tabs {
                justify-content: flex-start;
                gap: 8px;
            }

            .podcast-filter-btn {
                padding: 8px 16px;
                font-size: 13px;
            }
        }
    </style>

    <!-- Banner -->
    <section class="pt-8 shock-section pb-2">
        <div class="container max-w-75">
            <div class="basic-intro text-center">
                <h1 class="title black">
                    <span class="text-1 d-block text-style-2">
                        <i class="fa-solid fa-headphones icon" aria-hidden="true"></i>
                        The ORCA China & Asia Files
                    </span>
                </h1>

                <div class="description gray">
                    <p>The ORCA China & Asia Files houses three distinct verticals, each offering a different lens on international affairs and geopolitics. Its namesake podcast features conversations with leading scholars, policymakers and academics on the political and strategic shifts shaping global affairs. The Unfiltered Diplo-Speak segment offers candid insights through the first-hand experiences and perspectives of former Indian ambassadors. Our newest vertical, Cadre & Co., spotlights China's domestic party politics, examining political developments and internal power dynamics. Tune in on Spotify!</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Structured Data for SEO --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "PodcastSeries",
        "name": "The ORCA Files",
        "publisher": {
            "@type": "Organization",
            "name": "ORCA"
        },
        "description": "Podcast featuring expert discussions on China and Asia."
    }
    </script>

    <!-- Podcast Category Filters -->
    <div class="container">
        <div class="podcast-filter-wrapper">

            <div class="podcast-filter-tabs">

                <button type="button"
                    class="podcast-filter-btn active"
                    data-filter="all">
                    All Podcasts
                </button>

                <button type="button"
                    class="podcast-filter-btn"
                    data-filter="The ORCA China & Asia Files">
                    The ORCA China & Asia Files
                </button>
                <button type="button"
                    class="podcast-filter-btn"
                    data-filter="Unfiltered Diplo-Speak">
                    Unfiltered Diplo-Speak
                </button>

                <button type="button"
                    class="podcast-filter-btn"
                    data-filter="Cadre & Co.">
                    Cadre & Co.
                </button>

            </div>

        </div>
    </div>

    <!-- Orcafiles -->
    @include('orcafiles-list', ['orcafiles' => $orcafiles])

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.description-wrapper').forEach(wrapper => {

                const content = wrapper.querySelector('.description-content');
                const paragraph = content.querySelector('p');

                const fullText = paragraph.innerText.trim();
                const lineHeight = parseFloat(getComputedStyle(wrapper).lineHeight);
                const maxHeight = lineHeight * 3;

                // Check if description exceeds three lines
                if (content.scrollHeight <= maxHeight + 1) return;

                const words = fullText.split(/\s+/);

                let low = 0;
                let high = words.length;
                let best = 0;

                // Find maximum text that fits in three lines with ellipsis
                while (low <= high) {

                    const mid = Math.floor((low + high) / 2);

                    paragraph.textContent = words.slice(0, mid).join(' ') + '...';

                    if (content.scrollHeight <= maxHeight + 1) {
                        best = mid;
                        low = mid + 1;
                    } else {
                        high = mid - 1;
                    }
                }

                function showCollapsed() {
                    paragraph.textContent = '';

                    paragraph.append(
                        document.createTextNode(words.slice(0, best).join(' ') + ' ')
                    );

                    const arrow = document.createElement('i');
                    arrow.className = 'fa-solid fa-plus description-toggle';
                    arrow.style.cursor = 'pointer';

                    arrow.addEventListener('click', showExpanded);

                    paragraph.appendChild(arrow);
                }

                function showExpanded() {
                    wrapper.classList.add('expanded');
                    paragraph.textContent = fullText;
                }

                showCollapsed();

            });
        });

        document.addEventListener('DOMContentLoaded', function () {

            const filterButtons = document.querySelectorAll('.podcast-filter-btn');
            const podcastItems = document.querySelectorAll('.podcast-item');
            const noPodcasts = document.getElementById('no-podcasts');

            filterButtons.forEach(button => {

                button.addEventListener('click', function () {

                    const selectedCategory = this.dataset.filter;
                    let visibleCount = 0;

                    // Update active tab
                    filterButtons.forEach(btn => {
                        btn.classList.remove('active');
                    });

                    this.classList.add('active');

                    // Filter podcast cards
                    podcastItems.forEach(item => {

                        const itemCategory = item.dataset.category;

                        const shouldShow =
                            selectedCategory === 'all' ||
                            itemCategory === selectedCategory;

                        item.style.display = shouldShow ? '' : 'none';

                        if (shouldShow) {
                            visibleCount++;
                        }

                    });

                    // Show empty message if no podcasts exist
                    if (noPodcasts) {
                        noPodcasts.style.display =
                            visibleCount === 0 ? 'block' : 'none';
                    }

                });

            });

        });
    </script>
@endsection