@extends('web')
@section('title', 'ORCA | Infographics')
@section('meta_keywords', 'ORCA, Infographics, China, Asia, Data Visualisation')
@section('meta_description', 'Explore ORCA infographics and visualisations of quantitative data on China, India and Asia.')
@section('content')
    <style>
        .shock-header .navbar .navbar-nav .nav-link {
            color: #000 !important;
        }
        .orca-infographics {
            --orca-red: #e31f24;
            --orca-ink: #171717;
            --orca-muted: #737373;
            color: var(--orca-ink);
        }
        /* Editorial hero */
        .orca-infographics-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 100px 0 35px;
            background: #f3f3f1;
        }
        .orca-infographics-hero::before {
            position: absolute;
            z-index: -1;
            top: -10rem;
            right: -7rem;
            width: min(48vw, 42rem);
            aspect-ratio: 1;
            border: 1px solid rgba(227, 31, 36, .18);
            border-radius: 50%;
            box-shadow: 0 0 0 3rem rgba(227, 31, 36, .025),
                        0 0 0 6rem rgba(227, 31, 36, .025),
                        0 0 0 9rem rgba(227, 31, 36, .025);
            content: "";
        }
        .orca-infographics-hero::after {
            position: absolute;
            z-index: -1;
            right: 9%;
            bottom: 12%;
            width: 8rem;
            height: 8rem;
            background-image: radial-gradient(#d2d2d0 1px, transparent 1px);
            background-size: 12px 12px;
            content: "";
            opacity: .7;
        }
        .orca-infographics-kicker {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            margin-bottom: 1.4rem;
            color: var(--orca-red);
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .2em;
            text-transform: uppercase;
        }
        .orca-infographics-kicker::before {
            width: 2rem;
            height: 2px;
            background: var(--orca-red);
            content: "";
        }
        .orca-infographics-heading {
            max-width: 850px;
            margin: 0 auto 1.5rem;
            color: var(--orca-ink);
            font-size: clamp(3rem, 7vw, 6.5rem);
            font-weight: 800;
            line-height: .94;
            font-family: 'Montserrat', sans-serif;
        }
        .orca-infographics-heading span {
            color: var(--orca-red);
        }
        .orca-infographics-intro {
            max-width: 650px;
            margin: 0 auto;
            color: #626262;
            font-size: clamp(1rem, 1.5vw, 1.15rem);
            line-height: 1.8;
        }
        .orca-infographics-index {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .8rem;
            margin-top: 2.2rem;
            color: #777;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
        }
        .orca-infographics-index span {
            display: inline-block;
            width: 2.5rem;
            height: 1px;
            background: var(--orca-red);
        }
        /* Infographic archive */
        .orca-infographics-archive {
            padding: 35px 0;
            background: #fff;
        }
        .orca-infographics-archive-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.2rem;
            border-bottom: 1px solid #e8e8e8;
        }
        .orca-infographics-archive-title {
            margin: 0;
            color: var(--orca-ink);
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 750;
            letter-spacing: -.04em;
        }
        .orca-infographics-archive-note {
            margin: 0;
            color: var(--orca-muted);
            font-size: .85rem;
        }
        .orca-infographics-card {
            position: relative;
            height: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e9e9e9;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        }
        .orca-infographics-card:hover {
            transform: translateY(-6px);
            border-color: #dedede;
            box-shadow: 0 18px 40px rgba(0, 0, 0, .09);
        }
        .orca-infographics-card-image {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: #ececea;
        }
        .orca-infographics-card-image::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 65%, rgba(0, 0, 0, .12));
            content: "";
            pointer-events: none;
        }
        .orca-infographics-card-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .55s cubic-bezier(.2, .7, .2, 1);
        }
        .orca-infographics-card:hover .orca-infographics-card-image img {
            transform: scale(1.045);
        }
        .orca-infographics-card-body {
            position: relative;
            padding: 1.35rem 1.4rem 1.5rem;
        }
        .orca-infographics-card-label {
            display: inline-block;
            margin-bottom: .75rem;
            color: var(--orca-red);
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .orca-infographics-card-title {
            margin: 0 0 .65rem;
            color: var(--orca-ink);
            font-size: 1.12rem;
            font-weight: 750;
            line-height: 1.4;
            transition: color .25s ease;
        }
        .orca-infographics-card:hover .orca-infographics-card-title {
            color: var(--orca-red);
        }
        .orca-infographics-card-description {
            display: -webkit-box;
            overflow: hidden;
            margin: 0;
            color: #747474;
            font-size: .9rem;
            line-height: 1.65;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
        }
        .orca-infographics-card-link {
            position: absolute;
            z-index: 2;
            inset: 0;
        }
        .orca-infographics-empty {
            padding: 3rem 1rem;
            color: var(--orca-muted);
            text-align: center;
            border: 1px dashed #d8d8d8;
        }
        @media (max-width: 767.98px) {
            .orca-infographics-hero {
                padding: 4rem 0;
            }
            .orca-infographics-hero::before {
                top: -5rem;
                right: -12rem;
                width: 30rem;
            }
            .orca-infographics-archive-head {
                align-items: start;
                flex-direction: column;
            }
            .orca-infographics-card-body {
                padding: 1.15rem;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .orca-infographics-card,
            .orca-infographics-card-image img {
                transition: none;
            }
        }
        .orca-infographics-authors {
            margin-top: 15px;
            padding-top: 13px;
            border-top: 1px solid #e9e9e9;
            color: #777;
            font-size: 15px;
            line-height: 1.8;
        }

        .orca-infographics-authors .author-label {
            color: #e31f24;
            font-weight: 700;
            margin-right: 4px;
        }

        .orca-infographics-authors a {
            color: #333;
            text-decoration: none;
            transition: color .2s ease;
        }

        .orca-infographics-authors a:hover {
            color: #e31f24;
        }

        .orca-infographics-authors .author-separator {
            color: #999;
        }

.orca-infographics-authors {
    position: relative;
    z-index: 3;
    margin-top: 15px;
    padding-top: 13px;
    border-top: 1px solid #e9e9e9;
    color: #777;
    font-size: 15px;
    line-height: 1.8;
}

.orca-infographics-authors .author-label {
    color: #e31f24;
    font-weight: 700;
    margin-right: 4px;
}

.orca-infographics-authors a {
    position: relative;
    z-index: 4;
    color: #333;
    text-decoration: none;
    transition: color .2s ease;
}

.orca-infographics-authors a:hover {
    color: #e31f24;
}

.orca-infographics-authors .author-separator {
    color: #999;
}
    </style>
    <?php
        $latest_articles = App\Models\Article::with([
            'authors.meta'
        ])
        ->select(
            'id',
            'category',
            'title',
            'slug',
            'subtitle',
            'title_image',
            'created_at'
        )
        ->where('category', 35)
        ->where('status', 'approved')
        ->orderBy('created_at', 'desc')
        ->limit(100)
        ->get();
    ?>
    <div class="orca-infographics">
        <section class="orca-infographics-hero">
            <div class="container max-w-85 text-center">
                <h1 class="orca-infographics-heading">
                    Info<span>graphics</span>
                </h1>
            </div>
        </section>
        <section class="orca-infographics-archive">
            <div class="container max-w-85">
                @if ($latest_articles->isNotEmpty())
                    <div class="row g-4">
                        @foreach ($latest_articles as $article)
                            <div class="col-12 col-md-6 col-lg-4">
                                <article class="orca-infographics-card">
                                    <div class="orca-infographics-card-image">
                                        <img
                                            src="{{ asset('images/article/' . $article->title_image) }}"
                                            alt="{{ $article->title }}"
                                            loading="lazy"
                                        >
                                    </div>
                                    <div class="orca-infographics-card-body">

                                        <h3 class="orca-infographics-card-title">
                                            {{ $article->title }}
                                        </h3>

                                        @if (!empty($article->subtitle))
                                            <p class="orca-infographics-card-description">
                                                {{ $article->subtitle }}
                                            </p>
                                        @endif

                                        @if($article->authors->isNotEmpty())
                                            <div class="orca-infographics-authors">

                                                <span class="author-label">By</span>

                                                @foreach($article->authors as $author)

                                                    @if($author->meta && $author->meta->slug)
                                                        <a href="{{ url('author/' . $author->meta->slug) }}">
                                                            {{ $author->name }}
                                                        </a>
                                                    @else
                                                        <span>{{ $author->name }}</span>
                                                    @endif

                                                    @if(!$loop->last)
                                                        <span class="author-separator">, </span>
                                                    @endif

                                                @endforeach

                                            </div>
                                        @endif

                                    </div>
                                    <a
                                        href="{{ url('infographics/' . $article->slug) }}"
                                        class="orca-infographics-card-link"
                                        aria-label="Read {{ $article->title }}"
                                    ></a>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="orca-infographics-empty">
                        No infographics have been published yet. Please check back soon.
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
