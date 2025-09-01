<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Store;
class StoreController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:15|unique:stores,phone',
            'address' => 'required|string',
            'image' => 'required|image|max:3072'
            //'user_id' => 'required|exists:users,id', 
        ]);
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads/stores', 'public');
            $validatedData['image'] = $path;
        }
        $store = Store::create($validatedData);
        if ($store->image) {
            $store->image = asset('storage/' . $store->image);
         }

        return response()->json(['message' => 'Store created ', 'store' => $store], 201);
    }
  
    public function index()
    {
        $stores = Store::all();
        return response()->json($stores, 200);
    }
    public function show($id)
    {
        $store = Store::findOrFail($id);
        return response()->json($store, 200);
    }
    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        $store->delete();

        return response()->json(['message' => 'Store deleted '], 200);
    }
    public function getStoresForUser($userId)
{
    $stores = Store::where('user_id', $userId)->get();
    if ($stores->isEmpty()) {
        return response()->json(['message' => 'No stores found for this user'], 404);
    }
    return response()->json($stores, 200);
}
public function search(Request $request)
{
    $validatedata = $request->validate([
        'name' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:255'
    ]);

    $query = Store::query();

    if (!empty($validatedata['phone'])) {
        $query->where('phone', $validatedata['phone']);
    }

    if (!empty($validatedata['name'])) {
        $query->where('name', 'LIKE', '%' . $validatedata['name'] . '%');
    }

    if (!empty($validatedata['address'])) {
        $query->where('address', 'LIKE', '%' . $validatedata['address'] . '%');
    }

    $data = $query->get();

    if ($data->isEmpty()) {
        return response()->json(['message' => 'No stores found '], 404);
    }
    return response()->json([
        'count' => $data->count(),
        'stores' => $data
    ], 200);
    
}

}


