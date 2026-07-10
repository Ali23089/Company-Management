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

Route::resource('companies',    CompanyController::class);
Route::resource('offices',      OfficeController::class);
Route::resource('designations', DesignationController::class);
Route::resource('departments',  DepartmentController::class);
Route::resource('teams',        TeamController::class);
Route::resource('employees',    EmployeeController::class);
