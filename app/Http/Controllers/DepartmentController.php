<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Office;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::with(['office', 'teams', 'employees'])->get();

        return view('departments.index', compact('departments'));
    }

    public function create(): View
    {
        $offices = Office::with('company')->get();
        return view('departments.create', compact('offices'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'office_id' => 'required|exists:offices,id',
            'name' => 'required|string|max:255',
        ]);

        $department = Department::create($validated);

        return redirect()->route('departments.show', $department)
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department): View
    {
        $department->load(['office.company', 'teams', 'employees.designation']);

        return view('departments.show', compact('department'));
    }

    public function edit(Department $department): View
    {
        $offices = Office::with('company')->get();
        return view('departments.edit', compact('department', 'offices'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'office_id' => 'required|exists:offices,id',
            'name' => 'required|string|max:255',
        ]);

        $department->update($validated);

        return redirect()->route('departments.show', $department)
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
