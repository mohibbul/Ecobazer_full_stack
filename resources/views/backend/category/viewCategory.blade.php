@extends('backend.layout')
@section('backend_content')
    <div class="card p3">
        <div class="card-header">
     <div class="d-flex justify-content-between align-items-center">
        <p class="mb-0 pb-0">Categories</p>
        <a style="display:flex; align-items:center;" href="" class="btn btn-primary btn-sm p-2"><iconify-icon class="pe-2" icon="icon-park-outline:back" width="20" height="20"></iconify-icon> Go Back</a>
    </div>
   </div>
   <div class="card-body table-responsive">
    <table class="table table-bordered table-striped">

            <tr>
                <th>SL</th>
                <th>Title</th>
                <th>Parent </th>
                <th>Meta Title</th>
                <th>Meta Keywords</th>
                <th>Meta Description</th>
                <th>Actions</th>
            </tr>
            @forelse ($categories as $key => $category)
            <tr>
                <td>{{ ++$key }}</td>
                <td>{{ $category->title }}</td>
                <td>{{ $category->category_id ? $category->parents->title : 'N/A' }}</td>
                <td>{{ $category->meta_title ? $category->meta_title : 'N/A' }}</td>
                <td>{{ $category->keywords ? $category->keywords : 'N/A' }}</td>
                <td>{{ $category->description ? $category->description: 'N/A' }}</td>
                <td>
                    <a href="{{ route('category.edit', $category->slug) }}"><iconify-icon icon="bytesize:edit" width="20" height="20"></iconify-icon></a>
                    <a href="" class="text-danger ps-2"><iconify-icon icon="material-symbols:delete-rounded" width="20" height="20"></iconify-icon></a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No categories found.</td>
            </tr>
            @endforelse

    </table>
   </div>
    </div>
@endsection
