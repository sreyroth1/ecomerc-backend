<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $cartItems = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        return response()->json($cartItems, 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();
        $cartItem = Cart::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'message' => 'Cart updated successfully.',
            'item' => $cartItem->load('product')
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $cartItem = Cart::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $cartItem->delete();

        return response()->json([
            'message' => 'Item removed from cart.'
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();
        $productId = $request->product_id;
        $quantity = $request->quantity;

        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->update([
                'quantity' => $cartItem->quantity + $quantity
            ]);
        } else {
            $cartItem = Cart::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }

        return response()->json([
            'message' => 'Item added to cart.',
            'item' => $cartItem->load('product')
        ], 201);
    }

    public function checkout(Request $request)
    {
        $user = $request->user();

        // Get cart items with product information
        $cartItems = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        // Check if cart is empty
        if ($cartItems->isEmpty()) {
            return response()->json([
                'message' => 'Your cart is empty. Cannot process checkout.'
            ], 400);
        }

        try {
            $order = DB::transaction(function () use ($user, $cartItems) {

                $totalAmount = 0;

                foreach ($cartItems as $item) {
                    $totalAmount += $item->product->price * $item->quantity;
                }

                // Create order
                $order = Order::create([
                    'user_id' => $user->id,
                    'total_amount' => $totalAmount,
                    'status' => 'pending'
                ]);

                // Create order items
                foreach ($cartItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price
                    ]);
                }

                // Clear cart
                Cart::where('user_id', $user->id)->delete();

                return $order;
            });

            return response()->json([
                'message' => 'Order created successfully!',
                'order' => $order->load('items.product')
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Something went wrong during checkout.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}