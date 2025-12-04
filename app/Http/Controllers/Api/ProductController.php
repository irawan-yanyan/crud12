<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

//import Facades Storage
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'success'=> true,
            'data' => Product::latest()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
                    'image'=>'required|image|mimes:jpeg,png,jpg',
                    'title'=>'required',
                    'description'=> 'required',
                    'price'=>'required|numeric',
                    'stock'=>'required|integer'
       ]);

       //upload image
       $image = $request->file('image');
       $image->storeAs('products',$image->hashName(),'public');

       $product = Product::create([
        'image' => $image->hashName(),
        'title' => $request->title,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
    ]);

    // return response()->json([
    //         'success'=> 201,
    //        // 'data' => Product::latest()->get()
    //     ]);
    return response()->json([
    'success' => true,
    'message' => 'Product created successfully'
   // 'data' => $product
], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);

        if(!$product){
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json([
                'success' => true,
                'data' => $product
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    
//  $request->validate([
//             'image'         => 'image|mimes:jpeg,jpg,png|max:2048',
//             'title'         => 'required',
//             'description'   => 'required',
//             'price'         => 'required|numeric',
//             'stock'         => 'required|numeric'
//         ]);

      //get product by ID

        $product = Product::findOrFail($id);
       // echo "hfdhfsf".$id;exit();
    // print_r($product);exit();
        //check if image is uploaded
        if ($request->hasFile('image')) {

						//delete old image
            Storage::delete('products/'.$product->image);

            //upload new image
            $image = $request->file('image');
            $image->storeAs('products', $image->hashName());

            //update product with new image
            $product->update([
                'image'         => $image->hashName(),
                'title'         => $request->title,
                'description'   => $request->description,
                'price'         => $request->price,
                'stock'         => $request->stock
            ]);

        } else {

            //update product without image
            $product->update([
                'title'         => $request->title,
                'description'   => $request->description,
                'price'         => $request->price,
                'stock'         => $request->stock
            ]);
        }
    return response()->json([
        'success' => true,
        'data' => $product
    ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Not found'], 404);
    }

    // delete file old
    Storage::disk('public')->delete('products/'.$product->image);

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Product deleted'
    ]);
    }
}
