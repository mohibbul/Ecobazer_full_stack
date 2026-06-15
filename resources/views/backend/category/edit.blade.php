@extends('backend.layout')
@push('backend_css')
<style>
input{
    border: 1px solid #545353;
    height: 27px;
    color: black;
}
input::placeholder{
    color: #7f7e7e;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet"/>

@endpush
@section('backend_content')
<div class="card p-3">
   <div class="card-header">
     <div class="d-flex justify-content-between align-items-center">
        <p class="mb-0 pb-0">Categories</p>
        <a style="display:flex; align-items:center;" href="{{ route('category.view') }}" class="btn btn-primary btn-sm p-2"><iconify-icon icon="lets-icons:view" width="20" height="20"></iconify-icon> View All Categories</a>
    </div>
   </div>
    <div class="card-body">
        <form action="{{ route('category.update', $edit_category->slug) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-lg-6">
                    <input value="{{ $edit_category->title }}" type="text" name="title" class="title_input form-control mb-3" placeholder="Title">
                    @error('title')
                        <span class="text-danger mb-0 pb-0">{{ $message }}</span>

                    @enderror
                </div>
                <div class="col-lg-6">
                    <select class="js-example-basic-single form-control" name="category_id">
                        <option selected disabled>--select category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $edit_category->category_id == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                        @endforeach
                     </select>
                </div>
                <div class="col-lg-6 mt-3">
                    <input value="{{ $edit_category->meta_title }}" type="text" name="meta_title" class="form-control mb-3" placeholder="Meta Title">
                </div>
                <div class="col-lg-6 mt-3">
                    <input value="{{ $edit_category->keywords }}" type="text" name="meta_keywords" class="form-control mb-3" placeholder="Meta Keywords">
                </div>
                <div class="col-lg-12 mt-3">
                    <textarea name="meta_description" class="form-control mb-3" placeholder="Meta Description" rows="5">{{ $edit_category->description }}</textarea>
                </div>
                <div class="col-lg-12 mt-3">
                    <button type="submit" class="btn btn-primary w-100">Save Category</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@push('backend_js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js">
</script>

<script>
    // In your Javascript (external .js resource or <script> tag)
$(document).ready(function() {
    $('.js-example-basic-single').select2();
});
</script>

@endpush
