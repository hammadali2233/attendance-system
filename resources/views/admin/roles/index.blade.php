@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-5">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">Create Role</div>
            <div class="card-body">
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Role Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Permissions</label>
                        <div class="row">
                            @foreach($permissions as $perm)
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]"
                                           value="{{ $perm->name }}" class="form-check-input">
                                    <label class="form-check-label">{{ $perm->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <button class="btn btn-dark w-100">Create Role</button>
                </form>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-dark text-white">Assign Role to Student</div>
            <div class="card-body">
                <form action="{{ route('admin.roles.assign') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Student</label>
                        <select name="user_id" class="form-control" required>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-dark w-100">Assign Role</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">All Roles</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-dark">
                        <tr><th>Role</th><th>Permissions</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td>
                                @foreach($role->permissions as $perm)
                                    <span class="badge bg-secondary">{{ $perm->name }}</span>
                                @endforeach
                            </td>
                            <td>
                                @if(!in_array($role->name, ['admin','student']))
                                <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                      onsubmit="return confirm('Delete role?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No roles found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection