<?php

namespace App\Http\Controllers;

//use Hash;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\AuthUser as Authenticatable;
use Illuminate\Support\Facades\Storage;
class UserController extends Controller
{
    public function register(Request $request)
    {
   $validatedata=$request->validate([
    'name' => 'required|string|max:255',
    'phone'     => 'required|string|unique:users,phone|max:15',
    'password'  => 'required|string|min:8|confirmed',
    'address'   => 'required|string', 
    'image'     => 'nullable|image|max:2048'
      ]);
       $validatedata['password']=Hash::make(  $validatedata['password']);

       if ($request->hasFile('image')) {
        $path = $request->file('image')->store('uploads/users', 'public');
        $validatedata['image'] = $path;
    }
    $user = User::create($validatedata);  
    if ($user->image) {
       $user->image = asset('storage/' . $user->image);
    }
    
    return response()->json($user, 201);
}
// public function register(Request $request)
// {
//     $validatedData = $request->validate([
//         'phone' => 'required|string|unique:users,phone|max:15',
//         'password' => 'required|string|min:8|confirmed',
//     ]);

//     $user = User::create([
//         'phone' => $validatedData['phone'],
//         'password' => Hash::make($validatedData['password']),
//     ]);

//     return response()->json(['message' => 'User registered ', 'user' => $user], 201);
// }
    public function login(Request $request  )
    {
      $validatedata = $request->validate([
        'phone' => 'required|string', 
        'password' => 'required|string',
    ]);
    if(!Auth::attempt($request->only('phone','password'))){
      
      return response()->json(['message'=>'invalid phone or password'],401);
    }
    $user = User::where('phone', $request->phone)->first();
      $token=$user->createToken('login token')->plainTextToken;
      return response()->json([
        'message' => 'Login successful',
        'access_token' => $token,'user' => $user], 200);
    }
    // public function completeProfile(Request $request)
    // {
    //     $user = $request->user();

    //     $validatedData = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'address' => 'required|string',
    //         'image' => 'nullable|image|max:2048',
    //     ]);
  
    //     if ($request->hasFile('image')) {
    //         if ($user->image) {
    //             Storage::disk('public')->delete($user->image);
    //         }

    //         $path = $request->file('image')->store('uploads/users', 'public');
    //         $validatedData['image'] = $path;
    //     }
    //     $user->update($validatedData);
    //     return response()->json(['message' => 'completed ', 'user' => $user], 200);
    // }

    public function logout(Request $request  )
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out '], 200);
    }
    public function logoutfrom_allToken(Request $request  )
    {
      $request->user()->tokens()->delete();

      return response()->json(['message' => 'logged from all devices successfully'], 200);
    }
//     public function forgotPassword(Request $request)
// {
//     $validatedData = $request->validate([
//         'name' => 'required|string|max:255',
//         'phone'     => 'required|string|max:15',
//         'address'   => 'required|string',
//         'password'  => 'required|string|min:8|confirmed',
//     ]);

//     $user = User::where('phone', $validatedData['phone'])
//                 ->where('firstname', $validatedData['firstname'])
//                 ->where('lastname', $validatedData['lastname'])
//                 ->where('address', $validatedData['address'])
//                 ->first();

//     if (!$user) {
//         return response()->json(['message' => 'User information does not match'], 404);
//     }

//     $user->update(['password' => Hash::make($validatedData['password'])]);

//     return response()->json(['message' => 'Password updated successfully'], 200);
// }
public function updateProfile(Request $request)
{
  $user = $request->user();
   try{
   
    $validatedData = $request->validate([
        'name' => 'sometimes|string|max:255',
        'address' => 'sometimes|string|max:255',
        'image' => 'nullable|image|max:2048',
        'phone' => 'sometimes|string|unique:users,phone,' . auth()->id(),
    ]);
    if ($request->hasFile('image')) {
        if ($user->image) {
            Storage::disk('public')->delete($user->image);
        }
        $path = $request->file('image')->store('uploads/users', 'public');
        $validatedData['image'] = $path;
    }
   $user->update($validatedData);

  return response()->json(['message' => 'Profile updated ']);
} catch (\Illuminate\Validation\ValidationException $e) {
    return response()->json(['message' => $e->getMessage()], 422);
} catch (\Exception $e) {
    return response()->json(['message' => 'حدث خطأ أثناء التحديث!'], 500);
}
}

}
