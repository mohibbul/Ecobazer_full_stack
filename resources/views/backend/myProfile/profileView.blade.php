@extends('backend.layout')
@section('backend_content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex gap-3">
                    <img id="blah" class="img-fluid rounded-2" style="width: 100px" src="{{ Auth::user()->profile_image ? asset('storage/profileImage/'.Auth::user()->profile_image) : asset('assets/img/avatars/1.png') }}" alt="">
                <div>
                    <h3 class="card-title mb-0">{{ Auth::user()->name }}</h3>
                    <span>{{ Auth::user()->designation ?? 'fullstack developer' }}</span>
                   <form action="{{ route('dashboard.my-profile.image') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input name="profile_image" hidden accept="image/*" type='file' id="imgInp" />
                    <div class="d-flex gap-2">
                       <label for="imgInp">
                         <span class="btn btn-outline-primary d-flex align-items-center gap-2 mt-2">Change Image<iconify-icon icon="bytesize:upload" width="32" height="32"></iconify-icon></span>
                       </label>
                     <button type="submit" class="btn btn-primary d-flex align-items-center gap-2 mt-2">save Image<iconify-icon icon="lucide-lab:save" width="24" height="24"></iconify-icon></button>
                    </div>
                   </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut distinctio voluptatem, tenetur dolorem dolore ut fugiat. Sint tempora officia commodi aliquid totam accusamus reiciendis cumque, ducimus sequi iusto nostrum nobis.</p>
        </div>

    </div>

    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">Personal Information</h3>
        </div>
        <div class="card-body">
           <div class="row">
            {{-- user info   --}}
            <div class="col-lg-6">
                 <form action="{{ route('dashboard.my-profile.info') }}" method="post">
                @csrf

                <label for="name">Name</label>
                <input id="name" type="text" name="name" class="form-control p-2 mb-2" value="{{ $user->name }}" placeholder="name">
                <label for="designation">Designation</label>
                <input id="designation" type="text" name="designation" class="form-control p-2 mb-2" value="{{ $user->designation }}" placeholder="Developer">
                @error('designation')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <label for="email">Email</label>
                <input id="email" type="email" name="email" class="form-control p-2 mb-2" value="{{ $user->email }}" placeholder="john@gmail.com">
                <button class="btn btn-primary p-2 w-100">Information Update</button>
            </form>
            </div>
            {{-- user password --}}
             <div class="col-lg-6">
                 <form action="{{ route('dashboard.my-profile.password') }}" method="post">
                @csrf

                <label for="current_password">Current Password</label>
                <input id="current_password" type="password" name="current_password" class="form-control p-2 mb-2" placeholder="Current Password">
                @if (session('error'))
                    <p class="text-danger">{{ session('error') }}</p>
                @endif
                <label for="new_password">New Password</label>
                <input id="new_password" type="password" name="new_password" class="form-control p-2 mb-2" placeholder="New Password">
                <label for="confirm_password">Confirm Password</label>
                <input id="confirm_password" type="password" name="confirm_password" class="form-control p-2 mb-2" placeholder="Confirm Password">
                 @if (session('confirm_password'))
                    <p class="text-danger">{{ session('confirm_password') }}</p>
                @endif
                <button class="btn btn-primary p-2 w-100">Password Update</button>
            </form>
            </div>
           </div>
        </div>
    </div>
@endsection

@push('backend_js')
<script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
<script>
imgInp.onchange = evt => {
  const [file] = imgInp.files
  if (file) {
    blah.src = URL.createObjectURL(file)
  }
}
</script>
@endpush
