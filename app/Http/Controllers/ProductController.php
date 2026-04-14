<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly CatalogService $catalogService) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->catalogService->listProducts($request->only('search')));
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->catalogService->createProduct($request->validated());
        return response()->json($product, 201);
    }

    public function update(StoreProductRequest $request, Product $product): JsonResponse
    {
        $product = $this->catalogService->updateProduct($product, $request->validated());
        return response()->json($product);
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->catalogService->deleteProduct($product);
        return response()->json(null, 204);
    }
}
