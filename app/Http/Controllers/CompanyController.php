<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::with('offices')->get();

        return view('companies.index', compact('companies'));
    }

    public function show(Company $company): View
    {
        $company->load('offices');

        return view('companies.show', compact('company'));
    }
}
