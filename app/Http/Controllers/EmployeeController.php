<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Team;
use App\Models\Designation;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::with(['department', 'team', 'designation'])->get();

        return view('employees.index', compact('employees'));
    }

    public function create(): View
    {
        $departments = Department::with('office.company')->get();
        $teams = Team::with('department')->get();
        $designations = Designation::all();

        return view('employees.create', compact('departments', 'teams', 'designations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'team_id' => 'nullable|exists:teams,id',
            'designation_id' => 'required|exists:designations,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'hire_date' => 'required|date',
        ]);

        if ($validated['team_id']) {
            $team = Team::find($validated['team_id']);
            if ($team->department_id != $validated['department_id']) {
                return redirect()->back()->withInput()->withErrors(['team_id' => 'The selected team does not belong to the chosen department.']);
            }
        }

        $employee = Employee::create($validated);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee registered successfully.');
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department.office.company', 'team', 'designation']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $departments = Department::with('office.company')->get();
        $teams = Team::with('department')->get();
        $designations = Designation::all();

        return view('employees.edit', compact('employee', 'departments', 'teams', 'designations'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'team_id' => 'nullable|exists:teams,id',
            'designation_id' => 'required|exists:designations,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'hire_date' => 'required|date',
        ]);

        if ($validated['team_id']) {
            $team = Team::find($validated['team_id']);
            if ($team->department_id != $validated['department_id']) {
                return redirect()->back()->withInput()->withErrors(['team_id' => 'The selected team does not belong to the chosen department.']);
            }
        }

        $employee->update($validated);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
