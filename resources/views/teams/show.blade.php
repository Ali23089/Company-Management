@extends('layouts.app')

@section('title', $team->name)

@section('content')
<a href="{{ route('teams.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Teams
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle p-3 me-3" style="background-color:rgba(111,66,193,.1)">
                <i class="bi bi-people fs-4" style="color:#6f42c1"></i>
            </div>
            <div>
                <h3 class="mb-0 fw-bold">{{ $team->name }}</h3>
                <span class="text-muted small">
                    <i class="bi bi-diagram-3 me-1"></i>
                    <a href="{{ route('departments.show', $team->department) }}" class="text-decoration-none text-muted">
                        {{ $team->department->name }}
                    </a>
                </span>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-sm-4">
                <div class="detail-label">Team ID</div>
                <div class="detail-value">#{{ $team->id }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Department</div>
                <div class="detail-value">{{ $team->department->name }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Total Employees</div>
                <div class="detail-value">{{ $team->employees->count() }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Created At</div>
                <div class="detail-value">{{ $team->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-secondary"></i>Employees in this Team</h5>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Hire Date</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($team->employees as $employee)
                    <tr>
                        <td class="ps-4 text-muted">{{ $employee->id }}</td>
                        <td class="fw-semibold">{{ $employee->name }}</td>
                        <td class="text-muted">{{ $employee->email }}</td>
                        <td>{{ $employee->hire_date->format('d M Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No employees in this team.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
