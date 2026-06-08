@extends('backend.layout')
@section('backend_content')

<div class="card p-4 mb-4 shadow-sm">
   <div class="card-header d-flex justify-content-between align-items-center">
     <p class="mb-0">Create Role</p>
     <a href="#" class="btn btn-primary btn-sm"> list all Roles</a>
   </div>
    <div class="card-body">
        <form action="{{ route('rolePermission.store.role') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Role Name</label>
                <input type="text" class="form-control" id="name" name="role_name" placeholder="Enter role name">
            </div>
            <button type="submit" class="btn btn-outline-primary">Create Role</button>
        </form>

    </div>
</div>

@endsection
