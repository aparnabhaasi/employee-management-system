<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')->orderBy('dept_id')->paginate(10);

        return view('admin.department', compact('departments'));
    }

    public function store(Request $request)
    {
        Department::create($request->validate([
            'dept_name' => ['required', 'string', 'max:100', 'unique:departments,dept_name'],
        ]));

        return back()->with('success', 'Department added.');
    }

    public function update(Request $request, Department $department)
    {
        $department->update($request->validate([
            'dept_name' => ['required', 'string', 'max:100',
                Rule::unique('departments')->ignore($department->dept_id, 'dept_id')],
        ]));

        return back()->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return back()->with('error', 'Move or delete the employees in this department first.');
        }

        $department->delete();

        return back()->with('success', 'Department deleted.');
    }
}
