<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $employees = Employee::with('department')
            ->when($search, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('dept_name')->get();

        return view('admin.employee', compact('employees', 'departments', 'search'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, ['unique:employees,email']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        Employee::create($data);

        return back()->with('success', 'Employee added.');
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, [Rule::unique('employees', 'email')->ignore($employee->id)]);

        if ($request->hasFile('photo')) {
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        }

        $employee->update($data);

        return back()->with('success', 'Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return back()->with('success', 'Employee deleted.');
    }

    private function validated(Request $request, array $emailRules = []): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', ...$emailRules],
            'phone' => ['required', 'string', 'max:20'],
            'dob' => ['required', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'address' => ['required', 'string', 'max:500'],
            'dept_id' => ['required', 'exists:departments,dept_id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'email.unique' => 'An employee with this email already exists.',
        ]);

        unset($data['photo']);

        return $data;
    }
}