<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Company;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index(): View
    {
        $offices = Office::with(['company', 'departments'])->get();

        return view('offices.index', compact('offices'));
    }

    public function create(): View
    {
        $companies = Company::all();
        return view('offices.create', compact('companies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $office = Office::create($validated);

        return redirect()->route('offices.show', $office)
            ->with('success', 'Office created successfully.');
    }

    public function show(Office $office): View
    {
        $office->load(['company', 'departments']);

        return view('offices.show', compact('office'));
    }

    public function edit(Office $office): View
    {
        $companies = Company::all();
        return view('offices.edit', compact('office', 'companies'));
    }

    public function update(Request $request, Office $office): RedirectResponse
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $office->update($validated);

        return redirect()->route('offices.show', $office)
            ->with('success', 'Office updated successfully.');
    }

    public function destroy(Office $office): RedirectResponse
    {
        $office->delete();

        return redirect()->route('offices.index')
            ->with('success', 'Office deleted successfully.');
    }
}
