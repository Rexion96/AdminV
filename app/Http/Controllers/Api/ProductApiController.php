<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkDeleteRequest;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request): ProductCollection
    {
        $query = Product::with('category');

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by enabled status
        if ($request->filled('enabled')) {
            $enabled = filter_var($request->enabled, FILTER_VALIDATE_BOOLEAN);
            $query->where('enabled', $enabled);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate($request->get('per_page', 15));

        return new ProductCollection($products);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());
        $product->load('category');

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product): ProductResource
    {
        $product->load('category');
        return new ProductResource($product);
    }

    /**
     * Remove the specified product from storage (soft delete).
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ], 200);
    }

    /**
     * Bulk delete products.
     */
    public function bulkDelete(BulkDeleteRequest $request): JsonResponse
    {
        $deleted = Product::whereIn('id', $request->ids)->delete();

        return response()->json([
            'message' => 'Products deleted successfully.',
            'deleted_count' => $deleted,
        ], 200);
    }
}
