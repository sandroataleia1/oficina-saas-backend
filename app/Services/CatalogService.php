<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Handles both Services and Products (catalog items).
 */
class CatalogService
{
    // --- Workshop Services ---

    public function listServices(array $filters = []): LengthAwarePaginator
    {
        return Service::query()
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where('name', 'like', "%{$s}%")
            )
            ->orderBy('name')
            ->paginate(20);
    }

    public function createService(array $data): Service
    {
        return Service::create($data);
    }

    public function updateService(Service $service, array $data): Service
    {
        $service->update($data);
        return $service->fresh();
    }

    public function deleteService(Service $service): void
    {
        $service->delete();
    }

    // --- Products / Parts ---

    public function listProducts(array $filters = []): LengthAwarePaginator
    {
        return Product::query()
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%")
            )
            ->orderBy('name')
            ->paginate(20);
    }

    public function createProduct(array $data): Product
    {
        return Product::create($data);
    }

    public function updateProduct(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    public function deleteProduct(Product $product): void
    {
        $product->delete();
    }
}
