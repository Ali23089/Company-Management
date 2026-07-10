<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Department;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::with(['department', 'employees'])->get();

        return view('teams.index', compact('teams'));
    }

    public function create(): View
    {
        $departments = Department::with('office.company')->get();
        return view('teams.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
        ]);

        $team = Team::create($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Team created successfully.');
    }

    public function show(Team $team): View
    {
        $team->load(['department.office.company', 'employees.designation']);

        return view('teams.show', compact('team'));
    }

    public function edit(Team $team): View
    {
        $departments = Department::with('office.company')->get();
        return view('teams.edit', compact('team', 'departments'));
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
        ]);

        $team->update($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully.');
    }
}
