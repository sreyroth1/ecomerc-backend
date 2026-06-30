<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;

class ReviewApiController extends Controller
{
    // 1. Fetch reviews under a specific product (Publicly visible)
    public function index($productId)
    {
        // Check if product exists
        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        // Fetch reviews with the reviewer's name included
        $reviews = Review::where('product_id', $productId)
            ->with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($reviews, 200);
    }

    // 2. Submit a review for a product (Login required)
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5', // 1 to 5 stars
            'comment' => 'nullable|string|max:1000',
        ]);

        $userId = $request->user()->id;

        // Optional security: Prevent a user from reviewing the same product multiple times
        $alreadyReviewed = Review::where('user_id', $userId)
            ->where('product_id', $request->product_id)
            ->exists();

        if ($alreadyReviewed) {
            return response()->json([
                'message' => 'You have already submitted a review for this product.'
            ], 400); // 400 Bad Request
        }

        $review = Review::create([
            'user_id' => $userId,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'message' => 'Review submitted successfully!',
            'review' => $review->load('user:id,name')
        ], 201); // 201 Created
    }
}
