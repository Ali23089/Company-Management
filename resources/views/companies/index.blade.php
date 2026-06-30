@extends('layouts.app')

@section('title', 'Companies')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-buildings me-2 text-primary"></i>Companies</h2>
        <p class="text-muted mb-0 small">All registered companies</p>
    </div>
    <span class="badge bg-primary fs-6">{{ $companies->count() }} total</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Industry</th>
                        <th>Offices</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td class="ps-4 text-muted">{{ $company->id }}</td>
                        <td class="fw-semibold">{{ $company->name }}</td>
                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                {{ $company->industry }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $company->offices->count() }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No companies found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
