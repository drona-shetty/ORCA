@extends('web')
@section('title', $category->category . ' | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA')
@section('meta_description', 'ORCA')

@section('content')
    <style>
        .basic-intro h2.title .text-1 { font-family: "Montserrat", sans-serif; }
        .shock-header .navbar .navbar-nav .nav-link {
            color: black !important;
        }
    </style>
    <section class="shock-section has-holder pb-4 pt-2 gray-10">
        <div class="container">
            <!-- Posts -->
            <div class="row g-0">
                <div class="col-12 col-md-12">
                    <!-- Intro -->
                    <div class="basic-intro text-center">
                        <h2 class="title black">
                            <span class="text-1 text-style-5">{{ $category->category }}
                        </h2>
                        <div class="description gray">
                            <p>{{ $category->title }}</p>

                            <!-- <p>(Views mentioned in the {{ $category->category }} belong to the author(s) alone.)</p> -->
                        </div>
                        <?php if(count($articles) < 1) { ?>
                        <span> <?= count($articles) ?> posts </span>
                        <?php } ?>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Blog -->
    <!--
        <section class="shock-section pt-2 pb-2">
            <div class="container">
                <div id="load-more-1" class="row g-5" data-display="6" data-columns="3">
                    <?php $i = 0; ?>
                    @foreach ($articles as $article)
    <div class="col-12 col-md-6 col-lg-4 load-more-item-1">
                            <div class="card has-image shadow parent">
                             
                                <span class="label-vertical to-bottom-right-out">
                                    <span class="label-line gray"></span>
                                    <?php
                                    $author = $article->authors->first();
                                    
                                    $author_meta = $author ? $author->meta : null; ?>
                                    @if ($author)
                                        @if ($author_meta && $author_meta->slug)
                                            <a href="{{ url('author/' . $author_meta->slug) }}">
                                                <span class="label-text gray"><i class="icon fas fa-user-circle"></i>
                                                    {{ $author->name }}</span>
                                            </a>
                                        @else
                                            <span class="label-text gray"><i class="icon fas fa-user-circle"></i>
                                                {{ $author->name }}</span>
                                        @endif
                                    @else
                                        <span class="label-text gray">ORCA Research Team</span>
                                    @endif
                                </span>
                               
                                <div class="image-wrapper rounded-top hover-zoom">
                                    <img src="{{ asset('images/article/' . $article->title_image) }}" alt="Image name"
                                        class="image" />
                                </div>
                             
                                <div class="card-body rounded-bottom bg-color white">
                                    <a href="{{ $article->frontend_url }}">
                                        <h3 class="title text-style-11 black">{{ $article->title }}</h3>
                                    </a>
                                    <p class="description line-clamp-3">
                                        @if ($article->subtitle != null)
    {{ $article->subtitle }}
    @endif
                                    </p>
                                    
                                    <hr class="gray-50">
                                    <div class="tag-cloud">
                                        <a href="#" class="link">
                                            <span class="badge outline gray-50 primary-hover">
                                                <span
                                                    class="badge-text gray white-hover"><?= date_format(date_create($article->created_at), 'F j, Y') ?></span>
                                            </span>
                                        </a>
                                        <a href="{{ url('category/' . $category->slug) }}" class="link">
                                            <span class="badge outline gray-50 primary-hover">
                                                <span class="badge-text gray white-hover">{{ $category->category }}</span>
                                            </span>
                                        </a>
                                    </div>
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
                               
                                <a href="{{ $article->frontend_url }}" class="full-link"></a>
                            </div>
                        </div>
                        <?php $i++; ?>
    @endforeach
                </div>
                <div class="mt-4 text-center">
                   
                    <button id="load-more-button-1" class="button shadow black primary-hover button-collision">
                        <span class="button-text white white-hover">Load more</span>
                        <i class="fa-solid fa-arrow-rotate-right button-icon white white-hover"></i>
                    </button>
                </div>
            </div>
        </section>
        
        -->

@endsection
