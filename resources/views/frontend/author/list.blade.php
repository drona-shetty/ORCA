@extends('web')
@section('title', 'Contributors | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA contributors, ORCA researchers, China researchers, Asia researchers, international relations experts, China studies, Asian geopolitics, foreign policy researchers, strategic studies, India-China relations, China and Asia research, ORCA authors')
@section('meta_description', 'Meet the contributors and researchers at ORCA (Organisation for Research on China and Asia). Explore their academic backgrounds, research interests and expertise in China studies, Asian geopolitics, international relations and foreign policy.')

@section('content')

<style>
    /* Load More */
    #load-more {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 40px auto 0;
    }

    /* Section Heading */
    .author-section-title {
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 25px;
        color: #172638;
    }

    /* Search */
    .author-search-wrapper {
        max-width: 500px;
        margin: 0 auto 25px;
        position: relative;
    }

    .author-search-wrapper input {
        width: 100%;
        height: 50px;
        border: 1px solid #ddd;
        padding: 10px 45px 10px 18px;
        font-size: 15px;
        outline: none;
    }

    .author-search-wrapper input:focus {
        border-color: #263c55;
    }

    .author-search-wrapper i {
        position: absolute;
        right: 18px;
        top: 17px;
        color: #777;
    }

    /* Alphabet Filter */
    .author-alphabet {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 7px;
        margin-bottom: 40px;
    }

    .author-letter {
        min-width: 34px;
        height: 34px;
        border: 1px solid #ddd;
        background: #fff;
        color: #263449;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .author-letter:hover,
    .author-letter.active {
        background: #263449;
        border-color: #263449;
        color: #fff;
    }

    .author-letter.all-letter {
        padding: 0 12px;
    }

    /* No Results */
    #author-no-results {
        display: none;
        text-align: center;
        padding: 35px 15px;
        color: #777;
        font-size: 16px;
    }

    /* Author Directory */
    .author-item {
        margin-bottom: 12px;
    }

    .author-directory-card {
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 105px;
        padding: 15px;
        border-bottom: 1px solid #e5e7eb;
        text-decoration: none !important;
        transition: background .25s ease;
    }

    .author-directory-card:hover {
        background: #f7f8fa;
    }

    /* Circular Avatar */
    .author-avatar {
        width: 120px;
        height: 120px;
        min-width: 120px;
        border-radius: 50%;
        overflow: hidden;
        background: #edf0f3;
    }

    .author-avatar-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    /* Author Name */
    .author-information {
        flex: 1;
        min-width: 0;
    }

    .author-name {
        font-size: 16px;
        font-weight: 600;
        line-height: 1.4;
        color: #263449;
        margin: 0;
        transition: color .2s ease;
    }

    .author-directory-card:hover .author-name {
        color: #a52a2a;
    }

    /* Arrow */
    .author-arrow {
        color: #9ba3ad;
        font-size: 14px;
        transition: transform .2s ease;
    }

    .author-directory-card:hover .author-arrow {
        transform: translateX(4px);
        color: #263449;
    }

    .image-wrapper img {
        max-height: 350px;
    }

    /* Mobile */
    @media (max-width: 576px) {
        .author-section-title {
            font-size: 22px;
        }

        .author-alphabet {
            gap: 5px;
        }

        .author-letter {
            min-width: 30px;
            height: 32px;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            min-width: 60px;
        }

        .author-directory-card {
            min-height: 85px;
            padding: 12px 5px;
            gap: 13px;
        }

        .author-name {
            font-size: 15px;
        }

        .image-wrapper img {
            max-height: 185px;
        }
    }
</style>

<!-- Banner -->
<section class="shock-section has-overlay focus-trigger">
    <div class="banner">

        <div class="content-wrapper">
            <div class="basic-intro text-center">
                <h1 class="title">
                    <span class="text-1 d-block text-style-1 white">Contributors</span>
                </h1>
            </div>
        </div>

        <!-- Image -->
        <div class="image-wrapper">
            <img src="{{ asset('images/jpg/AdobeStock_215045010.jpeg') }}"
                class="image fit-cover"
                alt="AdobeStock_215045010.jpeg" />
        </div>

        <!-- Overlay -->
        <div class="overlay black-50"></div>

    </div>
</section>

<!-- Authors Directory -->
<section class="shock-section pt-4 pb-4">
    <div class="container">

        <!-- Search -->
        <div class="author-search-wrapper">
            <input type="text"
                id="author-search"
                placeholder="Search contributors by name..."
                autocomplete="off">

            <i class="fas fa-search"></i>
        </div>

        <!-- A-Z Filter -->
        <div class="author-alphabet">

            <button type="button"
                class="author-letter all-letter active"
                data-letter="">
                All
            </button>

            @foreach(range('A', 'Z') as $letter)
                <button type="button"
                    class="author-letter"
                    data-letter="{{ $letter }}">
                    {{ $letter }}
                </button>
            @endforeach

        </div>

        <!-- Author Cards -->
        <div class="row g-1" id="items-container">
            @include('frontend.author.partial')
        </div>

        <div id="author-no-results">
            No contributors found.
        </div>

        <!-- Load More -->
        <button class="button double-edge transparent black-hover"
            id="load-more"
            type="button"
            @if(!$users->hasMorePages()) style="display:none;" @endif>

            <span class="button-text black white-hover">
                Load More
            </span>

            <span class="overlay gray-50 magnetic-effect"></span>
        </button>

    </div>
</section>

@endsection

@section('scripts')
    <script>
        let currentPage = 1;
        let currentLetter = '';
        let searchTimer = null;
        let isLoading = false;

        function loadAuthors(reset = false) {

            if (isLoading) return;

            if (reset) {
                currentPage = 1;
            } else {
                currentPage++;
            }

            isLoading = true;

            $.ajax({
                url: window.location.pathname,
                type: 'GET',
                data: {
                    page: currentPage,
                    letter: currentLetter,
                    search: $('#author-search').val()
                },
                beforeSend: function() {
                    $('#load-more .button-text').text('Loading...');
                    $('#load-more').prop('disabled', true);
                },
                success: function(response) {

                    if (reset) {
                        $('#items-container').html(response.html);
                    } else {
                        $('#items-container').append(response.html);
                    }

                    if ($.trim(response.html).length === 0) {
                        $('#author-no-results').show();
                    } else {
                        $('#author-no-results').hide();
                    }

                    if (response.hasMore) {
                        $('#load-more').css('display', 'flex');
                    } else {
                        $('#load-more').hide();
                    }

                    $('#load-more .button-text').text('Load More');
                },
                error: function() {

                    if (!reset) {
                        currentPage--;
                    }

                    $('#load-more .button-text').text('Load More');

                    alert('Unable to load contributors. Please try again.');
                },
                complete: function() {
                    isLoading = false;
                    $('#load-more').prop('disabled', false);
                }
            });
        }

        // Load More
        $('#load-more').on('click', function() {
            loadAuthors(false);
        });

        // Search
        $('#author-search').on('input', function() {

            clearTimeout(searchTimer);

            // Reset alphabet selection when searching
            if ($(this).val().length > 0) {
                $('.author-letter').removeClass('active');
                $('.author-letter[data-letter=""]').addClass('active');
                currentLetter = '';
            }

            searchTimer = setTimeout(function() {
                loadAuthors(true);
            }, 300);

        });

        // Alphabet Filter
        $('.author-letter').on('click', function() {

            $('.author-letter').removeClass('active');
            $(this).addClass('active');

            currentLetter = $(this).data('letter');

            loadAuthors(true);
        });
    </script>
@endsection
