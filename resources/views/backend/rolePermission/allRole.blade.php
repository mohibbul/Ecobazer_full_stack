@extends('backend.layout')
@section('backend_content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center">
        <p class="mb-0 pb-0">Assign Role</p>
        <a href="" class="btn btn-primary btn-sm">create new Role</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped text-center">
            <tr>
                <th>#</th>
                <th>Role Name</th>
                <th>Actions</th>
            </tr>
            @forelse ($roles as $key => $role)
                <tr>
                    <td>{{ ++$key  }}</td>
                    <td>{{ $role->name }}</td>
                    <td>
                        <a href="{{ route('rolePermission.permission.all', $role->id) }}"><iconify-icon icon="material-symbols:key" width="20" height="20"></iconify-icon></a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No Role Found</td>
                </tr>
            @endforelse

        </table>
    </div>
</div>
@endsection
