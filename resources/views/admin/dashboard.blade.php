@extends('admin')
@section('title', 'Dashboard | ORCA')

@section('content')
    <!-- Start #main -->
    <main id="main" class="main">
        <section class="orca-dashboard">
            <div class="orca-dashboard-heading">
                <div>
                    <span class="orca-eyebrow">ORCA CONTENT MANAGEMENT</span>
                    <h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ $user->name }}</h1>
                    <p>Your editorial workspace at a glance. Manage content, contributors and the ORCA website from here.</p>
                </div>
                <div class="orca-dashboard-date"><i class="bi bi-calendar3"></i> {{ now()->format('l, d F Y') }}</div>
            </div>

            <div class="orca-dashboard-actions">
                <a href="{{ url('yn-admin/articles/create') }}" class="orca-primary-action"><i class="bi bi-plus-lg"></i> Create article</a>
                <a href="{{ url('yn-admin/articles') }}" class="orca-secondary-action"><i class="bi bi-journal-text"></i> Manage articles</a>
                <a href="{{ url('yn-admin/users/create') }}" class="orca-secondary-action"><i class="bi bi-person-plus"></i> Add author</a>
            </div>

            <div class="orca-stat-grid">
                <a href="{{ url('yn-admin/articles') }}" class="orca-stat-card">
                    <span class="orca-stat-icon orca-icon-red"><i class="bi bi-journal-richtext"></i></span>
                    <span class="orca-stat-label">Total articles</span>
                    <strong>{{ number_format($totalArticles) }}</strong>
                    <small>{{ number_format($approvedArticles) }} published</small>
                </a>
                <a href="{{ url('yn-admin/articles') }}?status=processing" class="orca-stat-card">
                    <span class="orca-stat-icon orca-icon-amber"><i class="bi bi-hourglass-split"></i></span>
                    <span class="orca-stat-label">Awaiting review</span>
                    <strong>{{ number_format($pendingArticles) }}</strong>
                    <small>Articles in processing</small>
                </a>
                <a href="{{ url('yn-admin/users') }}" class="orca-stat-card">
                    <span class="orca-stat-icon orca-icon-blue"><i class="bi bi-people"></i></span>
                    <span class="orca-stat-label">Authors</span>
                    <strong>{{ number_format($totalAuthors) }}</strong>
                    <small>{{ number_format($totalUsers) }} total accounts</small>
                </a>
                <div class="orca-stat-card">
                    <span class="orca-stat-icon orca-icon-green"><i class="bi bi-eye"></i></span>
                    <span class="orca-stat-label">Article views</span>
                    <strong>{{ number_format($totalViews) }}</strong>
                    <small>Across published articles</small>
                </div>
            </div>

            <div class="orca-dashboard-grid orca-analytics-grid">
                <section class="orca-panel orca-trend-panel">
                    <div class="orca-panel-heading">
                        <div><span class="orca-eyebrow">CONTENT PERFORMANCE</span><h2>Publishing activity</h2></div>
                        <span class="orca-panel-note">Last six months</span>
                    </div>
                    <div class="orca-trend-chart" role="img" aria-label="Article publishing activity for the last six months">
                        @php $maxMonthlyArticles = max(1, (int) $monthlyArticleCounts->max('total')); @endphp
                        @foreach ($monthlyArticleCounts as $month)
                            <div class="orca-trend-column">
                                <strong>{{ $month['total'] }}</strong>
                                <div class="orca-trend-track"><span style="height: {{ max(4, ($month['total'] / $maxMonthlyArticles) * 100) }}%"></span></div>
                                <small>{{ $month['label'] }}</small>
                            </div>
                        @endforeach
                    </div>
                </section>
                <section class="orca-panel orca-top-articles">
                    <div class="orca-panel-heading">
                        <div><span class="orca-eyebrow">MOST READ</span><h2>Top articles</h2></div>
                        <a href="{{ url('yn-admin/articles') }}">All articles <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                    <div class="orca-top-list">
                        @forelse ($topArticles as $index => $topArticle)
                            <div class="orca-top-item">
                                <span class="orca-top-rank">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <a href="{{ url('yn-admin/articles/' . $topArticle->id . '/edit') }}">{{ $topArticle->title }}</a>
                                <strong>{{ number_format($topArticle->views) }}</strong>
                            </div>
                        @empty
                            <div class="orca-empty-state">No article views recorded yet.</div>
                        @endforelse
                    </div>
                </section>
            </div>

            <div class="orca-dashboard-grid">
                <section class="orca-panel orca-recent-panel">
                    <div class="orca-panel-heading">
                        <div><span class="orca-eyebrow">EDITORIAL</span><h2>Recently added articles</h2></div>
                        <a href="{{ url('yn-admin/articles') }}">View all <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                    <div class="orca-recent-list">
                        @forelse ($recentArticles as $article)
                            <div class="orca-recent-item">
                                <div class="orca-recent-thumb">
                                    @if ($article->title_image)
                                        <img src="{{ asset('images/article/' . $article->title_image) }}" alt="">
                                    @else
                                        <i class="bi bi-file-earmark-text"></i>
                                    @endif
                                </div>
                                <div class="orca-recent-copy">
                                    <a href="{{ url('yn-admin/articles/' . $article->id . '/edit') }}">{{ $article->title }}</a>
                                    <small>{{ optional($article->articleCategory)->title ?? 'Uncategorised' }} · {{ optional($article->created_at)->format('d M Y') }}</small>
                                </div>
                                <span class="orca-status orca-status-{{ $article->status === 'approved' ? 'published' : ($article->status === 'processing' ? 'pending' : 'other') }}">{{ ucfirst($article->status) }}</span>
                            </div>
                        @empty
                            <div class="orca-empty-state"><i class="bi bi-inbox"></i><span>No articles have been added yet.</span></div>
                        @endforelse
                    </div>
                </section>

                <section class="orca-panel orca-quick-panel">
                    <div class="orca-panel-heading"><div><span class="orca-eyebrow">WORKSPACE</span><h2>Quick access</h2></div></div>
                    <div class="orca-quick-links">
                        <a href="{{ url('yn-admin/articles') }}"><i class="bi bi-journal-text"></i><span><strong>Articles</strong><small>Create, edit and review content</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/users') }}"><i class="bi bi-person-lines-fill"></i><span><strong>Authors</strong><small>Manage contributors and profiles</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/category') }}"><i class="bi bi-collection"></i><span><strong>Categories</strong><small>{{ number_format($totalCategories) }} categories</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/tags') }}"><i class="bi bi-tags"></i><span><strong>Tags</strong><small>{{ number_format($totalTags) }} tags</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/subscribers') }}"><i class="bi bi-envelope-paper"></i><span><strong>Subscribers</strong><small>{{ number_format($totalSubscribers) }} newsletter subscribers</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/fileUpload') }}"><i class="bi bi-folder2-open"></i><span><strong>File library</strong><small>Manage uploaded documents and media</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/graphsPage') }}"><i class="bi bi-diagram-3"></i><span><strong>Team page</strong><small>Manage ORCA team information</small></span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ url('yn-admin/consultancy') }}"><i class="bi bi-briefcase"></i><span><strong>Consultancy</strong><small>Manage projects and enquiries</small></span><i class="bi bi-chevron-right"></i></a>
                    </div>
                </section>
            </div>

            <section class="orca-panel orca-management-panel">
                <div class="orca-panel-heading">
                    <div><span class="orca-eyebrow">SITE MANAGEMENT</span><h2>More tools</h2></div>
                    <span class="orca-panel-note">Existing admin modules</span>
                </div>
                <div class="orca-tool-grid">
                    <a href="{{ url('yn-admin/province') }}"><i class="bi bi-map"></i><span><strong>Province data</strong><small>China province metadata</small></span></a>
                    <a href="{{ url('yn-admin/orcafiles') }}"><i class="bi bi-file-earmark-pdf"></i><span><strong>ORCA files</strong><small>Documents and resources</small></span></a>
                    <a href="{{ url('yn-admin/event-page-speakers') }}"><i class="bi bi-mic"></i><span><strong>Event speakers</strong><small>Manage event page speakers</small></span></a>
                    <a href="{{ url('yn-admin/gcns26/schedule') }}"><i class="bi bi-calendar-event"></i><span><strong>GCNS 2026</strong><small>Schedule and event content</small></span></a>
                </div>
            </section>
        </section>
        <section class="section profile">
            <div class="row">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                            <img src="{{ asset('images/author/' . (optional($user_meta)->avatar ?: 'default.png')) }}" alt="Profile"
                                class="rounded-circle">
                            <h2>{{ $user->name }}</h2>
                            <h3>Administrator</h3>
                            <div class="social-links mt-2">
                                @if (!empty(optional($user_meta)->twitter) && optional($user_meta)->twitter !== '#')
                                    <a href="{{ optional($user_meta)->twitter }}" class="twitter">
                                        <i class="bi bi-twitter"></i>
                                    </a>
                                @endif
                                @if (!empty(optional($user_meta)->facebook) && optional($user_meta)->facebook !== '#')
                                    <a href="{{ optional($user_meta)->facebook }}" class="facebook">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                @endif
                                @if (!empty(optional($user_meta)->instagram) && optional($user_meta)->instagram !== '#')
                                    <a href="{{ optional($user_meta)->instagram }}" class="instagram">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                @endif
                                @if (!empty(optional($user_meta)->linkedin) && optional($user_meta)->linkedin !== '#')
                                    <a href="{{ optional($user_meta)->linkedin }}" class="linkedin">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                            <h2>
                                {{ number_format($totalArticles) }} Articles
                            </h2>
                            <p>{{ number_format($totalViews) }} Views</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-body pt-3">
                            <!-- Bordered Tabs -->
                            <ul class="nav nav-tabs nav-tabs-bordered">

                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab"
                                        data-bs-target="#profile-overview">Overview</button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">Edit
                                        Profile</button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab"
                                        data-bs-target="#profile-change-password">Reset Password</button>
                                </li>

                            </ul>
                            <div class="tab-content pt-2">
                                <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                    <h5 class="card-title">About</h5>
                                    <p class="small fst-italic">{{ optional($user_meta)->about }}</p>

                                    <h5 class="card-title">Profile Details</h5>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label ">Full Name</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->name }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Role</div>
                                        <div class="col-lg-9 col-md-8 text-capitalize">{{ $user->role }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Email</div>
                                        <div class="col-lg-9 col-md-8">{{ $user->email }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 label">Gender</div>
                                        <div class="col-lg-9 col-md-8 text-capitalize">{{ optional($user_meta)->gender }}</div>
                                    </div>

                                </div>

                                <div class="tab-pane fade profile-edit pt-3" id="profile-edit">
                                    <!-- Profile Edit Form -->
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <form enctype="multipart/form-data" method="POST" action="{{ url('yn-admin') }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="row mb-3">
                                            <label for="formFile" class="col-md-4 col-lg-3 col-form-label">Profile
                                                Image</label>
                                            <div class="col-md-8 col-lg-9">
                                                <img src="{{ asset('images/author/' . (optional($user_meta)->avatar ?: 'default.png')) }}"
                                                    alt="Profile">
                                                <div class="pt-2">
                                                    <input class="form-control" type="file" id="formFile" name="avatar"
                                                        accept="image/*">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Full Name</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="name" type="text" class="form-control" id="fullName"
                                                    value="{{ $user->name }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="about" class="col-md-4 col-lg-3 col-form-label">About</label>
                                            <div class="col-md-8 col-lg-9">
                                                <textarea name="about" class="form-control" id="about" style="height: 100px">{{ optional($user_meta)->about }}</textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="gender" class="col-md-4 col-lg-3 col-form-label">Gender</label>
                                            <div class="col-md-8 col-lg-9">
                                                <select name="gender" class="form-control" id="gender">
                                                    <option value="male" <?php echo optional($user_meta)->gender == 'male' ? 'selected' : ''; ?>>
                                                        Male
                                                    </option>
                                                    <option value="female" <?php echo optional($user_meta)->gender == 'female' ? 'selected' : ''; ?>>
                                                        Female
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Email" class="col-md-4 col-lg-3 col-form-label">Email</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="email" type="email" class="form-control" id="Email"
                                                    value="{{ $user->email }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Twitter" class="col-md-4 col-lg-3 col-form-label">Twitter
                                                Profile</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="twitter" type="text" class="form-control" id="Twitter"
                                                    value="{{ optional($user_meta)->twitter }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Facebook" class="col-md-4 col-lg-3 col-form-label">Facebook
                                                Profile</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="facebook" type="text" class="form-control"
                                                    id="Facebook" value="{{ optional($user_meta)->facebook }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Instagram" class="col-md-4 col-lg-3 col-form-label">Instagram
                                                Profile</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="instagram" type="text" class="form-control"
                                                    id="Instagram" value="{{ optional($user_meta)->instagram }}">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label for="Linkedin" class="col-md-4 col-lg-3 col-form-label">Linkedin
                                                Profile</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="linkedin" type="text" class="form-control"
                                                    id="Linkedin" value="{{ optional($user_meta)->linkedin }}">
                                            </div>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form><!-- End Profile Edit Form -->

                                </div>

                                <div class="tab-pane fade pt-3" id="profile-change-password">
                                    <!-- Change Password Form -->
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    @if (Str::contains(request()->path(), 'yn-admin'))
                                        <form method="POST" action="{{ url('yn-admin/change-password') }}">
                                        @else
                                            <form method="POST" action="{{ url('yn-author/change-password') }}">
                                    @endif
                                    @csrf
                                    @method('PUT')
                                    <div class="row mb-3">
                                        <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current
                                            Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="password" type="password" class="form-control"
                                                id="currentPassword">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="newPassword" class="col-md-4 col-lg-3 col-form-label">New
                                            Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="newpassword" type="password" class="form-control"
                                                id="newPassword">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="renewPassword" class="col-md-4 col-lg-3 col-form-label">Re-enter
                                            New Password</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="renewpassword" type="password" class="form-control"
                                                id="renewPassword">
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Change Password</button>
                                    </div>
                                    </form><!-- End Change Password Form -->
                                </div>
                            </div><!-- End Bordered Tabs -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <!-- End #main -->
@endsection
