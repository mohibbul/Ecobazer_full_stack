<?php

namespace App\Http\Controllers\Backend\Category;

use App\Http\Controllers\Controller;
use App\Models\Category\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SweetAlert2\Laravel\Swal;

class CategoryController extends Controller
{
    // index method for category
    public function index()
    {
        $categories = Category::select('id', 'title')->get();
        return view('backend.category.index', compact('categories'));
    }

    // store method for category
    public function categoryStore(Request $request)
    {
        $request->validate([
            'title' => 'required'
        ]);
        $category = new Category();
        $category->title = $request->title;
        $category->slug = Str::slug($request->title) . uniqid();
        $category->category_id = $request->category_id;
        $category->meta_title = $request->meta_title;
        $category->description = $request->meta_description;
        $category->keywords = $request->meta_keywords;
        $category->save();
        Swal::success([
            'title' => 'Category Created Successfully',
        ]);
        return back();
    }
    // categoryView
    public function categoryView()
    {
        $categories = Category::get();
        return view('backend.category.viewCategory', compact('categories'));
    }
}

