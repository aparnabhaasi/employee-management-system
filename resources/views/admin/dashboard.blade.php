@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="welcome mb-3">
    <div>
        <h2 class="h4 mb-1">Welcome back, {{ auth('admin')->user()->name }}</h2>
        <div class="welcome-date">{{ now()->format('l, d F Y') }}</div>
    </div>
    <a href="{{ route('admin-employee.index') }}" class="btn btn-light">Manage employees</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6">
        <a href="{{ route('admin-employee.index') }}" class="stat stat-teal">
            <span>Total employees</span>
            <strong>{{ $employeeCount }}</strong>
        </a>
    </div>
    <div class="col-sm-6">
        <a href="{{ route('admin-department.index') }}" class="stat stat-amber">
            <span>Departments</span>
            <strong>{{ $departmentCount }}</strong>
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel p-3 h-100">
            <h2 class="h6 mb-3">Recently added</h2>
            @forelse ($recent as $emp)
                <div class="person">
                    @if ($emp->photo)
                        <img src="{{ asset('storage/'.$emp->photo) }}" class="avatar" alt="">
                    @else
                        <span class="avatar">{{ mb_strtoupper(mb_substr($emp->name, 0, 1)) }}</span>
                    @endif
                    <div class="flex-grow-1 text-truncate">
                        <div class="fw-semibold">{{ $emp->name }}</div>
                        <div class="text-muted small text-truncate">{{ $emp->email }}</div>
                    </div>
                    <span class="tag">{{ $emp->department->dept_name }}</span>
                </div>
            @empty
                <p class="text-muted mb-0">No employees yet. Add one from the Employees page.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel p-3 h-100">
            <h2 class="h6 mb-3">People per department</h2>
            @forelse ($departments as $dept)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ $dept->dept_name }}</span>
                        <span class="fw-semibold">{{ $dept->employees_count }}</span>
                    </div>
                    <div class="bar">
                        <div style="width: {{ $employeeCount ? round($dept->employees_count / $employeeCount * 100) : 0 }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">No departments yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection