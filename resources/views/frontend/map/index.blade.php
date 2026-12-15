@extends('web')
@section('title', 'China Map | ORCA')
@section('meta_keywords', 'China Province')
@section('meta_description', 'Explore the details of all provinces of China.')
@section('content')
    <style>
        .shock-header .navbar .navbar-nav .nav-link {
            color: black !important;
        }
    </style>

    <!-- =========================================
        BANNER
    ========================================= -->
    <section class="pt-6 shock-section pb-2">
        <div class="container max-w-75">
            <div class="basic-intro text-center">
                <h1 class="title black">
                    <span class="text-1 d-block text-style-2" style="font-family: Monserat;">
                        China Map
                    </span>
                </h1>
                <div class="description gray">
                    <p>Details of different province of China</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        @include('frontend.map.map')
    </section>
@endsection
@section('scripts')
@endsection