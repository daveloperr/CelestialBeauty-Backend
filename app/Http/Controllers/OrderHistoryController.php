<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderHistoryController extends Controller
{
    // Get the order history for a given user
    public function getOrderHistory($userId)
    {
        // Fetch all orders for the specified user, including necessary fields
        $orders = Order::where('user_id', $userId)
            ->select(
                'order_id',
                'order_status',
                'order_total_price',
                'shipping_address',
                'order_datetime',
                'payment_method',
                'credit_card_number',
                'credit_card_expiry',
                'credit_card_cvv'
            )
            ->get();

        // Check if orders exist
        if ($orders->isEmpty()) {
            return response()->json(['message' => 'No orders found for this user.'], 404);
        }

        // Format the orders for response
        $formattedOrders = $orders->map(function ($order) {
            $formattedOrder = [
                'order_id' => $order->order_id,
                'order_status' => $order->order_status,
                'order_total_price' => $order->order_total_price,
                'shipping_address' => $order->shipping_address,
                'order_datetime' => $order->order_datetime,
                'payment_method' => $order->payment_method,
            ];

            // Include credit card details if the payment method is CreditCard
            if ($order->payment_method === 'CreditCard') {
                $formattedOrder['credit_card_details'] = [
                    'credit_card_number' => $order->credit_card_number,
                    'credit_card_expiry' => $order->credit_card_expiry,
                    'credit_card_cvv' => $order->credit_card_cvv,
                ];
            }

            return $formattedOrder;
        });

        // Return the formatted orders as a JSON response
        return response()->json(['orders' => $formattedOrders]);
    }
}
