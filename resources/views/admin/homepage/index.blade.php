@extends('admin')

@section('title', 'Homepage Content Manager | ORCA')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Homepage Content Manager</h1>
        <p>Choose the articles and videos displayed in the new homepage layout.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.homepage.settings') }}">
        @csrf
        <section class="section">
            <div class="row">
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Featured Article</h5>
                            <p class="text-muted">The main article shown in the homepage hero.</p>
                            <select class="form-select" name="featured_article_id">
                                <option value="">No featured article</option>
                                @foreach ($articles as $article)
                                    <option value="{{ $article->id }}" {{ old('featured_article_id', $settings->featured_article_id) == $article->id ? 'selected' : '' }}>
                                        {{ $article->title }} ({{ optional($article->articleCategory)->category ?? 'Uncategorised' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Second Featured / Spotlight</h5>
                            <p class="text-muted">A separate editorial feature displayed further down the homepage.</p>
                            <select class="form-select" name="spotlight_article_id">
                                <option value="">No second feature</option>
                                @foreach ($articles as $article)
                                    <option value="{{ $article->id }}" {{ old('spotlight_article_id', $settings->spotlight_article_id) == $article->id ? 'selected' : '' }}>
                                        {{ $article->title }} ({{ optional($article->articleCategory)->category ?? 'Uncategorised' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Homepage Video Selection</h5>
                    <p class="text-muted">Choose two different videos from the library. Their homepage thumbnails will link to the GCNS 2026 landing page.</p>
                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="video_one_id">Homepage Video 1</label>
                            <select class="form-select" id="video_one_id" name="video_one_id">
                                <option value="">No video selected</option>
                                @foreach ($videos->where('is_active', true) as $video)
                                    <option value="{{ $video->id }}" {{ old('video_one_id', $settings->video_one_id) == $video->id ? 'selected' : '' }}>
                                        {{ $video->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-lg-6">
                            <label class="form-label" for="video_two_id">Homepage Video 2</label>
                            <select class="form-select" id="video_two_id" name="video_two_id">
                                <option value="">No video selected</option>
                                @foreach ($videos->where('is_active', true) as $video)
                                    <option value="{{ $video->id }}" {{ old('video_two_id', $settings->video_two_id) == $video->id ? 'selected' : '' }}>
                                        {{ $video->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Homepage Selections</button>
                    </div>
                </div>
            </div>
        </section>
    </form>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Video Library</h5>
                <p class="text-muted">Upload an MP4 or register a video already hosted on the ORCA server. A thumbnail is required for every video so admins can identify it in the selection list.</p>

                <form method="POST" action="{{ route('admin.homepage.videos.store') }}" enctype="multipart/form-data" class="row g-3 border rounded p-3 mb-4">
                    @csrf
                    <div class="col-12 col-lg-5">
                        <label class="form-label" for="video-title">Video title</label>
                        <input class="form-control" id="video-title" type="text" name="title" value="{{ old('title') }}" required maxlength="180">
                    </div>
                    <div class="col-12 col-lg-3">
                        <label class="form-label" for="source-type">Video source</label>
                        <select class="form-select" id="source-type" name="source_type" required>
                            <option value="upload" {{ old('source_type', 'upload') === 'upload' ? 'selected' : '' }}>Upload MP4</option>
                            <option value="hosted" {{ old('source_type') === 'hosted' ? 'selected' : '' }}>Existing server URL</option>
                        </select>
                    </div>
                    <div class="col-12 col-lg-4" id="video-file-field">
                        <label class="form-label" for="video-file">MP4 file (max 128 MB)</label>
                        <input class="form-control" id="video-file" type="file" name="video_file" accept="video/mp4">
                    </div>
                    <div class="col-12" id="video-url-field" style="display:none">
                        <label class="form-label" for="video-url">Existing video URL or site-relative path</label>
                        <input class="form-control" id="video-url" type="text" name="video_url" value="{{ old('video_url') }}" placeholder="https://orcasia.org/storage/videos/conference.mp4">
                    </div>
                    <div class="col-12 col-lg-6">
                        <label class="form-label" for="video-thumbnail">Preview thumbnail (JPG, PNG or WebP)</label>
                        <input class="form-control" id="video-thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add to Video Library</button>
                    </div>
                </form>

                <div class="row g-3">
                    @forelse ($videos as $video)
                        <div class="col-12 col-md-6 col-xl-4">
                            <div class="card h-100 border">
                                @if ($video->thumbnail_src)
                                    <img src="{{ $video->thumbnail_src }}" alt="{{ $video->title }}" class="card-img-top" style="height:190px;object-fit:cover">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light text-secondary" style="height:190px">
                                        <i class="bi bi-camera-video" style="font-size:3rem"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title pt-0">{{ $video->title }}</h6>
                                    <small class="text-muted">{{ $video->source_type === 'upload' ? 'Uploaded MP4' : 'Hosted video' }}</small>
                                    @if ($video->source_type === 'upload' && $video->video_src)
                                        <video class="w-100 mt-2" controls preload="none" style="max-height:150px">
                                            <source src="{{ $video->video_src }}" type="video/mp4">
                                        </video>
                                    @elseif ($video->video_src)
                                        <a class="d-block mt-2" href="{{ $video->video_src }}" target="_blank" rel="noopener">Open hosted video</a>
                                    @endif
                                </div>
                                <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                                    <span class="badge {{ $video->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $video->is_active ? 'Active' : 'Inactive' }}</span>
                                    <form method="POST" action="{{ route('admin.homepage.videos.destroy', $video->id) }}" onsubmit="return confirm('Remove this video from the library?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><p class="text-muted mb-0">No videos have been added yet.</p></div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@section('scripts')
<script>
    (function () {
        var source = document.getElementById('source-type');
        var fileField = document.getElementById('video-file-field');
        var urlField = document.getElementById('video-url-field');
        var fileInput = document.getElementById('video-file');
        var urlInput = document.getElementById('video-url');

        function toggleVideoSource() {
            var hosted = source.value === 'hosted';
            fileField.style.display = hosted ? 'none' : '';
            urlField.style.display = hosted ? '' : 'none';
            fileInput.required = !hosted;
            urlInput.required = hosted;
        }

        source.addEventListener('change', toggleVideoSource);
        toggleVideoSource();

        if (window.Choices) {
            document.querySelectorAll('select[name="featured_article_id"], select[name="spotlight_article_id"], select[name="video_one_id"], select[name="video_two_id"]').forEach(function (element) {
                new Choices(element, {
                    searchEnabled: true,
                    itemSelectText: '',
                    shouldSort: false,
                    placeholder: true,
                    searchPlaceholderValue: 'Type to search...'
                });
            });
        }
    })();
</script>
@endsection
