@extends('admin')
@section('title', 'Province Metadata | Organisation for Research on China and Asia')
@section('meta_keywords', 'ORCA')
@section('meta_description', 'ORCA')
@section('content')
<main id="main" class="main">
    {{-- Add Province Metadata --}}
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <h5 class="card-title">Add Province Metadata</h5>
                </div>
                <form class="row g-3" method="POST"
                    action="{{ url('yn-admin/province/meta') }}">
                    @csrf
                    <div class="col-12 col-md-6">
                        <label class="form-label">Province</label>
                        <select name="province_id" id="province_id" class="form-select" required>
                            <option value="">Select Province</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province->id }}"
                                    {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                    {{ $province->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Meta Key</label>
                        <input type="text" class="form-control"
                            name="meta_key" value="{{ old('meta_key') }}"
                            placeholder="e.g. Population, Capital, Economy" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" name="meta_description"
                            rows="4" required>{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="text-start">
                        <button type="submit" class="btn btn-primary">Add</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </section>    
    
    {{-- Province Metadata Listing --}}
    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="card-title">Province Metadata</h5>
                    <span class="text-muted">
                        Total Provinces: {{ $provinces->total() }}
                    </span>
                </div>
                {{-- Search --}}
                <form method="GET"
                    action="{{ route('province.meta.index') }}"
                    class="row g-2 mb-4">
                    <div class="col-md-5">
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search province..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>
                        <a href="{{ route('province.meta.index') }}"
                            class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>
                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="20%">Province</th>
                                <th width="20%">Meta Key</th>
                                <th>Meta Description</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($provinces as $index => $province)
                                @if($province->meta->count() > 0)
                                    @foreach($province->meta as $meta)
                                        <tr>
                                            @if($loop->first)
                                                <td rowspan="{{ $province->meta->count() }}">
                                                    {{ $provinces->firstItem() + $index }}
                                                </td>
                                                <td rowspan="{{ $province->meta->count() }}">
                                                    <strong>{{ $province->name }}</strong>
                                                </td>
                                            @endif
                                            <td>{{ $meta->meta_key }}</td>
                                            <td style="min-width:300px;">
                                                {{ $meta->meta_description }}
                                            </td>
                                            <td>
                                                <button type="button"
                                                    class="btn btn-primary btn-sm rounded-pill"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editMetaModal{{ $meta->id }}">
                                                    Edit
                                                </button>
                                                <button type="button"
                                                    class="btn btn-danger btn-sm rounded-pill"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteMetaModal{{ $meta->id }}">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>{{ $provinces->firstItem() + $index }}</td>
                                        <td>
                                            <strong>{{ $province->name }}</strong>
                                        </td>
                                        <td colspan="2">
                                            <span class="text-muted">
                                                No metadata added yet.
                                            </span>
                                        </td>
                                        <td>
                                            <button type="button"
                                                class="btn btn-success btn-sm rounded-pill"
                                                onclick="selectProvince({{ $province->id }})">
                                                Add Metadata
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No provinces found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                    <div class="text-muted mb-2">
                        Showing {{ $provinces->firstItem() ?? 0 }}
                        to {{ $provinces->lastItem() ?? 0 }}
                        of {{ $provinces->total() }} provinces
                    </div>
                    <div>
                        {{ $provinces->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Edit and Delete Modals --}}
    @foreach($provinces as $province)
        @foreach($province->meta as $meta)
            {{-- Edit Modal --}}
            <div class="modal fade"
                id="editMetaModal{{ $meta->id }}"
                tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form method="POST"
                            action="{{ route('province.meta.update', $meta->id) }}">
                            @csrf
                            <input type="hidden"
                                name="province_id"
                                value="{{ $province->id }}">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Province Metadata</h5>
                                <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Province</label>
                                    <input type="text" class="form-control"
                                        value="{{ $province->name }}" disabled>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Meta Key</label>
                                    <input type="text" name="meta_key"
                                        class="form-control"
                                        value="{{ $meta->meta_key }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Meta Description</label>
                                    <textarea name="meta_description"
                                        class="form-control" rows="5"
                                        required>{{ $meta->meta_description }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- Delete Modal --}}
            <div class="modal fade"
                id="deleteMetaModal{{ $meta->id }}"
                tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST"
                            action="{{ route('province.meta.delete', $meta->id) }}">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title">Delete Province Metadata</h5>
                                <button type="button" class="btn-close"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete
                                <strong>{{ $meta->meta_key }}</strong>
                                for <strong>{{ $province->name }}</strong>?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">
                                    Delete
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endforeach
</main>
<script>
    function selectProvince(provinceId) {
        document.getElementById('province_id').value = provinceId;
        document.getElementById('province_id').scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }
</script>
@endsection