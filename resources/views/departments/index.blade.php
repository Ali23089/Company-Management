@extends('layouts.app')

@section('title', 'Departments')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-diagram-3 me-2 text-danger"></i>Departments</h2>
        <p class="text-muted mb-0 small">All departments across offices</p>
    </div>
    <span class="badge bg-danger fs-6">{{ $departments->count() }} total</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Office</th>
                        <th>Employees</th>
                        <th>Teams</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $department)
                    <tr>
                        <td class="ps-4 text-muted">{{ $department->id }}</td>
                        <td class="fw-semibold">{{ $department->name }}</td>
                        <td>
                            <a href="{{ route('offices.show', $department->office) }}" class="text-decoration-none">
                                {{ $department->office->name }}
                            </a>
                        </td>
                        <td><span class="badge bg-secondary">{{ $department->employees->count() }}</span></td>
                        <td><span class="badge bg-secondary">{{ $department->teams->count() }}</span></td>
                        <td class="text-end pe-4">
                            <a href="{{ route('departments.show', $department) }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No departments found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
