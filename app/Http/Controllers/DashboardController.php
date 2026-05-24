<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB; // Missing Import

class DashboardController extends Controller
{
    public function countCategories()
    {
        $totalCategories = Category::count();
        return response()->json(['total_categories' => $totalCategories]);
    }

    public function countUsers()
    {
        // Count the total number of users based on the user_id
        $totalUsers = User::count();

        // Return the count as a response
        return response()->json(['total_users' => $totalUsers]);
    }

    public function countOrders()
    {
        // Count the total number of orders based on order_id
        $totalOrders = Order::count();

        // Return the count as a response
        return response()->json(['total_orders' => $totalOrders]);
    }

    public function countProducts()
    {
        // Count the total number of products based on product_id
        $totalProducts = Product::count();

        // Return the count as a response
        return response()->json(['total_products' => $totalProducts]);
    }

    public function countTotalStock()
    {
        // Sum the quantity column to get the total stock
        $totalStock = Product::sum('quantity');

        // Return the total stock as a response
        return response()->json(['total_stock' => $totalStock]);
    }

    public function countPendingOrders()
{
    // Count the total number of orders with status 'Pending'
    $totalPendingOrders = Order::where('order_status', 'Pending')->count();

    // Return the count as a response
    return response()->json(['total_pending_orders' => $totalPendingOrders]);
}

public function countCompletedOrders()
{
    // Count the total number of orders with status 'accepted'
    $totalCompletedOrders = Order::where('order_status', 'Accepted')->count();

    // Return the count as a response
    return response()->json(['total_completed_orders' => $totalCompletedOrders]);
}

public function sumCompletedOrderTotalPrice()
{
    // Sum the total price of orders where the order_status is 'Accepted'
    $totalCompletedOrderPrice = Order::where('order_status', 'Accepted')
                                     ->sum('order_total_price');

    // Return the sum as a response
    return response()->json(['total_completed_order_price' => $totalCompletedOrderPrice]);
}

// public function getTopSellingProducts()
// {
//     $topSellingProducts = DB::table('carts')
//         ->join('products', 'carts.product_id', '=', 'products.id') // Join with products table
//         ->select('products.product_name', 'carts.product_id', DB::raw('SUM(carts.cart_quantity) as total_sold'))
//         ->where('carts.isCheckoutDone', 1)
//         ->groupBy('carts.product_id', 'products.product_name') // Group by both product_id and product_name
//         ->orderByDesc('total_sold')
//         ->limit(5)
//         ->get();

//     return response()->json(['top_selling_products' => $topSellingProducts]);
// }

public function getTopSellingProducts()
{
    // Fetch top-selling products by joining the carts and products tables
    $topSellingProducts = DB::table('carts')
        ->join('products', 'carts.product_id', '=', 'products.product_id')  // Join with products table
        ->select('products.productName', 'products.image', DB::raw('SUM(carts.cart_quantity) as total_sold')) // Select productName, image, and total sold quantity
        ->where('carts.isCheckoutDone', 1) // Ensure the cart is checked out
        ->groupBy('carts.product_id', 'products.productName', 'products.image') // Group by product_id, productName, and image
        ->orderByDesc('total_sold') // Order by total_sold in descending order
        ->limit(3) // Get top 5 products
        ->get();

    return response()->json(['top_selling_products' => $topSellingProducts]);
}


}
