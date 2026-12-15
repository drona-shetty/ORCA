@extends('admin')
@section('title', 'Event Speakers | ORCA')

@section('content')
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Event Speakers</h1>
        <p>Select speakers from ORCA's existing Authors list. Their profile information is reused automatically.</p>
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
        @forelse($events as $event)
            @php $selectedIds = $event->eventSpeakers->pluck('id')->map(function ($id) { return (string) $id; })->all(); @endphp
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-1">{{ $event->title }}</h5>
                    <p class="text-muted small">Event #{{ $event->id }}</p>
                    <form method="POST" action="{{ url('yn-admin/event-page-speakers/' . $event->id) }}">
                        @csrf
                        @method('PUT')
                        <label class="form-label" for="speakers-{{ $event->id }}">Select authors as speakers</label>
                        <select class="form-select" id="speakers-{{ $event->id }}" name="speaker_ids[]" multiple size="8">
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ in_array((string) $author->id, $selectedIds, true) ? 'selected' : '' }}>
                                    {{ $author->name }}{{ $author->meta ? ' — profile available' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-2">Use Ctrl (Windows) or Command (Mac) to select multiple authors. The selection order in this list is used for display order.</small>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Save Speakers</button>
                        </div>
                    </form>
                    @if($event->eventSpeakers->isNotEmpty())
                        <hr>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach($event->eventSpeakers as $speaker)
                                <div class="d-flex align-items-center gap-2">
                                    @if($speaker->meta && $speaker->meta->avatar)
                                        <img src="{{ asset('images/author/' . $speaker->meta->avatar) }}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:50%">
                                    @endif
                                    <span>{{ $speaker->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="alert alert-info">No articles in the Events category (category ID 31) were found.</div>
        @endforelse
    </section>
</main>
@endsection
