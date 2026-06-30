<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class WishlistApiController extends Controller
{
    // 1. View Wishlist List
    public function index(Request $request)
    {
        // Fetch products belonging to the logged-in user
        $wishlist = $request->user()->wishlistedProducts()->with('category')->get();

        return response()->json($wishlist, 200);
    }

    // 2. Add Product to Wishlist
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $user = $request->user();
        $productId = $request->product_id;

        // Check if the item is already wishlisted to prevent duplicate entries
        $exists = $user->wishlistedProducts()->where('product_id', $productId)->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Product is already in your wishlist.'
            ], 400); // 400 Bad Request
        }

        // Attach the product to the user's wishlist record
        $user->wishlistedProducts()->attach($productId);

        return response()->json([
            'message' => 'Product added to wishlist successfully.'
        ], 201);
    }

    // 3. Remove Product from Wishlist
    public function destroy(Request $request, $productId)
    {
        $user = $request->user();

        // Check if the entry actually exists before trying to detach it
        $exists = $user->wishlistedProducts()->where('product_id', $productId)->exists();

        if (!$exists) {
            return response()->json([
                'message' => 'Product not found in your wishlist.'
            ], 404);
        }

        // Detach the link between this user and product
        $user->wishlistedProducts()->detach($productId);

        return response()->json([
            'message' => 'Product removed from wishlist successfully.'
        ], 200);
    }
}
