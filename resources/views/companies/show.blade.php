@extends('layouts.app')

@section('title', $company->name)

@section('content')
<a href="{{ route('companies.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Companies
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-buildings fs-4 text-primary"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $company->name }}</h3>
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">{{ $company->industry }}</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('companies.edit', $company) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this company? All associated offices, departments, teams, and employees will be deleted!')">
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
                <div class="detail-label">Company ID</div>
                <div class="detail-value">#{{ $company->id }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Industry</div>
                <div class="detail-value">{{ $company->industry }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Total Offices</div>
                <div class="detail-value">{{ $company->offices->count() }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Created At</div>
                <div class="detail-value">{{ $company->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2 text-secondary"></i>Offices</h5>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($company->offices as $office)
                    <tr>
                        <td class="ps-4 text-muted">{{ $office->id }}</td>
                        <td class="fw-semibold">{{ $office->name }}</td>
                        <td class="text-muted">{{ $office->address }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('offices.show', $office) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No offices found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
