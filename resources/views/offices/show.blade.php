@extends('layouts.app')

@section('title', $office->name)

@section('content')
<a href="{{ route('offices.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Offices
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-geo-alt fs-4 text-success"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $office->name }}</h3>
                    <span class="text-muted small">{{ $office->address }}</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('offices.edit', $office) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('offices.destroy', $office) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this office? All associated departments, teams, and employees will be deleted!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-sm-4">
                <div class="detail-label">Office ID</div>
                <div class="detail-value">#{{ $office->id }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Company</div>
                <div class="detail-value">
                    <a href="{{ route('companies.show', $office->company) }}" class="text-decoration-none">
                        {{ $office->company->name }}
                    </a>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Total Departments</div>
                <div class="detail-value">{{ $office->departments->count() }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Created At</div>
                <div class="detail-value">{{ $office->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2 text-secondary"></i>Departments</h5>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($office->departments as $department)
                    <tr>
                        <td class="ps-4 text-muted">{{ $department->id }}</td>
                        <td class="fw-semibold">{{ $department->name }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No departments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
