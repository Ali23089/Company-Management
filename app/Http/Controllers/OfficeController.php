<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\View\View;

class OfficeController extends Controller
{
    public function index(): View
    {
        $offices = Office::with(['company', 'departments'])->get();

        return view('offices.index', compact('offices'));
    }

    public function show(Office $office): View
    {
        $office->load(['company', 'departments']);

        return view('offices.show', compact('office'));
    }
}
