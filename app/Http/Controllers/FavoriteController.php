<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Favorite;
use App\Models\Product;
class FavoriteController extends Controller
{
    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        if ($product->quantity < 1) {
            return response()->json(['message' => 'Product is out of stock.'], 400);
        }
        $favorite = Favorite::create([
            'user_id' => auth()->id(),
            'product_id' => $validated['product_id'],
        ]);
    
        return response()->json(['message' => 'Product added to favorites', 'favorite' => $favorite], 201);
    }
    
    public function storeOrder(Request $request)
    {
        $user = auth()->user();
    
        $favorites = Favorite::where('user_id', $user->id)
            ->whereNotNull('product_id')
            ->with('product') 
            ->get();
    
        if ($favorites->isEmpty()) {
            return response()->json(['message' => 'No favorite products to create an order.'], 404);
        }
    
        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'quantity' => $favorites->count(),
        ]);
    
        foreach ($favorites as $favorite) {
            $product = $favorite->product;
    
            
            if ($product->quantity < 1) {
                return response()->json(['message' => "Product '{$product->name}' is out of stock."], 400);
            }
    
          
            $product->decrement('quantity', 1);
    
            $order->products()->attach($product->id, ['quantity' => 1]);
        }
    
        return response()->json(['message' => 'Order created from favorites successfully', 'order' => $order], 201);
    }

    
    public function delete($id)
    {
        $favorite = Favorite::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $favorite->delete();

        return response()->json(['message' => 'Favorite deleted successfully'], 200);
    }

    public function update(Request $request, $id)
{
    $favorite = Favorite::where('id', $id)->where('user_id', auth()->id())->firstOrFail();

    $validated = $request->validate([
        'product_id' => 'nullable|exists:products,id',
    ]);

    if (isset($validated['product_id']) && $favorite->product_id !== $validated['product_id']) {
        if ($favorite->product_id) {
            $oldProduct = Product::find($favorite->product_id);
            $oldProduct->increment('quantity', 1);
        }

        $newProduct = Product::find($validated['product_id']);
        if ($newProduct && $newProduct->quantity < 1) {
            return response()->json(['message' => "Product '{$newProduct->name}' is out of stock."], 400);
        }

        if ($newProduct) {
            $newProduct->decrement('quantity', 1);
        }
    }

    $favorite->update($validated);

    return response()->json(['message' => 'Favorite updated successfully', 'favorite' => $favorite], 200);
}


    public function index()
    {
        $favorites = Favorite::where('user_id', auth()->id())
            ->with(['product', 'order'])
            ->get();

        return response()->json($favorites, 200);
    }
    public function show($id)
    {
        $favorite = Favorite::where('id', $id)
            ->where('user_id', auth()->id())
            ->with(['product', 'order'])
            ->firstOrFail();

        return response()->json($favorite, 200);
    }
}

