<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // GET: Show all products
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Product::all()
        ], 200);
    }

    // POST: Store new product
    public function store(Request $request)
    {
        // Basic validation (exam friendly)
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string',
            'category' => 'required|string',
            'price' => 'nullable|numeric'
        ]);

        $product = Product::create([
            'name' => $request->name,
            'code' => $request->code,
            'category' => $request->category,
            'price' => $request->price,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }
}
