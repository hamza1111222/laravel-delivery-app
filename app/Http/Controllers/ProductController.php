<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'store_id' => 'required|exists:stores,id',
            'is_trend' => 'nullable|boolean', 
        ]);
    
        $existingProduct = Product::where('name', $validated['name'])
                ->where('description', $validated['description'])
                ->where('store_id', $validated['store_id'])->first();
    
        if ($existingProduct) {
            $existingProduct->quantity += $validated['quantity'];
            $existingProduct->save();
            return response()->json([
                'message' => 'Product quantity updated successfully',
                'product' => $existingProduct
            ], 200);
        }
    
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/products', 'public');
            $validated['image'] = $path;
        }
    
        $product = Product::create($validated);
    
        if ($product->image) {
            $product->image = asset('storage/' . $product->image);
        }
    
        return response()->json([
            'message' => 'Product created ',
            'product' => $product
        ], 201);
    }
    
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
    
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'image' => 'nullable|image|max:2048',
            'is_trend' => 'nullable|boolean', 
        ]);
    
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('uploads/products', 'public');
            $validated['image'] = $path;
        }
    
        $product->update($validated);
    
        return response()->json(['message' => 'Product updated successfully', 'product' => $product]);
    }
    
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

   
    public function delete($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
    public function getProductsByStore($store_id) 
    { 
        $store = Store::find($store_id);
    
        if (!$store) {
            return response()->json(['message' => 'Store not found'], 404);
        }
    
        $products = $store->products;
    
        if ($products->isEmpty()) {
            return response()->json(['message' => 'No products found '], 404);
        }
    
        return response()->json($products, 200);
    }
    
    public function search(Request $request)
{
    $validatedata = $request->validate([
        'name' => 'sometimes|string|max:255',
        'description' => 'sometimes|string|max:255',
        'price' => 'sometimes|numeric'
    ]);

    $query = Product::query();

    if (!empty($validatedata['name'])) {
        $query->where('name', 'like', '%' . $validatedata['name'] . '%');
    }

    if (!empty($validatedata['description'])) {
        $query->Where('description', 'like', '%' . $validatedata['description'] . '%');
    }
    if (!empty($validatedata['price'])) {
        $query->Where('price', '=', $validatedata['price']);
    }
    $products = $query->get();
    if ($products->isEmpty()) {
        return response()->json(['message' => 'Product not found'], 404);
    }
    return response()->json($products, 200);
}
public function getTrendProducts()
{
    {
        $trendProducts = Product::where('is_trend', true)->get();
    
        if ($trendProducts->isEmpty()) {
            return response()->json([
                'message' => 'Not found.'
            ], 404);
        }
    
        return response()->json( $trendProducts , 200);
    }
    
}


}

