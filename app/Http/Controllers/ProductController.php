<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function ProductPage(){
        return view('pages.dashboard.product-page');
    }

    public function ProductList(Request $request){
        $user_id = $request->header('id');
        return Product::where('user_id', $user_id)->get();
    }

    public function ProductDetails(Request $request){
        $user_id = $request->header('id');
        $category_id = $request->input('id');
        return Product::where('id', $category_id)->where('user_id', $user_id)->first();
    }

    public function ProductCreate(Request $request){
        $user_id = $request->header('id');

        // Prepare file name and path
        $file = $request->file('img');
        $t = time();
        $file_name = $file->getClientOriginalName();
        $img_name = "{$user_id}-{$t}-{$file_name}";
        $img_url = "uploads/{$img_name}";

        // Upload file
        $file->move(public_path("uploads"), $img_name);

        // Save to database
        return Product::create([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'unit' => $request->input('unit'),
            'img_url' => $img_url,
            'category_id' => $request->input('category_id'),
            'user_id' => $user_id
        ]);
    }

    public function ProductUpdate(Request $request){
        $user_id=$request->header('id');
        $product_id=$request->input('id');

        if ($request->hasFile('img')) {

            // Upload New File
            $img=$request->file('img');
            $t=time();
            $file_name=$img->getClientOriginalName();
            $img_name="{$user_id}-{$t}-{$file_name}";
            $img_url="uploads/{$img_name}";
            $img->move(public_path('uploads'),$img_name);

            // Delete Old File
            $filePath=$request->input('file_path');
            File::delete($filePath);

            // Update Product
            return Product::where('id',$product_id)->where('user_id',$user_id)->update([
                'name'=>$request->input('name'),
                'price'=>$request->input('price'),
                'unit'=>$request->input('unit'),
                'img_url'=>$img_url,
                'category_id'=>$request->input('category_id')
            ]);

        }

        else {
            return Product::where('id',$product_id)->where('user_id',$user_id)->update([
                'name'=>$request->input('name'),
                'price'=>$request->input('price'),
                'unit'=>$request->input('unit'),
                'category_id'=>$request->input('category_id'),
            ]);
        }
    }

    public function ProductDelete(Request $request){
        $user_id = $request->header('id');
        $product_id = $request->input('id');
        $filePath = $request->input('file_path');
        File::delete($filePath);

        return Product::where('id', $product_id)->where('user_id', $user_id)->delete();
    }

}
