<?php

namespace App\Http\Controllers\Backend\Product;

use App\Http\Controllers\Controller;
use App\Models\Category\Category;
use App\Models\Images\ProductImages;
use App\Models\Product\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // index method for product
    public function index(){
        $categories = Category::select('id', 'title')->get();
        return view('backend.product.index', compact('categories'));
    }
    // store method for product
    public function productStore(Request $request){
        $request->validate([
            'title_name' => 'required'
        ]);
        DB::beginTransiction();
        try{
            // product data insert
            $product = new Product();
            // product image insert
            $productImages = new ProductImages();
            DB::commit();
            return back();
        }catch(){
            DB::rollBack();
             return back();
        }
    }
}
