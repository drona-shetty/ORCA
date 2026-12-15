@extends('admin')
@section('title', 'Edit Event Speaker | ORCA')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Edit Event Speaker</h1>
        <p>Update the speaker details and event assignment.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Speaker Details</h5>
                <form class="row g-3" method="POST" action="{{ url('yn-admin/event-page-speakers/' . $speaker->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="col-12">
                        <label class="form-label" for="article_id">Event</label>
                        <select class="form-select" id="article_id" name="article_id" required>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('article_id', $speaker->article_id) == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="name">Speaker name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $speaker->name) }}" required maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="designation">Designation</label>
                        <input class="form-control" id="designation" name="designation" value="{{ old('designation', $speaker->designation) }}" maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="organisation">Organisation</label>
                        <input class="form-control" id="organisation" name="organisation" value="{{ old('organisation', $speaker->organisation) }}" maxlength="255">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="sequence_no">Display order</label>
                        <input class="form-control" type="number" min="0" id="sequence_no" name="sequence_no" value="{{ old('sequence_no', $speaker->sequence_no) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="image">Photograph</label>
                        <input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Leave blank to keep the current photograph.</small>
                    </div>
                    @if($speaker->image)
                        <div class="col-12">
                            <img src="{{ asset('storage/' . $speaker->image) }}" alt="{{ $speaker->name }}" style="width:120px;height:120px;object-fit:cover;">
                        </div>
                    @endif
                    <div class="col-12">
                        <label class="form-label" for="biography">Biography</label>
                        <textarea class="form-control" id="biography" name="biography" rows="5">{{ old('biography', $speaker->biography) }}</textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="{{ url('yn-admin/event-page-speakers') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection
