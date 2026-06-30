<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryApiController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        
        // Return JSON with a 200 HTTP Success status code
        return response()->json($categories, 200);
    }
}