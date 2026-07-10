@extends('layouts.app')

@section('title', $employee->name)

@section('content')
<a href="{{ route('employees.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Employees
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 text-white fw-bold fs-4"
                     style="width:60px;height:60px;background-color:#20c997;flex-shrink:0;">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $employee->name }}</h3>
                    <span class="text-muted small">{{ $employee->email }}</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded">
                    <h6 class="fw-bold text-muted mb-3 small text-uppercase">Personal Info</h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="detail-label">Employee ID</div>
                            <div class="detail-value">#{{ $employee->id }}</div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Hire Date</div>
                            <div class="detail-value">{{ $employee->hire_date->format('d M Y') }}</div>
                        </div>
                        <div class="col-12">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">{{ $employee->email }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 bg-light rounded">
                    <h6 class="fw-bold text-muted mb-3 small text-uppercase">Organisation</h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="detail-label">Designation</div>
                            <div class="detail-value">
                                <a href="{{ route('designations.show', $employee->designation) }}" class="text-decoration-none">
                                    {{ $employee->designation->title }}
                                </a>
                                <span class="ms-1 badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                    {{ $employee->designation->level }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Department</div>
                            <div class="detail-value">
                                <a href="{{ route('departments.show', $employee->department) }}" class="text-decoration-none">
                                    {{ $employee->department->name }}
                                </a>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Team</div>
                            <div class="detail-value">
                                @if($employee->team)
                                    <a href="{{ route('teams.show', $employee->team) }}" class="text-decoration-none">
                                        {{ $employee->team->name }}
                                    </a>
                                @else
                                    <span class="text-muted fst-italic">No Team</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Office</div>
                            <div class="detail-value">
                                <a href="{{ route('offices.show', $employee->department->office) }}" class="text-decoration-none">
                                    {{ $employee->department->office->name }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
