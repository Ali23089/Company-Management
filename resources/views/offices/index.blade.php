@extends('layouts.app')

@section('title', 'Offices')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-geo-alt me-2 text-success"></i>Offices</h2>
        <p class="text-muted mb-0 small">All office locations</p>
    </div>
    <span class="badge bg-success fs-6">{{ $offices->count() }} total</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Company</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offices as $office)
                    <tr>
                        <td class="ps-4 text-muted">{{ $office->id }}</td>
                        <td class="fw-semibold">{{ $office->name }}</td>
                        <td class="text-muted">{{ $office->address }}</td>
                        <td>
                            <a href="{{ route('companies.show', $office->company) }}" class="text-decoration-none">
                                {{ $office->company->name }}
                            </a>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('offices.show', $office) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No offices found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
