<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::with(['office', 'teams', 'employees'])->get();

        return view('departments.index', compact('departments'));
    }

    public function show(Department $department): View
    {
        $department->load(['office', 'teams', 'employees']);

        return view('departments.show', compact('department'));
    }
}
