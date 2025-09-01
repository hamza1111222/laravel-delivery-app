<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    
    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            
            'quantity' => 'required|integer|min:1', 
        ]);  
        $totalPrice = 0;
        $user = auth()->user();
        $productModel = Product::findOrFail($id);
        
        if ($productModel->quantity < $validated['quantity']) {
            return response()->json([
                'sorry, the available_quantity is ' => $productModel->quantity
            ], 400);
        }
        $totalPrice = $productModel->price * $validated['quantity'];
    
        $order = Order::create([
            'status' => $validated['status'] ?? 'pending',
            'user_id' => $user->id,
        ]);
        $order->products()->attach($id, ['quantity' => $validated['quantity']]);

        $productModel->quantity -= $validated['quantity'];
        $productModel->save();

        return response()->json([
            'message' => 'Order created ',
            'order' => $order,
            'total_price' => $totalPrice,
        ], 201);
    }
    public function updateStatus(Request $request, $id)
    {
        $user = auth()->user();
    
        $validated = $request->validate([
            'status' => 'required|in:cancelled,completed',
        ]);
       
        $order = Order::with('products')->findOrFail($id);
      if ($order->status !== 'pending') {
            return response()->json(['message' => 'Cannot update  for orders that are not in pending status'], 400);
        }
        if ($user->id !== $order->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    
        if ($order->status !== 'cancelled' && $validated['status'] === 'cancelled') {
            foreach ($order->products as $product) {
                $product->quantity += $product->pivot->quantity; 
                $product->save();
            }
        }
        $order->status = $validated['status'];
        $order->save();
    
        return response()->json(['message' => 'Order updated ', 'order' => $order], 200);
    }
    
    
    public function updateQuantity(Request $request, $orderId)
{
    $user = auth()->user();
    
    $validated = $request->validate([
        'product_id' => 'required|exists:products,id', 
        'new_quantity' => 'required|integer|min:1',     
    ]);
    
    $order = Order::with('products')->findOrFail($orderId);
    
    if ($user->id !== $order->user_id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }
    
    if ($order->status !== 'pending') {
        return response()->json(['message' => 'must pending'], 400);
    }
    
    $product = $order->products->firstWhere('id', $validated['product_id']);
    
    if (!$product) {
        return response()->json(['message' => 'not found'], 404);
    }
    
    $currentQuantity = $product->pivot->quantity;
    $quantityDifference = $validated['new_quantity'] - $currentQuantity;
    
    if ($quantityDifference > 0) {
        if ($product->quantity < $quantityDifference) {
            return response()->json([
                'message' => ' the available_quantity is ',
                '' => $product->quantity
            ], 400);
        }
        $product->decrement('quantity', $quantityDifference);
    } else {
        $product->increment('quantity', abs($quantityDifference));
    }
    
    $order->products()->updateExistingPivot($product->id, [
        'quantity' => $validated['new_quantity']
    ]);
    
    return response()->json([
        'message' => 'updated',
        'new_quantity' => $validated['new_quantity'],
        'remaining_stock' => $product->fresh()->quantity
    ], 200);
}

    // public function index()
    // {
    //     $orders = Order::with('products')->get();

    //     return response()->json($orders, 200);
    // }
    public function index()
{
    $user = auth()->user(); 

    $orders = Order::where('user_id', $user->id) 
                   ->with('products')
                   ->get();

    return response()->json($orders, 200);
}
    public function delete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json( 200);
    }
    public function show($id)
{
    $user = auth()->user();

    $order = Order::where('id', $id)
                  ->where('user_id', $user->id) 
                  ->with('products')
                  ->firstOrFail(); 

    return response()->json($order, 200);
}
}