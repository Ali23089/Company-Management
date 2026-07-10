@extends('layouts.app')

@section('title', 'Teams')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-people me-2" style="color:#6f42c1"></i>Teams</h2>
        <p class="text-muted mb-0 small">All teams across departments</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge bg-secondary-subtle text-secondary border fs-6 me-2">{{ $teams->count() }} total</span>
        <a href="{{ route('teams.create') }}" class="btn text-white" style="background-color:#6f42c1">
            <i class="bi bi-plus-lg me-1"></i>Add Team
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
                        <th>Department</th>
                        <th>Employees</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teams as $team)
                    <tr>
                        <td class="ps-4 text-muted">{{ $team->id }}</td>
                        <td class="fw-semibold">{{ $team->name }}</td>
                        <td>
                            <a href="{{ route('departments.show', $team->department) }}" class="text-decoration-none">
                                {{ $team->department->name }}
                            </a>
                        </td>
                        <td><span class="badge bg-secondary">{{ $team->employees->count() }}</span></td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-secondary" title="View Details">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a href="{{ route('teams.edit', $team) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <form action="{{ route('teams.destroy', $team) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this team? Associated employees will be set to no team.')">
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
                        <td colspan="5" class="text-center text-muted py-4">No teams found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
