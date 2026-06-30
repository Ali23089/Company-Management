@extends('layouts.app')

@section('title', 'Teams')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-purple" style="color:#6f42c1"></i>Teams</h2>
        <p class="text-muted mb-0 small">All teams across departments</p>
    </div>
    <span class="badge fs-6" style="background-color:#6f42c1">{{ $teams->count() }} total</span>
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
                            <a href="{{ route('teams.show', $team) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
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
