@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2" style="color:#20c997"></i>Employees</h2>
        <p class="text-muted mb-0 small">All employees in the organization</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge fs-6 me-2" style="background-color:#20c997;color:#fff">{{ $employees->count() }} total</span>
        <a href="{{ route('employees.create') }}" class="btn text-white" style="background-color:#20c997">
            <i class="bi bi-plus-lg me-1"></i>Add Employee
        </a>
    </div>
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
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-secondary" title="View Details">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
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
