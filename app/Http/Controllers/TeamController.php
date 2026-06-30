<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::with(['department', 'employees'])->get();

        return view('teams.index', compact('teams'));
    }

    public function show(Team $team): View
    {
        $team->load(['department', 'employees']);

        return view('teams.show', compact('team'));
    }
}
