@extends('layouts.app')

@section('title', 'Register Employee')

@section('content')
<a href="{{ route('employees.index') }}" class="back-link text-decoration-none text-muted mb-3 d-inline-block">
    <i class="bi bi-arrow-left me-1"></i>Back to Employees
</a>

<div class="card">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2 text-primary"></i>Register Employee</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">Full Name</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. John Doe" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="e.g. john.doe@company.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="hire_date" class="form-label fw-semibold">Hire Date</label>
                    <input type="date" class="form-control @error('hire_date') is-invalid @enderror" id="hire_date" name="hire_date" value="{{ old('hire_date', date('Y-m-d')) }}" required>
                    @error('hire_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="designation_id" class="form-label fw-semibold">Designation</label>
                    <select class="form-select @error('designation_id') is-invalid @enderror" id="designation_id" name="designation_id" required>
                        <option value="" disabled selected>Select Designation</option>
                        @foreach($designations as $designation)
                            <option value="{{ $designation->id }}" {{ old('designation_id') == $designation->id ? 'selected' : '' }}>
                                {{ $designation->title }} ({{ $designation->level }})
                            </option>
                        @endforeach
                    </select>
                    @error('designation_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="department_id" class="form-label fw-semibold">Department</label>
                    <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                        <option value="" disabled selected>Select Department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->office->company->name }} - {{ $department->office->name }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="team_id" class="form-label fw-semibold">Team <span class="text-muted small fw-normal">(Optional)</span></label>
                    <select class="form-select @error('team_id') is-invalid @enderror" id="team_id" name="team_id">
                        <option value="" selected>No Team (Standalone)</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" data-department="{{ $team->department_id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                                {{ $team->name }} (Department: {{ $team->department->name }})
                            </option>
                        @endforeach
                    </select>
                    @error('team_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Register Employee</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deptSelect = document.getElementById('department_id');
        const teamSelect = document.getElementById('team_id');

        function filterTeams() {
            const selectedDept = deptSelect.value;
            let firstVisible = true;
            
            for (let option of teamSelect.options) {
                if (option.value === '') continue; // Skip placeholder
                
                const teamDept = option.getAttribute('data-department');
                if (teamDept === selectedDept) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                    if (option.selected) {
                        teamSelect.value = ''; // Reset if it was hidden
                    }
                }
            }
        }

        deptSelect.addEventListener('change', filterTeams);
        
        // Run once on load to filter if department is old-selected
        if (deptSelect.value) {
            filterTeams();
        }
    });
</script>
@endsection
