@extends('admin')
@section('title','ORCA | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA')
@section('meta_description', 'ORCA')

@section('content')
<!-- Start #main -->
<main id="main" class="main">
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <h5 class="card-title">Add Article</h5>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="row g-3" id="article" enctype="multipart/form-data" method="POST" action="{{url('yn-admin/articles')}}">
                    @csrf
                    <div class="col-12 col-md-6">
                        <label for="#title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="subtitle" class="form-label">Subtitle</label>
                        <input
                            type="text"
                            class="form-control"
                            id="subtitle"
                            name="subtitle"
                            value="{{ old('subtitle') }}"
                        >
                    </div>                    
                    <div class="col-12 col-md-6 th_input">
                        <label for="#formFile" class="form-label">Thumbnail Image</label>
                        <input accept="image/*" class="form-control" type="file" id="formFile" name="title_image">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="#caption" class="form-label">Image Caption</label>
                        <input type="text" class="form-control" id="caption" name="image_caption">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="#category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required="">
                            @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->category}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="#tag_multiSelect" class="form-label">Tags</label>
                        <select class="form-select" id="tag_multiSelect" name="tags[]" required="" multiple>
                            @foreach($tags as $tag)
                            <option value="{{$tag->id}}">{{$tag->tag}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 col-12">
                        <label for="#date" class="form-label">Date Added</label>
                        <input type="date" class="form-control" id="date" name="created_at">
                    </div>
                    <div class="col-md-6 col-12">
                        <label for="#keywords" class="form-label">Keywords</label>
                        <input type="text" class="form-control" id="keywords" name="keywords">
                    </div>
                    <div class="col-12 col-md-6 th_input_half">
                        <label for="#formFile1" class="form-label">Half Image (only for BG)</label>
                        <input accept="image/*" class="form-control" type="file" id="formFile1" name="half_image">
                    </div>
                    <div class="col-12 col-md-6 th_input_content">
                        <label for="#formFile2" class="form-label">Content Image (only for BG)</label>
                        <input accept="image/*" class="form-control" type="file" id="formFile2" name="content_image">
                    </div>
                    <div class="col-12">
                        <label for="#introduction" class="form-label">Synopsis</label>
                        <textarea id="introduction" name="introduction" class="form-control" style="height: 100px"></textarea>
                    </div>
                    <div><h4>Only for Special Reports</h4></div>
                    <div class="col-12 col-md-6">
                        <label for="p_color" class="form-label">Paragraph Text Color</label>
                        <input type="color" class="form-control form-control-color" id="p_color" name="p_color" value="#ffffff">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="a_color" class="form-label">Background Color</label>
                        <input type="color" class="form-control form-control-color" id="a_color" name="a_color" value="#e41e25">
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="section_bg" class="form-label">Section & Overlay Start Color</label>
                        <input type="color" class="form-control form-control-color" id="section_bg" name="section_bg" value="#000000">
                    </div>
                    <div class="col-12">
                        <label for="#content" class="form-label">Article</label>
                        <textarea id="content" name="content" class="tinymce-editor form-control"></textarea>
                    </div>                    
                    <div class="col-12">
                        <label for="author_multiSelect" class="form-label">
                            Author(s)
                        </label>

                        <select
                            class="form-select"
                            id="author_multiSelect"
                            name="author_id[]"
                            required
                            multiple
                        >
                            @foreach ($authors as $author)
                                <option
                                    value="{{ $author->id }}"
                                    {{ $author->id == Auth::id() ? 'selected' : '' }}
                                >
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted">
                            Select one or more authors. For event articles, these authors
                            will appear in the Speakers section.
                        </small>
                    </div>
                    <input type="hidden" name="status" value="approved">
                    <input type="hidden" name="wordcount" id="wordcount" value="0">
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Publish</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
<!-- End #main -->
@endsection