@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2 text-teal" style="color:#20c997"></i>Employees</h2>
        <p class="text-muted mb-0 small">All employees in the organization</p>
    </div>
    <span class="badge fs-6" style="background-color:#20c997">{{ $employees->count() }} total</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Team</th>
                        <th>Designation</th>
                        <th>Hire Date</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td class="ps-4 text-muted">{{ $employee->id }}</td>
                        <td class="fw-semibold">{{ $employee->name }}</td>
                        <td class="text-muted small">{{ $employee->email }}</td>
                        <td>
                            <a href="{{ route('departments.show', $employee->department) }}" class="text-decoration-none">
                                {{ $employee->department->name }}
                            </a>
                        </td>
                        <td>
                            @if($employee->team)
                                <a href="{{ route('teams.show', $employee->team) }}" class="text-decoration-none">
                                    {{ $employee->team->name }}
                                </a>
                            @else
                                <span class="text-muted fst-italic">No Team</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                {{ $employee->designation->title }}
                            </span>
                        </td>
                        <td class="small">{{ $employee->hire_date->format('d M Y') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No employees found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
