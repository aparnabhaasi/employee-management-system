@extends('layouts.app')
@section('title', 'Departments')

@section('content')
<div class="text-end mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal">Add department</button>
</div>

<div class="panel table-responsive">
    <table class="table align-middle mb-0">
        <thead><tr><th>Department ID</th><th>Department name</th><th></th></tr></thead>
        <tbody>
        @forelse ($departments as $dept)
            <tr>
                <td>{{ $dept->dept_id }}</td>
                <td>{{ $dept->dept_name }}</td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#formModal"
                        data-id="{{ $dept->dept_id }}"
                        data-record="{{ json_encode($dept->only('dept_name')) }}">Edit</button>
                    <form method="POST" action="{{ route('admin-department.destroy', $dept) }}" class="d-inline"
                        onsubmit="return confirm('Delete this department?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted py-4">No departments yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $departments->links('pagination::bootstrap-5') }}</div>

<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="record_id">
            <div class="modal-header">
                <h5 class="modal-title">Add department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">Department name</label>
                <input name="dept_name" class="form-control" required>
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
<script>setupModal(@json(route('admin-department.index')), 'department');</script>
@endpush
