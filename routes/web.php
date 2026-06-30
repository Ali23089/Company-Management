<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('companies',    CompanyController::class)->only(['index', 'show']);
Route::resource('offices',      OfficeController::class)->only(['index', 'show']);
Route::resource('designations', DesignationController::class)->only(['index', 'show']);
Route::resource('departments',  DepartmentController::class)->only(['index', 'show']);
Route::resource('teams',        TeamController::class)->only(['index', 'show']);
Route::resource('employees',    EmployeeController::class)->only(['index', 'show']);
