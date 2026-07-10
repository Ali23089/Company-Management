@extends('layouts.app')

@section('title', $designation->title)

@section('content')
<a href="{{ route('designations.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Designations
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="bi bi-award fs-4 text-warning"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $designation->title }}</h3>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">{{ $designation->level }}</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('designations.edit', $designation) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('designations.destroy', $designation) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this designation?')">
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
                <div class="detail-label">Designation ID</div>
                <div class="detail-value">#{{ $designation->id }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Level</div>
                <div class="detail-value">{{ $designation->level }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Total Employees</div>
                <div class="detail-value">{{ $designation->employees->count() }}</div>
            </div>
            <div class="col-sm-4">
                <div class="detail-label">Created At</div>
                <div class="detail-value">{{ $designation->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="fw-bold mb-3"><i class="bi bi-person-badge me-2 text-secondary"></i>Employees with this Designation</h5>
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
                    @forelse($designation->employees as $employee)
                    <tr>
                        <td class="ps-4 text-muted">{{ $employee->id }}</td>
                        <td class="fw-semibold">{{ $employee->name }}</td>
                        <td class="text-muted">{{ $employee->email }}</td>
                        <td>{{ $employee->hire_date->format('d M Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No employees with this designation.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
