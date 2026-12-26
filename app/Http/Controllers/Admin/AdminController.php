<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'employeeCount' => Employee::count(),
            'departmentCount' => Department::count(),
            'recent' => Employee::with('department')->latest()->take(5)->get(),
            'departments' => Department::withCount('employees')->orderBy('dept_name')->get(),
        ]);
    }
}
