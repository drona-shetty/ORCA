@extends('web')
@section('title', 'Reports | ORCA')
@section('meta_keywords', 'GCNS Reports, ORCA Special Issues report, Special Reports')
@section('meta_description', 'Explore the latest reports and publications from ORCA.')
@section('meta')
<!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
@endsection
@section('content')
<!-- HERO -->
    <section class="shock-section pt-6 pb-6 hero"></section>
@endsection
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper('.swiper', {
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    </script>
@endsection