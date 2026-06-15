@extends('backend.layout')
@push('backend_css')
 <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
@endpush
@section('backend_content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <p class="mb-0">Add new product</p>
            <a href="" class="btn btn-primary">View all products</a>
        </div>
        <div class="card-body">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="p-4">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <label for="title_name"> Title Name :</label>
                        <input type="text" placeholder="Title name" name="title_name" id="title_name" class="mb-3 form-control">
                    </div>
                    <div class="col-lg-6">
                        <label for="category_id">Select Category :</label>
                        <select name="category_id" id="category_id" class="mb-3 form-control">
                                <option selected disabled value="">--Select category--</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="price">Price :</label>
                        <input type="number" placeholder="Price" name="price" id="price" class="mb-3 form-control">
                    </div>
                    <div class="col-lg-6">
                        <label for="discount_price">Discount Price :</label>
                        <input type="number" placeholder="Discount price" name="discount_price" id="discount_price" class="mb-3 form-control">
                    </div>
                     <div class="col-lg-6">
                        <label for="stock">Select Stock :</label>
                        <select name="stock" id="stock" class="mb-3 form-control">
                            <option value="1">In Stock</option>
                            <option value="0">Out of Stock</option>
                        </select>
                    </div>
                     <div class="col-lg-6">
                        <label for="status">Select Status :</label>
                        <select name="status" id="status" class="mb-3 form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                     <div class="col-lg-6">
                        <label for="product_details">Product Details :</label>
                        <textarea placeholder="Product Detials..." name="product_details" id="product_details" class="mb-3 form-control"></textarea>
                    </div>
                     <div class="col-lg-6">
                        <label for="product_image">Product Image :</label>
                        <input type="file" name="image[]" multiple id="product_image" class="images mb-3 form-control">
                    </div>
                    <button type="submit" class="btn btn-primary mt-3 w-100">Add Product</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('backend_js')
<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>
<script src="https://unpkg.com/jquery-filepond/filepond.jquery.js"></script>
<script>
    $('.images').filepond({
    allowMultiple: true,
    storeAsFile: true,
    });
</script>
@endpush
