<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DesignationController extends Controller
{
    public function index(): View
    {
        $designations = Designation::with('employees')->get();

        return view('designations.index', compact('designations'));
    }

    public function create(): View
    {
        return view('designations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|string|max:255',
        ]);

        $designation = Designation::create($validated);

        return redirect()->route('designations.show', $designation)
            ->with('success', 'Designation created successfully.');
    }

    public function show(Designation $designation): View
    {
        $designation->load('employees');

        return view('designations.show', compact('designation'));
    }

    public function edit(Designation $designation): View
    {
        return view('designations.edit', compact('designation'));
    }

    public function update(Request $request, Designation $designation): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|string|max:255',
        ]);

        $designation->update($validated);

        return redirect()->route('designations.show', $designation)
            ->with('success', 'Designation updated successfully.');
    }

    public function destroy(Designation $designation): RedirectResponse
    {
        if ($designation->employees()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete designation because it is assigned to one or more employees.');
        }

        $designation->delete();

        return redirect()->route('designations.index')
            ->with('success', 'Designation deleted successfully.');
    }
}
