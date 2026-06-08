@extends('backend.layout')
@section('backend_content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
     <p class="mb-0">Assign Role</p>
     <a href="#" class="btn btn-primary btn-sm">Create Roles</a>
   </div>
   <div class="card-body">
    <form action="{{ route('rolePermission.role.list.store') }}" method="POST">
        @csrf

        <input type="hidden" name="user_id" value="{{ $user->id }}">

        <table class="table table-bordered table-striped text-center">
        <tr>
            <th>#</th>
            <th>Role Name</th>
            <th>Actions</th>

        </tr>
        @forelse ($roles as $key => $role)
        <tr>
            <td>{{ ++$key }}</td>
            <td><label class="form-check-label" for="role-{{ $role->id }}">{{ $role->name }}</label></td>
            <td>
                <input {{ $user->hasRole($role->name) ? 'checked' : '' }} name="roles[]" class="form-check-input" type="checkbox" id="role-{{ $role->id }}" value="{{ $role->name }}">
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">No roles found</td>
        </tr>
        @endforelse
    </table>
    <button type="submit" class="btn btn-primary w-100 mt-3">Assign Role</button>
    </form>
   </div>
</div>

@endsection
