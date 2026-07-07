<?php

use Illuminate\Support\Facades\Route;
use Modules\EmployeeManagement\app\Http\Controllers\EmployeeManagementController;

/*
|--------------------------------------------------------------------------
| EmployeeManagement API Routes
|--------------------------------------------------------------------------
|
| Vue Component  --->  api.<method>('/employees...')  --->  These routes
|
| NOTE: /employees/search/phone must be declared BEFORE /employees/{id}
| so Laravel doesn't try to match "search" as an {id} parameter.
*/

Route::prefix('employees')->group(function () {
    Route::get('/search/phone', [EmployeeManagementController::class, 'searchByPhone']);

    Route::get('/', [EmployeeManagementController::class, 'index']);
    Route::post('/', [EmployeeManagementController::class, 'store']);
    Route::patch('/{id}', [EmployeeManagementController::class, 'update']);
    Route::delete('/{id}', [EmployeeManagementController::class, 'destroy']);
});
