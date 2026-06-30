@extends('layouts.app')

@section('title', 'Designations')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-award me-2 text-warning"></i>Designations</h2>
        <p class="text-muted mb-0 small">All job designations</p>
    </div>
    <span class="badge bg-warning text-dark fs-6">{{ $designations->count() }} total</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Title</th>
                        <th>Level</th>
                        <th>Employees</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($designations as $designation)
                    <tr>
                        <td class="ps-4 text-muted">{{ $designation->id }}</td>
                        <td class="fw-semibold">{{ $designation->title }}</td>
                        <td>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                {{ $designation->level }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $designation->employees->count() }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('designations.show', $designation) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No designations found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
