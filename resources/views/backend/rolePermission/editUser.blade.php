@extends('backend.layout')
@section('backend_content')
<div class="card p-3">
    <div class="card-header d-flex align-items-center justify-content-between ">
        <h5 class="card-title mb-0">Edit user</h5>
        <a href="{{ route('rolePermission.list.users') }}" class="btn btn-primary"> List Users</a>
    </div>
    <div class="card-body">
        <form action="{{ route('rolePermission.update.user', $editUser->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-lg-4 text-center position-relative">
                <span class="remove_btn" style="position: absolute; cursor: pointer;color: red;top:-20px; right:50px; display: none "><iconify-icon icon="pajamas:remove" width="16" height="16"></iconify-icon></span>
                <label for="imgInp">
                <img id="user_image" style="width: 200px;border: 1px solid #00000040; cursor:pointer; padding:20px" class="img-fluid"  src="{{ $editUser->profile_image ? asset('storage/profileImage/'.$editUser->profile_image) : asset('assets/img/upload.png') }}" alt="">
                </label>
                <input name="user_image" accept="image/*" type='file' id="imgInp" style="display:none" />
                @error('user_image')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-lg-6">
                        <label for="user_name">User Name</label>
                        <input type="text" value="{{ $editUser->name }}" class="form-control p-3" placeholder="User Name" id="user_name" name="user_name">
                    </div>
                    <div class="col-lg-6">
                        <label for="user_email">User Email</label>
                        <input type="email" value="{{ $editUser->email }}" class="form-control p-3" placeholder="User Email" id="user_email" name="user_email">
                    </div>
                    <div class="col-lg-6 mt-3">
                        <label for="user_password">User Password</label>
                        <input type="password" class="form-control p-3" placeholder="User Password" id="user_password" name="user_password">
                         @error('user_password')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-lg-6 mt-3">
                        <label for="user_password_confirm">User Confirm Password</label>
                        <input type="password" class="form-control p-3" placeholder="User Confirm Password" id="user_password_confirm" name="user_password_confirm">
                        @if(session('password_mismatch'))
                            <p class="text-danger">{{ session('password_mismatch') }}</p>
                        @endif
                    </div>
                    <div class="col">
                        <button type="submit" class="btn btn-primary w-100 mt-3">Update user</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection
@push('backend_js')
<script>

    let defaultImage = '{{ asset('assets/img/upload.png') }}';

imgInp.onchange = evt => {
  const [file] = imgInp.files
  if (file) {
    user_image.src = URL.createObjectURL(file)
    $('.remove_btn').show()
  }
}
$('.remove_btn').on('click', function(){
    $('#user_image').attr('src', defaultImage)
    $('#imgInp').val('')
    $(this).hide()
})
</script>
@endpush

