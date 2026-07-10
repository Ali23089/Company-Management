@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
<a href="{{ route('departments.show', $department) }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Department Details
</a>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Department</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('departments.update', $department) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="office_id" class="form-label fw-semibold">Office Location</label>
                        <select class="form-select @error('office_id') is-invalid @enderror" id="office_id" name="office_id" required>
                            @foreach($offices as $office)
                                <option value="{{ $office->id }}" {{ old('office_id', $department->office_id) == $office->id ? 'selected' : '' }}>
                                    {{ $office->company->name }} - {{ $office->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('office_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Department Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $department->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('departments.show', $department) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
