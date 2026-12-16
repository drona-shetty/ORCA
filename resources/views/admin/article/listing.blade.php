@extends('admin')
@section('title', 'ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA')
@section('meta_description', 'ORCA')

@section('content')
    <!-- Start #main -->
    <main id="main" class="main">
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                        <div><h5 class="card-title mb-1">Article library</h5><p class="text-muted small mb-0">Search, review and manage published and draft content.</p></div>
                        <a href="{{ url('yn-admin/articles/create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> New article</a>
                    </div>
                    <div class="orca-article-toolbar">
                        <div class="orca-article-search"><i class="bi bi-search"></i><input type="text" id="search" placeholder="Search by article title..." class="form-control"></div>
                        <select id="status-filter" class="form-select" aria-label="Filter articles by status">
                            <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All statuses</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Published</option>
                            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Awaiting review</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    @if (session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>@endif
                    <div id="items-container">
                        @include('admin.article.partial')
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- End #main -->
    <!-- Modals -->
    @include('admin.article.delete')
@endsection
@section('scripts')
    <script>
        $(function () {
            let searchTimer;
            function fetchArticles(page = 1) {
                $.ajax({
                    url: "{{ route('search.articles') }}",
                    type: "GET",
                    data: {
                        query: $('#search').val(),
                        status: $('#status-filter').val(),
                        page: page
                    },
                    success: function (html) {
                        $('#items-container').html(html);
                    },
                    error: function () {
                        $('#items-container').html('<div class="alert alert-warning mb-0">Unable to load articles. Please refresh and try again.</div>');
                    }
                });
            }

            $('#search').on('input', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () { fetchArticles(); }, 250);
            });

            $('#status-filter').on('change', function () { fetchArticles(); });

            $(document).on('click', '#items-container .pagination a', function (event) {
                event.preventDefault();
                const url = new URL($(this).attr('href'), window.location.origin);
                fetchArticles(url.searchParams.get('page') || 1);
            });
        });
    </script>
@endsection