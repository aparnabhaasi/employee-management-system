<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'admin.login')->middleware('guest:admin')->name('admin.login');

Route::post('admin/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::post('admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth:admin', 'admin'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::resource('admin-employee', EmployeeController::class)
        ->parameters(['admin-employee' => 'employee'])
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('admin-department', DepartmentController::class)
        ->parameters(['admin-department' => 'department'])
        ->only(['index', 'store', 'update', 'destroy']);
});
