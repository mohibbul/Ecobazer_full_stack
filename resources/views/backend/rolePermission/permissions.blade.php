@extends('backend.layout')
@section('backend_content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center">
        <p class="mb-0 pb-0">Assign Permission</p>
        <a href="" class="btn btn-primary btn-sm">create new Permission</a>
    </div>
    <div class="card-body table-responsive">
        <form action="{{ route("rolePermission.permission.store") }}" method="POST">
            @csrf
            <input type="hidden" name="role_id" value="{{ $role->id }}">
            <table class="table table-bordered table-striped text-center">
                <tr>
                    <th>#</th>
                    <th>Permission Name</th>
                    <th>Actions</th>
                </tr>
                @forelse ($permissions as $key => $permission)
                    <tr>
                        <td>{{ ++$key  }}</td>
                        <td><label for="permission_{{ $permission->id }}">{{ $permission->name }}</label></td>
                        <td>
                            <input {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }} name="permissions[]" class="form-check-input" type="checkbox" id="permission_{{ $permission->id }}" value="{{ $permission->name }}">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No Permission Found</td>
                    </tr>
                @endforelse

            </table>
            <button class="btn btn-primary w-100 mt-3">submit</button>
        </form>

    </div>
</div>
@endsection
