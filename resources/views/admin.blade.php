<?php $user_meta = App\Models\UserMeta::where('user_id', Auth::id())->first(); ?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title')</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->

    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/favicon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/favicon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/favicon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/favicon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/favicon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/favicon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/favicon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/favicon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192"
        href="{{ asset('images/favicon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('images/favicon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('images/favicon/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#ffffff">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.css" />

    <!-- Template Main CSS File -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">

</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('images/ORCA Website Banner Logo PNG.png') }}" alt="logo">
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->
        <button type="button" class="orca-admin-top-search" id="orca-command-open" aria-label="Search admin tools">
            <i class="bi bi-search"></i><span>Search pages, content and tools...</span><kbd>Ctrl K</kbd>
        </button>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('images/author/' . (optional($user_meta)->avatar ?: 'default.png')) }}" alt="Profile"
                            class="rounded-circle">
                        <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
                    </a><!-- End Profile Iamge Icon -->

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile" style="">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ asset('user_logout') }}">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                            </a>
                        </li>
                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->
            </ul>
        </nav><!-- End Icons Navigation -->
    </header>
    <!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            <li class="nav-item">
                @if (request()->is('yn-admin'))
                    <a class="nav-link" href="{{ url('yn-admin') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin') }}">
                @endif
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
                </a>
            </li><!-- End Dashboard Nav -->

            <li class="nav-heading">EDITORIAL</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/articles'))
                    <a class="nav-link" data-bs-target="#articles-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#articles-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>Articles</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="articles-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/articles') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/articles') }}"
                            class="<?= request()->is('yn-admin/articles') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/articles/create') }}"
                            class="<?= request()->is('yn-admin/articles/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End Article Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/users'))
                    <a class="nav-link" data-bs-target="#users-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#users-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-vector-pen"></i>
                <span>Authors</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="users-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/users') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/users') }}"
                            class="<?= request()->is('yn-admin/users') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/users/create') }}"
                            class="<?= request()->is('yn-admin/users/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End User Nav -->

            <li class="nav-heading">SITE MANAGEMENT</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/consultancy'))
                    <a class="nav-link" href="{{ url('yn-admin/consultancy') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/consultancy') }}">
                @endif
                <i class="bi bi-list-columns-reverse"></i>
                <span>Consultancy</span>
                </a>
            </li><!-- End Consultancy Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/category'))
                    <a class="nav-link" href="{{ url('yn-admin/category') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/category') }}">
                @endif
                <i class="bi bi-list-columns-reverse"></i>
                <span>Category</span>
                </a>
            </li><!-- End Category Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/tags'))
                    <a class="nav-link" href="{{ url('yn-admin/tags') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/tags') }}">
                @endif
                <i class="bi bi-tags-fill"></i>
                <span>Tag</span>
                </a>
            </li><!-- End Tag Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/province'))
                    <a class="nav-link" href="{{ url('yn-admin/province') }}">
                @else
                    <a class="nav-link collapsed" href="{{ url('yn-admin/province') }}">
                @endif
                <i class="bi bi-tags-fill"></i>
                <span>All Provinces</span>
                </a>
            </li><!-- End Province Nav -->

            <li class="nav-item">
                @if (request()->is('yn-admin/subscribers'))
                    <a class="nav-link" href="{{ url('yn-admin/subscribers') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/subscribers') }}">
                @endif
                <i class="bi bi-people"></i>
                <span>Subscribers</span>
                </a>
            </li><!-- End Subscribers Nav -->

            <li class="nav-item">
                @if (request()->is('yn-admin/all-users'))
                    <a class="nav-link" href="{{ url('yn-admin/all-users') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/all-users') }}">
                @endif
                <i class="bi bi-person"></i>
                <span>All Users</span>
                </a>
            </li><!-- End All Users Nav -->

            <li class="nav-item">
                @if (request()->is('yn-admin/graphsPage'))
                    <a class="nav-link" href="{{ url('yn-admin/graphsPage') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/graphsPage') }}">
                @endif
                <i class="bi bi-people"></i>
                <span>Team Page</span>
                </a>
            </li>

            <li class="nav-item">
                @if (request()->is('yn-admin/fileUpload'))
                    <a class="nav-link" href="{{ url('yn-admin/fileUpload') }}">
                    @else
                        <a class="nav-link collapsed" href="{{ url('yn-admin/fileUpload') }}">
                @endif
                <i class="bi bi-people"></i>
                <span>File Uploader</span>
                </a>
            </li><!-- End GraphsPage Nav -->

            <li class="nav-heading">CONFERENCES & EVENTS</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/gcns26/'))
                    <a class="nav-link" data-bs-target="#gcns26-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#gcns26-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 2026</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="gcns26-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/gcns26/') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/gcns26/registeration') }}"
                            class="<?= request()->is('yn-admin/gcns26/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/schedule') }}"
                            class="<?= request()->is('yn-admin/gcns26/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/partner') }}"
                            class="<?= request()->is('yn-admin/gcns26/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/speaker') }}"
                            class="<?= request()->is('yn-admin/gcns26/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/convenors') }}"
                            class="<?= request()->is('yn-admin/gcns26/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/about') }}"
                            class="<?= request()->is('yn-admin/gcns26/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns26/media') }}"
                            class="<?= request()->is('yn-admin/gcns26/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 26 Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/gcns/'))
                    <a class="nav-link" data-bs-target="#gcns-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#gcns-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 25</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="gcns-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/gcns/') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/gcns/registeration') }}"
                            class="<?= request()->is('yn-admin/gcns/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/schedule') }}"
                            class="<?= request()->is('yn-admin/gcns/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/partner') }}"
                            class="<?= request()->is('yn-admin/gcns/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/speaker') }}"
                            class="<?= request()->is('yn-admin/gcns/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/convenors') }}"
                            class="<?= request()->is('yn-admin/gcns/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/about') }}"
                            class="<?= request()->is('yn-admin/gcns/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns/media') }}"
                            class="<?= request()->is('yn-admin/gcns/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 25 Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/event'))
                    <a class="nav-link" data-bs-target="#event-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#event-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 24</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="event-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/event') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/event/registeration') }}"
                            class="<?= request()->is('yn-admin/event/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/schedule') }}"
                            class="<?= request()->is('yn-admin/event/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/partner') }}"
                            class="<?= request()->is('yn-admin/event/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/convenors') }}"
                            class="<?= request()->is('yn-admin/event/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/about') }}"
                            class="<?= request()->is('yn-admin/event/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/speaker') }}"
                            class="<?= request()->is('yn-admin/event/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/event/media') }}"
                            class="<?= request()->is('yn-admin/event/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 24 Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/gcns23'))
                    <a class="nav-link" data-bs-target="#gcns23-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#gcns23-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>GCNS 23</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="gcns23-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/gcns23') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/gcns23/registeration') }}"
                            class="<?= request()->is('yn-admin/gcns23/registeration') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Registerations Listing</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/schedule') }}"
                            class="<?= request()->is('yn-admin/gcns23/schedule') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Schedule</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/partner') }}"
                            class="<?= request()->is('yn-admin/gcns23/partner') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Partner</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/convenors') }}"
                            class="<?= request()->is('yn-admin/gcns23/convenors') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Convenors</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/speaker') }}"
                            class="<?= request()->is('yn-admin/gcns23/speaker') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Speaker</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/about') }}"
                            class="<?= request()->is('yn-admin/gcns23/about') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>About</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/gcns23/media') }}"
                            class="<?= request()->is('yn-admin/gcns23/media') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Media</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End GCNS 23 Nav -->

            <li class="nav-heading">ORCA RESOURCES</li>
            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/event-page-speakers'))
                    <a class="nav-link" href="{{ url('yn-admin/event-page-speakers') }}">
                @else
                    <a class="nav-link collapsed" href="{{ url('yn-admin/event-page-speakers') }}">
                @endif
                <i class="bi bi-person-lines-fill"></i>
                <span>Event Page Speakers</span>
                </a>
            </li>

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/orcafiles'))
                    <a class="nav-link" data-bs-target="#orcafiles-nav" data-bs-toggle="collapse" href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#orcafiles-nav" data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>Orcafiles</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="orcafiles-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/orcafiles') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/orcafiles') }}"
                            class="<?= request()->is('yn-admin/orcafiles') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/orcafiles/create') }}"
                            class="<?= request()->is('yn-admin/orcafiles/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End OrcaFile Nav -->

            <li class="nav-item">
                @if (str_contains(url()->current(), '/yn-admin/episodesofexchanges'))
                    <a class="nav-link" data-bs-target="#episodesofexchanges-nav" data-bs-toggle="collapse"
                        href="#"
                        aria-expanded="true">
                    @else
                        <a class="nav-link collapsed" data-bs-target="#episodesofexchanges-nav"
                            data-bs-toggle="collapse"
                            href="#" aria-expanded="false">
                @endif
                <i class="bi bi-journal-text"></i>
                <span>Episodes of Exchanges</span>
                <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="episodesofexchanges-nav"
                    class="nav-content collapse <?= str_contains(url()->current(), '/yn-admin/episodesofexchanges') ? 'show' : '' ?>"
                    data-bs-parent="#sidebar-nav" style="">
                    <li>
                        <a href="{{ url('yn-admin/episodesofexchanges') }}"
                            class="<?= request()->is('yn-admin/episodesofexchanges') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>All</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('yn-admin/episodesofexchanges/create') }}"
                            class="<?= request()->is('yn-admin/episodesofexchanges/create') ? 'active' : '' ?>">
                            <i class="bi bi-circle"></i><span>Add</span>
                        </a>
                    </li>
                </ul>
            </li><!-- End DMArticle Nav -->
        </ul>
    </aside>
    <!-- End Sidebar-->
    <div class="orca-sidebar-backdrop" id="orca-sidebar-backdrop"></div>

    <div class="orca-command-overlay" id="orca-command-overlay" aria-hidden="true">
        <div class="orca-command-dialog" role="dialog" aria-modal="true" aria-labelledby="orca-command-title">
            <div class="orca-command-input-wrap"><i class="bi bi-search"></i><input id="orca-command-input" type="search" autocomplete="off" placeholder="Search admin pages and actions..." aria-label="Search admin pages and actions"><kbd>ESC</kbd></div>
            <div class="orca-command-label" id="orca-command-title">QUICK NAVIGATION</div>
            <div class="orca-command-results" id="orca-command-results">
                <a href="{{ url('yn-admin') }}" data-search="dashboard overview"><i class="bi bi-grid"></i><span>Dashboard</span><small>Overview</small></a>
                <a href="{{ url('yn-admin/articles') }}" data-search="articles content editorial"><i class="bi bi-journal-text"></i><span>Articles</span><small>Manage content</small></a>
                <a href="{{ url('yn-admin/articles/create') }}" data-search="new create write article"><i class="bi bi-plus-circle"></i><span>Create article</span><small>New content</small></a>
                <a href="{{ url('yn-admin/users') }}" data-search="authors contributors users"><i class="bi bi-people"></i><span>Authors</span><small>Contributors</small></a>
                <a href="{{ url('yn-admin/category') }}" data-search="categories"><i class="bi bi-collection"></i><span>Categories</span><small>Content taxonomy</small></a>
                <a href="{{ url('yn-admin/tags') }}" data-search="tags keywords"><i class="bi bi-tags"></i><span>Tags</span><small>Content taxonomy</small></a>
                <a href="{{ url('yn-admin/subscribers') }}" data-search="subscribers newsletter"><i class="bi bi-envelope"></i><span>Subscribers</span><small>Newsletter</small></a>
                <a href="{{ url('yn-admin/fileUpload') }}" data-search="files uploads media library"><i class="bi bi-folder2-open"></i><span>File library</span><small>Media and documents</small></a>
                <a href="{{ url('yn-admin/province') }}" data-search="province mapping china"><i class="bi bi-map"></i><span>Province data</span><small>Mapping China</small></a>
                <a href="{{ url('yn-admin/graphsPage') }}" data-search="team page members"><i class="bi bi-diagram-3"></i><span>Team page</span><small>Website content</small></a>
                <a href="{{ url('yn-admin/gcns26/schedule') }}" data-search="gcns 2026 conference schedule"><i class="bi bi-calendar-event"></i><span>GCNS 2026</span><small>Conference management</small></a>
                <a href="{{ url('yn-admin/consultancy') }}" data-search="consultancy projects enquiries"><i class="bi bi-briefcase"></i><span>Consultancy</span><small>Projects and enquiries</small></a>
            </div>
            <div class="orca-command-footer"><span><kbd>↑</kbd> <kbd>↓</kbd> Navigate</span><span><kbd>↵</kbd> Open</span><span><kbd>ESC</kbd> Close</span></div>
        </div>
    </div>

    @if (session('success'))
        <div class="orca-global-flash alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <!-- Main Content Wrapper -->
    @yield('content')
    <!-- End Main Content Wrapper -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="credits">
            Designed by <a href="#">Rakesh</a>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="https://code.jquery.com/jquery-3.6.1.min.js"
        integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-migrate-3.4.0.min.js"
        integrity="sha256-mBCu5+bVfYzOqpYyK4jm30ZxAZRomuErKEFJFIyrwvM=" crossorigin="anonymous"></script>
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.js"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('js/admin.js') }}"></script>
    <script src="{{ asset('js/orca-admin.js') }}"></script>
    @yield('scripts')
</body>

</html>
