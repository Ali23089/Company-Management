@extends('layouts.app')

@section('title', 'Offices')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="mb-0 fw-bold"><i class="bi bi-geo-alt me-2 text-success"></i>Offices</h2>
        <p class="text-muted mb-0 small">All office locations</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span class="badge bg-secondary-subtle text-secondary border fs-6 me-2">{{ $offices->count() }} total</span>
        <a href="{{ route('offices.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>Add Office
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
                        <th>Address</th>
                        <th>Company</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offices as $office)
                    <tr>
                        <td class="ps-4 text-muted">{{ $office->id }}</td>
                        <td class="fw-semibold">{{ $office->name }}</td>
                        <td class="text-muted">{{ $office->address }}</td>
                        <td>
                            <a href="{{ route('companies.show', $office->company) }}" class="text-decoration-none">
                                {{ $office->company->name }}
                            </a>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('offices.show', $office) }}" class="btn btn-sm btn-outline-success" title="View Details">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                                <a href="{{ route('offices.edit', $office) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <form action="{{ route('offices.destroy', $office) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this office? All associated departments, teams, and employees will be deleted!')">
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
                        <td colspan="5" class="text-center text-muted py-4">No offices found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
