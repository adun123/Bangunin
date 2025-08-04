<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Get All Products
    public function index()
    {
        return response()->json(Product::all());
    }

    // Get Single Product
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }


    // Create Product
    // Create Product
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'kategori' => 'required|string|max:255',
        'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // multiple
    ]);

    $data = $request->all();

    // Upload main photo
    if ($request->hasFile('main_image')) {
        $data['main_image'] = $request->file('main_image')->store('products', 'public');
    }

    // Upload multiple photos
    $photos = [];
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $photo) {
            $photos[] = $photo->store('products', 'public');
        }
    }
   $data['photos'] = $photos; 



    $product = Product::create($data);

    return response()->json([
        'message' => 'Product created successfully',
        'data' => $product
    ], 201);
}

    public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Product not found'], 404);
    }

    $request->validate([
        'name' => 'sometimes|string|max:255',
        'description' => 'nullable|string',
        'price' => 'sometimes|numeric',
        'stock' => 'sometimes|integer',
        'kategori' => 'sometimes|string|max:255',
        'main_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'photos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->all();

    // Update main photo jika ada
    if ($request->hasFile('main_photo')) {
        $data['main_photo'] = $request->file('main_photo')->store('products', 'public');
    }

    // Update multiple photos jika ada
    if ($request->hasFile('photos')) {
        $photos = [];
        foreach ($request->file('photos') as $photo) {
            $photos[] = $photo->store('products', 'public');
        }
        $data['photos'] = $photos;
    }

    $product->update($data);

    return response()->json([
        'message' => 'Product updated successfully',
        'data' => $product
    ]);
}


    // Delete Product
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
