@extends('admin')
@section('title', 'Event Speakers | ORCA')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Event Speakers</h1>
        <p>Select an event to view, add or edit its speakers. Speaker details are reused from ORCA's existing Authors profiles.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ url('yn-admin/event-page-speakers') }}" class="row align-items-end g-3 pt-3">
                    <div class="col-md-9">
                        <label class="form-label" for="event_id">Choose an event</label>
                        <select class="form-select" id="event_id" name="event_id" required>
                            <option value="">Select an event</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ (string) request('event_id') === (string) $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Load Event</button>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedEvent)
            @php $selectedIds = $selectedEvent->eventSpeakers->pluck('id')->map(function ($id) { return (string) $id; })->all(); @endphp
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $selectedEvent->title }}</h5>
                    <p class="text-muted small">Event #{{ $selectedEvent->id }}</p>

                    <form method="POST" action="{{ url('yn-admin/event-page-speakers/' . $selectedEvent->id) }}">
                        @csrf
                        @method('PUT')
                        <label class="form-label" for="speakers-{{ $selectedEvent->id }}">Select authors as speakers</label>
                        <select class="form-select" id="speakers-{{ $selectedEvent->id }}" name="speaker_ids[]" multiple size="10">
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ in_array((string) $author->id, $selectedIds, true) ? 'selected' : '' }}>
                                    {{ $author->name }}{{ $author->meta ? ' — profile available' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-2">Use Ctrl (Windows) or Command (Mac) to select multiple authors. Save with no authors selected to remove all speakers from this event.</small>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Save Speakers</button>
                        </div>
                    </form>

                    <hr>
                    <h6 class="mb-3">Currently assigned speakers</h6>
                    @if($selectedEvent->eventSpeakers->isNotEmpty())
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($selectedEvent->eventSpeakers as $speaker)
                                <div class="d-flex align-items-center gap-2">
                                    @if($speaker->meta && $speaker->meta->avatar)
                                        <img src="{{ asset('images/author/' . $speaker->meta->avatar) }}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:50%">
                                    @endif
                                    <span>{{ $speaker->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">No speakers have been assigned to this event yet. Select authors above to add them.</p>
                    @endif
                </div>
            </div>
        @elseif($events->isEmpty())
            <div class="alert alert-info mt-4">No articles in the Events category (category ID 31) were found.</div>
        @else
            <p class="text-muted mt-3">Choose an event above to manage its speakers.</p>
        @endif
    </section>
</main>
@endsection
