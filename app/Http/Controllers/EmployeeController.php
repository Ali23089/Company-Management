<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::with(['department', 'team', 'designation'])->get();

        return view('employees.index', compact('employees'));
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department.office', 'team', 'designation']);

        return view('employees.show', compact('employee'));
    }
}
