<?php
use App\Http\Controllers\UserController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\FavoriteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('register',[UserController::class,'register']);

 Route::post('login',[UserController::class,'login']);
 Route::post('logout',[UserController::class,'logout'])->middleware('auth:sanctum');
 Route::post('updateProfile',[UserController::class,'updateProfile'])->middleware('auth:sanctum');
 Route::middleware('auth:sanctum')->group(function () { 
 Route::get('/stores', [StoreController::class, 'index']); 
 Route::post('/stores', [StoreController::class, 'store']); 
 Route::get('/stores/{id}', [StoreController::class, 'show']);
 Route::put('/stores/{id}', [StoreController::class, 'update']); 
 Route::delete('/stores/{id}', [StoreController::class, 'destroy']); 
// Route::get('/stores/user/{userId}', [StoreController::class, 'getStoresByUserId']); 
 Route::get('/searchstores', [StoreController::class, 'search']); 
 Route::get('/products', [ProductController::class, 'index']); 
 Route::post('/products', [ProductController::class, 'store']); 
 Route::get('/products/{id}', [ProductController::class, 'show']); 
 Route::put('/products/{id}', [ProductController::class, 'update']); 
 Route::delete('/products/{id}', [ProductController::class, 'delete']); 
 Route::get('/getprouctsBystore/{store_id}', [ProductController::class, 'getProductsByStore']); 
 Route::get('/search', [ProductController::class, 'search']); 
 Route::get('/orders', [OrderController::class, 'index']); 
 Route::post('/orders/{id}', [OrderController::class, 'store']); 
 Route::get('/orders/{id}', [OrderController::class, 'show']); 
 Route::put('/orders/{id}', [OrderController::class, 'update']); 
 Route::delete('/orders/{id}', [OrderController::class, 'delete']); 
 Route::put('/updateordersstatus/{id}', [OrderController::class, 'updateStatus']);
 Route::put('/ordersquantity/{id}', [OrderController::class, 'updateQuantity']); 
 Route::get('/Trendproducts', [ProductController::class, 'getTrendProducts']);
 Route::get('/favorites', [FavoriteController::class, 'index']); 
 Route::post('/addproducttofavorites', [FavoriteController::class, 'storeProduct']); 
 Route::post('/favorites/order', [FavoriteController::class, 'storeOrder']); 
 Route::delete('/favorites/{id}', [FavoriteController::class, 'delete']); 
 Route::put('/favorites/{id}', [FavoriteController::class, 'update']); 
 Route::get('/favorites/{id}', [FavoriteController::class, 'show']); 
});