<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ViewingController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\OrderHistoryController;

use App\Http\Controllers\DashboardController;

use App\Models\Product;

# ENDPOINT FOR LOGIN USER

# POST - Update, Create Data
Route::post('account/login', 'UserController@Login')->middleware('validate-api-key')->name('loginapi');


Route::post('/register', [UserController::class, 'register']);

# ENDPOINT FOR USER PROFILE
# GET - Retrieve, View
Route::get('account/profile', 'UserController@Profile')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('profileapi');

Route::post('account/change-password', 'UserController@ChangePassword')
    ->middleware(['validate-api-key', 'validate-access-token'])
    ->name('changepassowrdapi');

    Route::apiResource('tasks', 'TaskController');
    Route::apiResource('viewing', 'ViewingController');
    Route::apiResource('products', 'ProductController');

    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
        Route::put('/products/{product}', [ProductController::class, 'update']);
        Route::delete('/products/{product}', [ProductController::class, 'destroy']);
 
      // Fetch all products or filter by category
    Route::get('/products', function (Request $request) {
        $category_id = $request->query('category', '');
        if ($category_id) {
           
            $products = Product::where('category', 'like', '%' . $category_id . '%')->get();
        } else {
 
            $products = Product::all();
        }
        return response()->json($products);
    });
   
   
    Route::post('/products/upload-image/{product}', [ProductController::class, 'uploadImage']);


   
    // Route::get('/api/cart/{userId}', [CartController::class, 'getCart']);
   
    Route::get('/cart/{userId}', [CartController::class, 'getCart']);
 
    // Create a cart (POST)
    Route::post('/cart/create', [CartController::class, 'create']);
  
    // Route::get('/cart/{userId}', [CartController::class, 'getCart']);
   
    // Add an item to the cart (POST)
    Route::post('/cart/add', [CartController::class, 'addToCart']);
   
    // Update the cart item (PUT)
    Route::put('/cart/update/{cartId}', [CartController::class, 'updateCartItem']);
   
    // Optional: Remove an item from the cart (DELETE)
    Route::delete('/cart/removeItemCart/{cartId}', [CartController::class, 'removeItemCart']);
 
    Route::post('/orders', 'OrderController@store');

// Route to get an order by its ID
Route::get('/orders/{order_id}', [OrderController::class, 'show']);


// Route to get all orders by user ID
Route::get('/orders/user/{user_id}', [OrderController::class, 'getUserOrders']);

// Route to update order status
Route::put('/orders/{order_id}/status', [OrderController::class, 'updateStatus']);

Route::get('user/list', 'UserManagementController@index');

Route::apiResource('users', 'UserManagementController');

Route::get('/users', [UserManagementController::class, 'index']);
Route::post('/users', [UserManagementController::class, 'store']);
Route::get('/users/{id}', [UserManagementController::class, 'show']);
Route::put('/users/{id}', [UserManagementController::class, 'update']);
Route::delete('/users/{id}', [UserManagementController::class, 'destroy']);

Route::get('/order-history/{userId}', [OrderHistoryController::class, 'getOrderHistory']);

// Route::get('/order-stats', [DashboardController::class, 'getOrderStats']);


Route::get('/categories/total', [DashboardController::class, 'countCategories']);

Route::get('/count-users', [DashboardController::class, 'countUsers']);


Route::get('/count-orders', [DashboardController::class, 'countOrders']);

Route::get('/count-products', [DashboardController::class, 'countProducts']);

Route::get('/count-total-stock', [DashboardController::class, 'countTotalStock']);

Route::get('/count-pending-orders', [DashboardController::class, 'countPendingOrders']);


Route::get('/count-completed-orders', [DashboardController::class, 'countCompletedOrders']);

Route::get('/sum-completed-orders-total-price', [DashboardController::class, 'sumCompletedOrderTotalPrice']);


Route::get('/top-selling-products', [DashboardController::class, 'getTopSellingProducts']);



