<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\View\View;

class DesignationController extends Controller
{
    public function index(): View
    {
        $designations = Designation::with('employees')->get();

        return view('designations.index', compact('designations'));
    }

    public function show(Designation $designation): View
    {
        $designation->load('employees');

        return view('designations.show', compact('designation'));
    }
}
