<?php

namespace App\Services;

use App\Models\Vehicle;
use Illuminate\Pagination\LengthAwarePaginator;

class VehicleService
{
    public function list(array $filters = []): LengthAwarePaginator
    {
        return Vehicle::with('customer')
            ->when($filters['customer_id'] ?? null, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($filters['search'] ?? null, fn ($q, $s) =>
                $q->where('plate', 'like', "%{$s}%")
                  ->orWhere('model', 'like', "%{$s}%")
                  ->orWhere('brand', 'like', "%{$s}%")
            )
            ->orderBy('brand')
            ->paginate(20);
    }

    public function create(array $data): Vehicle
    {
        return Vehicle::create($data);
    }

    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $vehicle->update($data);
        return $vehicle->fresh('customer');
    }

    public function delete(Vehicle $vehicle): void
    {
        $vehicle->delete();
    }
}
