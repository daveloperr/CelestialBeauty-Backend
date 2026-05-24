<?php




// WALA TOH




// namespace App\Http\Controllers;

// use App\Models\Order;
// use App\Models\OrderItem;
// use App\Models\Product;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Crypt;
// use Carbon\Carbon;

// class CheckoutController extends Controller
// {
//      // Create a new order
//      public function createOrder(Request $request)
//      {
//          // Validate request data
//          $validator = Validator::make($request->all(), [
//              'user_id' => 'required|exists:users,id',
//              'cart_items' => 'required|array',
//              'cart_items.*.product_id' => 'required|exists:products,id',
//              'total_price' => 'required|numeric',
//              'user_details' => 'required|array',
//              'user_details.firstName' => 'required|string',
//              'user_details.lastName' => 'required|string',
//              'user_details.region' => 'required|string',
//              'payment_method' => 'required|in:COD,CreditCard',
//              // Add more validation for payment method, etc.
//          ]);
 
//          if ($validator->fails()) {
//              return response()->json(['error' => $validator->errors()], 422);
//          }
 
//          // Create a new order
//          $order = Order::create([
//              'user_id' => $request->user_id,
//              'order_total_price' => $request->total_price,
//              'order_datetime' => now(),
//              'payment_method' => $request->payment_method,
//              'shipping_address' => $request->user_details['address'],
//              'shipping_apartment' => $request->user_details['apartment'] ?? '',
//              'shipping_postal_code' => $request->user_details['postal_code'],
//              'shipping_city' => $request->user_details['city'],
//              'shipping_region' => $request->user_details['region'],
//              'shipping_phone' => $request->user_details['phone'],
//              'order_status' => 'Pending', // Default status
//          ]);
 
//          // Add order items
//          foreach ($request->cart_items as $cartItem) {
//              OrderItem::create([
//                  'order_id' => $order->id,
//                  'product_id' => $cartItem['product_id'],
//                  'quantity' => $cartItem['quantity'],
//                  'item_price' => $cartItem['price'],
//              ]);
//          }
 
//          return response()->json(['message' => 'Order created successfully!', 'order' => $order], 200);
//      }


    
//     public function updateOrderStatus($orderId, $status)
//     {
//         // Find the order
//         $order = Order::findOrFail($orderId);

//         // Update the order status
//         $order->order_status = $status;
//         $order->save();

//         return response()->json([
//             'message' => 'Order status updated successfully!',
//             'order' => $order,
//         ]);
//     }

//     public function processPayment($orderId)
//     {
//         // Find the order
//         $order = Order::findOrFail($orderId);

//         // Simulate payment processing (you can integrate with a payment gateway here)
//         $order->payment_status = 'Paid'; // Update payment status to paid
//         $order->save();

//         return response()->json([
//             'message' => 'Payment processed successfully!',
//             'order' => $order,
//         ]);
//     }

//     public function showOrder($orderId)
//     {
//         $order = Order::findOrFail($orderId);
//         return view('order.show', compact('order'));
//     }
// }
