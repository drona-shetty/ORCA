@extends('web')
@section('title', 'Special Reports | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA, Special Reports, Special Issues')
@section('meta_description', 'Explore ORCA Special Reports and Special Issues.')

@section('content')
    <style>
        .shock-header .navbar .navbar-nav .nav-link {
            color: black !important;
        }

        .special-report-group {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem;
        }

        .special-report-group + .special-report-group {
            border-top: 1px solid #e5e5e5;
        }

        .special-report-group .section-heading {
            margin-bottom: 1.75rem;
        }

        .special-report-group .section-heading h2 {
            margin-bottom: .5rem;
        }

        .special-report-empty {
            color: #777;
            padding: 1rem 0 2rem;
        }
    </style>

    <section class="shock-section has-holder pb-4 pt-4 gray-10">
        <div class="container">
            <div class="basic-intro text-center">
                <h1 class="title black">
                    <span class="text-1 text-style-5">Special Reports</span>
                </h1>
                <div class="description gray">
                    <p>{{ $category->title }}</p>
                    <p>Explore ORCA's special reports and special issues.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Special Reports --}}
    <section class="shock-section special-report-group">
        <div class="container">
            <div class="section-heading">
                <h2 class="title black">Special Reports</h2>
                <p class="description gray">
                    In-depth research and analysis published by ORCA.
                </p>
            </div>

            @if ($specialReports->isNotEmpty())
                <div id="load-more-1" class="row g-5" data-display="6" data-columns="3">
                    @foreach ($specialReports as $article)
                        @php
                            $author = $article->authors->first();
                            $authorMeta = $author ? $author->meta : null;
                        @endphp
                        <div class="col-12 col-md-6 col-lg-4 load-more-item-1">
                            <div class="card has-image shadow parent">
                                @if ($author)
                                    <span class="label-vertical to-bottom-right-out">
                                        <span class="label-line gray"></span>
                                        @if ($authorMeta && $authorMeta->slug)
                                            <a href="{{ url('author/' . $authorMeta->slug) }}">
                                        @endif
                                            <span class="label-text gray">
                                                <i class="icon fas fa-user-circle"></i>
                                                {{ $author->name }}
                                            </span>
                                        @if ($authorMeta && $authorMeta->slug)
                                            </a>
                                        @endif
                                    </span>
                                @endif

                                <div class="image-wrapper rounded-top hover-zoom">
                                    <x-webp-image
                                        src="{{ asset('images/article/' . $article->title_image) }}"
                                        alt="{{ $article->title }}"
                                        class="image" />
                                </div>

                                <div class="card-body rounded-bottom bg-color white">
                                    <h3 class="title text-style-11 black">{{ $article->title }}</h3>
                                    <p class="description line-clamp-3">{{ $article->subtitle }}</p>
                                    <div class="button-wrapper align-h-right">
                                        <span class="arrow-button cross scheme-1 primary">
                                            <span class="arrow">
                                                <span class="item"></span>
                                                <span class="item"></span>
                                            </span>
                                            <span class="line"></span>
                                            <span class="text">READ MORE</span>
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ url('specialreport/' . $article->slug) }}" class="full-link"></a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($specialReports->count() > 6)
                    <div class="mt-4 text-center">
                        <button id="load-more-button-1" class="button shadow black primary-hover button-collision">
                            <span class="button-text white white-hover">Load more</span>
                            <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
                        </button>
                    </div>
                @endif
            @else
                <p class="special-report-empty">No special reports are available at the moment.</p>
            @endif
        </div>
    </section>

    {{-- Special Issues --}}
    <section class="shock-section special-report-group">
        <div class="container">
            <div class="section-heading">
                <h2 class="title black">Special Issues</h2>
                <p class="description gray">
                    Thematic editions and curated collections from ORCA.
                </p>
            </div>

            @if ($specialIssues->isNotEmpty())
                <div id="load-more-2" class="row g-5" data-display="6" data-columns="3">
                    @foreach ($specialIssues as $article)
                        @php
                            $author = $article->authors->first();
                            $authorMeta = $author ? $author->meta : null;
                        @endphp
                        <div class="col-12 col-md-6 col-lg-4 load-more-item-2">
                            <div class="card has-image shadow parent">
                                @if ($author)
                                    <span class="label-vertical to-bottom-right-out">
                                        <span class="label-line gray"></span>
                                        @if ($authorMeta && $authorMeta->slug)
                                            <a href="{{ url('author/' . $authorMeta->slug) }}">
                                        @endif
                                            <span class="label-text gray">
                                                <i class="icon fas fa-user-circle"></i>
                                                {{ $author->name }}
                                            </span>
                                        @if ($authorMeta && $authorMeta->slug)
                                            </a>
                                        @endif
                                    </span>
                                @endif

                                <div class="image-wrapper rounded-top hover-zoom">
                                    <x-webp-image
                                        src="{{ asset('images/article/' . $article->title_image) }}"
                                        alt="{{ $article->title }}"
                                        class="image" />
                                </div>

                                <div class="card-body rounded-bottom bg-color white">
                                    <h3 class="title text-style-11 black">{{ $article->title }}</h3>
                                    <p class="description line-clamp-3">{{ $article->subtitle }}</p>
                                    <div class="button-wrapper align-h-right">
                                        <span class="arrow-button cross scheme-1 primary">
                                            <span class="arrow">
                                                <span class="item"></span>
                                                <span class="item"></span>
                                            </span>
                                            <span class="line"></span>
                                            <span class="text">READ MORE</span>
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ url('article/' . $article->id . '/' . $article->slug) }}" class="full-link"></a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($specialIssues->count() > 6)
                    <div class="mt-4 text-center">
                        <button id="load-more-button-2" class="button shadow black primary-hover button-collision">
                            <span class="button-text white white-hover">Load more</span>
                            <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
                        </button>
                    </div>
                @endif
            @else
                <p class="special-report-empty">No special issues are available at the moment.</p>
            @endif
        </div>
    </section>
@endsection
