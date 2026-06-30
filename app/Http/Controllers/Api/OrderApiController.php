<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderApiController extends Controller
{
    // 1. View all orders placed by the current user
    public function index(Request $request)
    {
        $user = $request->user();

        // Fetch orders belonging ONLY to this user, newest first
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders, 200);
    }

    // 2. View specific order details
    public function show(Request $request, $id)
    {
        $user = $request->user();

        // Find the order, eager loading the items and related products
        $order = Order::with('items.product')->find($id);

        // Security Check: Ensure the order exists
        if (!$order) {
            return response()->json([
                'message' => 'Order not found.'
            ], 404);
        }

        // Security Check: Enforce that each user sees ONLY their orders
        if ($order->user_id !== $user->id) {
            return response()->json([
                'message' => 'Unauthorized access. You do not own this order record.'
            ], 403); // 403 Forbidden
        }

        return response()->json($order, 200);
    }
}