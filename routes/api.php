<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\EmployeeController;

Route::middleware('auth')->group(function () {
    Route::apiResource('projects', ProjectController::class);

    Route::get('projects/{project}/employees', [EmployeeController::class, 'index']);
    Route::post('projects/{project}/employees', [EmployeeController::class, 'store']);
    Route::get('projects/{project}/employees/{employee}', [EmployeeController::class, 'show']);
    Route::put('projects/{project}/employees/{employee}', [EmployeeController::class, 'update']);
    Route::delete('projects/{project}/employees/{employee}', [EmployeeController::class, 'destroy']);
});
