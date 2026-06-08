@extends('backend.layout')
@section('backend_content')

@forelse ( $users as $key => $user)
<div class="card p-4 mb-4 shadow-sm">
    <div class="row justify-content-between">

        <div class="col-lg-2" >
            <span style="width:40px; height: 40px; background-color: #8789FF; display:flex; border-radius:50%; justify-content:center; align-items:center;color: white; ">{{ ++$key }}</span>
        </div>
        <div class="col-lg-2">
            <span>{{Str::ucfirst($user->name) }}</span>
        </div>
        <div class="col-lg-2">
            <span>{{ str::lower($user->email) }}</span>
        </div>
        <div class="col-lg-2">

            <img style="width: 50px;border-radius:10px " src="{{ $user->profile_image ? asset('storage/profileImage/'.$user->profile_image): asset('assets/img/upload.png') }}" alt="">
        </div>
        <div class="col-lg-2">
            <div class="d-flex justify-content-between">
                <a href="{{ route('rolePermission.edit.user', $user->id) }}"><iconify-icon icon="tabler:edit" width="22"></iconify-icon></a>
            <a href="{{ route('rolePermission.delete.user', $user->id) }}" class="text-danger"><iconify-icon icon="tabler:trash" width="22"></iconify-icon></a>
            <a href="{{ route('rolePermission.role.list', $user->id) }}"><iconify-icon icon="mdi:shield-account" width="22"></iconify-icon></a>
            </div>
        </div>

    </div>
</div>
@empty
<div class="card p-4 mb-4 shadow-sm text-danger text-center ">
    <b>No data found</b>
</div>

@endforelse

@endsection
