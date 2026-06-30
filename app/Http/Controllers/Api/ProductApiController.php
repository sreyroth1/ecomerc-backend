<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // Fetch all products
    public function index()
    {
        $products = Product::with('category')
            ->withCount([
                'favoritedBy as wishlists_count',
                'reviews as reviews_count'
            ])
            ->withAvg('reviews', 'rating', 'avg_rating')
            ->get();

        return response()->json($products, 200);
    }

    // Fetch details for a specific single product
    public function show($id)
    {
        $product = Product::with('category')
            ->withCount([
                'favoritedBy as wishlists_count',
                'reviews as reviews_count'
            ])
            ->withAvg('reviews', 'rating', 'avg_rating')
            ->find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json($product, 200);
    }
}
