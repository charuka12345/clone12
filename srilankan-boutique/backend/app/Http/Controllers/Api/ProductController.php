<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Validate input parameters
        $validated = $request->validate([
            'category' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'new_arrivals' => 'nullable|boolean',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $perPage = $validated['per_page'] ?? 12;
        
        $query = Product::with(['category', 'variants.color', 'variants.size'])
            ->where('is_active', true);

        if (!empty($validated['category'])) {
            $query->whereHas('category', fn($q) => $q->where('slug', $validated['category']));
        }

        if (!empty($validated['featured'])) {
            $query->where('is_featured', true);
        }

        if (!empty($validated['new_arrivals'])) {
            $query->where('created_at', '>', now()->subDays(30));
        }

        $products = $query->paginate($perPage);

        return ProductResource::collection($products);
    }

    public function show($slug)
    {
        try {
            $product = Product::where('slug', $slug)
                ->where('is_active', true)
                ->with(['category', 'variants.color', 'variants.size', 'reviews.customer'])
                ->firstOrFail();

            return new ProductResource($product);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Product not found',
                'status' => 'error'
            ], 404);
        }
    }

    public function featured()
    {
        $products = Product::where('is_featured', true)
            ->where('is_active', true)
            ->with(['category', 'variants.color', 'variants.size'])
            ->take(8)
            ->get();

        return ProductResource::collection($products);
    }
}