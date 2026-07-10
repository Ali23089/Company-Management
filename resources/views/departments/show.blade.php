@extends('layouts.app')

@section('title', $department->name)

@section('content')
<a href="{{ route('departments.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Departments
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-diagram-3 fs-4 text-danger"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $department->name }}</h3>
                    <span class="text-muted small">
                        <i class="bi bi-geo-alt me-1"></i>
                        <a href="{{ route('offices.show', $department->office) }}" class="text-decoration-none text-muted">
                            {{ $department->office->name }}
                        </a>
                    </span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('departments.edit', $department) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this department? All associated teams and employees will be deleted!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-sm-3">
                <div class="detail-label">Department ID</div>
                <div class="detail-value">#{{ $department->id }}</div>
            </div>
            <div class="col-sm-3">
                <div class="detail-label">Office</div>
                <div class="detail-value">{{ $department->office->name }}</div>
            </div>
            <div class="col-sm-3">
                <div class="detail-label">Total Teams</div>
                <div class="detail-value">{{ $department->teams->count() }}</div>
            </div>
            <div class="col-sm-3">
                <div class="detail-label">Total Employees</div>
                <div class="detail-value">{{ $department->employees->count() }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3"><i class="bi bi-people me-2 text-secondary"></i>Teams</h5>
<div class="card mb-4">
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
                    @forelse($department->teams as $team)
                    <tr>
                        <td class="ps-4 text-muted">{{ $team->id }}</td>
                        <td class="fw-semibold">{{ $team->name }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No teams found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-secondary"></i>Employees</h5>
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
                    @forelse($department->employees as $employee)
                    <tr>
                        <td class="ps-4 text-muted">{{ $employee->id }}</td>
                        <td class="fw-semibold">{{ $employee->name }}</td>
                        <td class="text-muted">{{ $employee->email }}</td>
                        <td>{{ $employee->hire_date->format('d M Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
