@extends('admin')
@section('title', 'Event Page Speakers | ORCA')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Event Page Speakers</h1>
        <p>Manage speakers displayed on individual ORCA event pages.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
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
                <h5 class="card-title">Add Speaker</h5>
                <form class="row g-3" method="POST" action="{{ url('yn-admin/event-page-speakers') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="col-12">
                        <label class="form-label" for="article_id">Event</label>
                        <select class="form-select" id="article_id" name="article_id" required>
                            <option value="">Select an event</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ old('article_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="name">Speaker name</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name') }}" required maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="designation">Designation</label>
                        <input class="form-control" id="designation" name="designation" value="{{ old('designation') }}" maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="organisation">Organisation</label>
                        <input class="form-control" id="organisation" name="organisation" value="{{ old('organisation') }}" maxlength="255">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="sequence_no">Display order</label>
                        <input class="form-control" type="number" min="0" id="sequence_no" name="sequence_no" value="{{ old('sequence_no', 0) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="image">Photograph</label>
                        <input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">JPG, PNG or WEBP; max 5 MB.</small>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="biography">Biography</label>
                        <textarea class="form-control" id="biography" name="biography" rows="4">{{ old('biography') }}</textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Add Speaker</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Existing Speakers</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Photograph</th>
                                <th>Speaker</th>
                                <th>Event</th>
                                <th>Organisation</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($speakers as $speaker)
                                <tr>
                                    <td>{{ $speaker->sequence_no }}</td>
                                    <td>
                                        @if($speaker->image)
                                            <img src="{{ asset('storage/' . $speaker->image) }}" alt="{{ $speaker->name }}" style="width:64px;height:64px;object-fit:cover;">
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $speaker->name }}</strong>
                                        @if($speaker->designation)
                                            <div class="text-muted small">{{ $speaker->designation }}</div>
                                        @endif
                                    </td>
                                    <td>{{ optional($speaker->article)->title ?? 'Event unavailable' }}</td>
                                    <td>{{ $speaker->organisation ?: '—' }}</td>
                                    <td class="text-nowrap">
                                        <a class="btn btn-sm btn-primary" href="{{ url('yn-admin/event-page-speakers/' . $speaker->id . '/edit') }}">Edit</a>
                                        <form class="d-inline" method="POST" action="{{ url('yn-admin/event-page-speakers/' . $speaker->id) }}" onsubmit="return confirm('Delete this speaker?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No event speakers have been added yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $speakers->links() }}
            </div>
        </div>
    </section>
</main>
@endsection
