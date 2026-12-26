@extends('layouts.app')
@section('title', 'Employees')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Name or email">
        <button class="btn btn-outline-secondary">Search</button>
    </form>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal">Add employee</button>
</div>

<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Department</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $emp)
            <tr>
                <td>
                    @if ($emp->photo)
                    <img src="{{ asset('storage/'.$emp->photo) }}" class="avatar" alt="{{ $emp->name }}">
                    @else
                    <span class="avatar">{{ mb_strtoupper(mb_substr($emp->name, 0, 1)) }}</span>
                    @endif
                </td>
                <td>{{ $emp->name }}</td>
                <td>{{ $emp->email }}</td>
                <td>{{ $emp->phone }}</td>
                <td class="text-nowrap">{{ $emp->dob->format('d M Y') }}</td>
                <td>{{ $emp->gender }}</td>
                <td>{{ Str::limit($emp->address, 30) }}</td>
                <td>{{ $emp->department->dept_name }}</td>
                <td class="text-nowrap text-end">
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#formModal"
                        data-id="{{ $emp->id }}"
                        data-record="{{ json_encode(array_merge($emp->only('name', 'email', 'phone', 'gender', 'address', 'dept_id'), ['dob' => $emp->dob->format('Y-m-d')])) }}">Edit</button>
                    <form method="POST" action="{{ route('admin-employee.destroy', $emp) }}" class="d-inline"
                        onsubmit="return confirm('Delete this employee?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center text-muted py-4">No employees found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $employees->links('pagination::bootstrap-5') }}</div>

<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="record_id">
            <div class="modal-header">
                <h5 class="modal-title">Add employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                @if ($errors->any())
                <div class="col-12 form-error">
                    <div class="alert alert-danger mb-0">{{ $errors->first() }}</div>
                </div>
                @endif
                <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Phone number</label><input type="tel" name="phone" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Date of birth</label><input type="date" name="dob" class="form-control" required></div>
                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select</option>
                        <option>Male</option>
                        <option>Female</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <select name="dept_id" class="form-select" required>
                        <option value="">Select</option>
                        @foreach ($departments as $dept)
                        <option value="{{ $dept->dept_id }}">{{ $dept->dept_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12"><label class="form-label">Address</label><textarea name="address" rows="2" class="form-control" required></textarea></div>
                <div class="col-12"><label class="form-label">Profile photo (max 2 MB)</label><input type="file" name="photo" accept="image/*" class="form-control"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    setupModal(@json(route('admin-employee.index')), 'employee');
</script>
@endpush