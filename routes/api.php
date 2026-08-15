<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\AuthController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('/profile', [AuthController::class, 'profile']);

        Route::post('/logout', [AuthController::class, 'logout']);

    });

});
Route::apiResource('brands', BrandController::class);
    Route::apiResource('categories', CategoryController::class);


Route::apiResource('products', ProductController::class);
Route::post(
    '/products/{product}/images',
    [ProductImageController::class,'store']
);

Route::delete(
    '/products/images/{image}',
    [ProductImageController::class,'destroy']
);

Route::prefix('products')->group(function () {

    Route::get(
        '/{product}/images',
        [ProductImageController::class,'index']
    );

    Route::post(
        '/{product}/images',
        [ProductImageController::class,'store']
    );

});
Route::post(
    '/products/{product}/multiple-images',
    [ProductImageController::class,'uploadMultiple']
);

Route::delete(
    '/product-images/{id}',
    [ProductImageController::class,'destroy']
);


Route::apiResource('order-items', OrderItemController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('wishlists', WishlistController::class);
Route::apiResource('carts', CartController::class);
Route::apiResource('reviews', ReviewController::class);