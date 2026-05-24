<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class CartController extends Controller
{
    // Get cart items for the user, only showing items where isCheckoutDone = 0
    public function getCart($userId)
    {
        $cartItems = Cart::where('user_id', $userId)
            ->where('isCheckoutDone', 0)  // Only select cart items where isCheckoutDone is 0
            ->with('product') // Load related product data
            ->get();

        return response()->json([
            'cart' => $cartItems->map(function ($item) {
                return [
                    'cart_id' => $item->cart_id,
                    'user_id' => $item->user_id,
                    'product' => [
                        'productName' => $item->product->productName,  // Product name
                        'category' => $item->product->category, 
                        'price' => $item->product->price, // Product price
                        'image' => asset('storage/' . $item->product->image), // Product image (assuming it's stored in storage/products/)
                    ],
                    'quantity' => $item->cart_quantity,
                    'cart_price' => $item->cart_price, // Cart price
                ];
            }),
        ]);
    }

    // Create a new cart for the user if one doesn't exist
    public function create(Request $request)
    {
        $userId = $request->input('user_id');

        // Validate userId if needed
        if (!$userId) {
            return response()->json(['message' => 'User ID is required'], 400);
        }

        try {
            // Create a new cart for the user
            $cart = Cart::create([
                'user_id' => $userId,
                'total_price' => 0, // Initialize total price to 0
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json(['cart_id' => $cart->cart_id], 201);  // Return the cart ID
        } catch (\Exception $e) {
            \Log::error('Error creating cart: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create cart'], 500);
        }
    }

    // Add a product to the cart
    public function addToCart(Request $request)
    {
        // Get the user ID, product ID, and quantity from the request
        $userId = $request->user_id;
        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Validate that the quantity is a positive integer
        if ($quantity < 1) {
            return response()->json(['message' => 'Quantity must be at least 1'], 400);
        }

        // Find the product to get its price
        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['message' => 'Product not found!'], 404);
        }

        // Calculate the total price for the cart item
        $totalPrice = $product->price * $quantity;

        // Check if the user already has a cart
        $cart = Cart::where('user_id', $userId)->first();

        if ($cart) {
            // Check if the product already exists in the cart
            $existingProduct = Cart::where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('isCheckoutDone', 0)  // Ensure item is not checked out
                ->first();

            if ($existingProduct) {
                // If the product already exists, update the quantity and recalculate total price
                $existingProduct->cart_quantity += $quantity;  // Add to existing quantity
                $existingProduct->total_price = $existingProduct->cart_quantity * $product->price;  // Recalculate total price
                $existingProduct->cart_price = $product->price;  // Keep the original price
                $existingProduct->save();

                return response()->json(['message' => 'Product quantity updated in cart!']);
            } else {
                // If the product doesn't exist in the cart, create a new cart item
                $newCartItem = new Cart();
                $newCartItem->user_id = $userId;
                $newCartItem->product_id = $productId;
                $newCartItem->cart_quantity = $quantity;
                $newCartItem->total_price = $totalPrice;
                $newCartItem->cart_price = $product->price;  // Store the original price of the product
                $newCartItem->save();

                return response()->json(['message' => 'Product added to cart!']);
            }
        } else {
            // If the user doesn't have a cart, create a new one and add the item
            $newCartItem = new Cart();
            $newCartItem->user_id = $userId;
            $newCartItem->product_id = $productId;
            $newCartItem->cart_quantity = $quantity;
            $newCartItem->total_price = $totalPrice;
            $newCartItem->cart_price = $product->price;  // Store the original price of the product
            $newCartItem->save();

            return response()->json(['message' => 'Product added to new cart!']);
        }
    }

    // Update the quantity of a product in the cart
    public function updateCartItem(Request $request, $cartId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::find($cartId);
        if (!$cart) {
            return response()->json(['error' => 'Cart not found'], 404);
        }

        if ($validated['quantity'] < 1) {
            return response()->json(['error' => 'Quantity must be at least 1'], 400);
        }

        // Find the product to get its price
        $product = Product::find($request->product_id);
        if (!$product) {
            return response()->json(['message' => 'Product not found!'], 404);
        }

        // Update the cart's quantity and recalculate the total price
        $cart->cart_quantity = $validated['quantity'];
        $cart->total_price = $product->price * $validated['quantity']; // Recalculate total price
        $cart->save();

        return response()->json([
            'message' => 'Cart updated successfully',
            'cart' => $cart,
        ]);
    }

    // Remove an item from the cart
    public function removeItemCart($cartId)
    {
        // Find the cart item by cart ID
        $cartItem = Cart::find($cartId);

        // If cart item is not found, return a 404 response
        if (!$cartItem) {
            return response()->json(['error' => 'Cart item not found'], 404);
        }

        // Delete the cart item
        $cartItem->delete();

        // Return a success message
        return response()->json([
            'message' => 'Item removed from cart successfully',
        ]);
    }
}
