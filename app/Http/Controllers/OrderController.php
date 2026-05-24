<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;  // Ensure to import Product model if needed for additional checks or information
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate request data
            $validated = $request->validate([
                'user_id' => 'required|integer',
                'order_total_price' => 'required|numeric',
                'payment_method' => 'required|string',
                'shipping_address' => 'required|string',
                'shipping_city' => 'required|string',
                'shipping_phone' => 'required|string',
                'credit_card_number' => 'nullable|string',
                'credit_card_expiry' => 'nullable|string',
                'credit_card_cvv' => 'nullable|string',
            ]);
    
            // Create the order
            $order = Order::create([
                'user_id' => $request->user_id,
                'order_total_price' => $request->order_total_price,
                'payment_method' => $request->payment_method,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_phone' => $request->shipping_phone,
                'credit_card_number' => $request->credit_card_number,
                'credit_card_expiry' => $request->credit_card_expiry,
                'credit_card_cvv' => $request->credit_card_cvv,
                'order_datetime' => now(), // Optionally add order date if not in the request
            ]);
    
            // Get cart items that haven't been checked out yet
            $cartItems = Cart::where('user_id', $request->user_id)
                ->where('isCheckoutDone', 0)  // Only unprocessed items
                ->get();
    
            // Associate cart items with the order (optional, if order_items table exists)
            // This is where you'd handle the cart items being linked to the order
            foreach ($cartItems as $item) {
                // Create a new record in the order_items table (if you have this table)
                // Example: $order->items()->create([...]);
                
                // You could also just mark them as checked out here, depending on your app structure.
                $item->update(['isCheckoutDone' => 1]);
            }

            // Return success response with order data
            return response()->json(['message' => 'Order created successfully!', 'order' => $order], 201);
    
        } catch (\Exception $e) {
            // Log the exception with a detailed message
            \Log::error('Order creation error: ' . $e->getMessage());
            
            // Return a detailed error response
            return response()->json([
                'error' => 'Something went wrong, please try again.',
                'details' => $e->getMessage(), // Send the actual error message for debugging
            ], 500);
        }
    }
}
