<?php

namespace App\Services;

use App\Models\OrderService;
use App\Models\OrderServiceItem;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderServiceService
{
    // -------------------------------------------------------------------------
    // Create / Update
    // -------------------------------------------------------------------------

    public function create(array $data, User $creator): OrderService
    {
        return DB::transaction(function () use ($data, $creator) {
            $os = OrderService::create([
                'customer_id'         => $data['customer_id'],
                'vehicle_id'          => $data['vehicle_id'],
                'created_by'          => $creator->id,
                'status'              => OrderService::STATUS_OPEN,
                'problem_description' => $data['problem_description'] ?? null,
                'diagnosis'           => $data['diagnosis'] ?? null,
                'notes'               => $data['notes'] ?? null,
                'total_amount'        => 0,
            ]);

            $this->recordHistory($os, OrderService::STATUS_OPEN, $creator);

            return $os->load(['customer', 'vehicle', 'creator']);
        });
    }

    public function update(OrderService $os, array $data): OrderService
    {
        $this->assertEditable($os);

        $os->update(array_filter([
            'problem_description' => $data['problem_description'] ?? null,
            'diagnosis'           => $data['diagnosis'] ?? null,
            'notes'               => $data['notes'] ?? null,
        ], fn ($v) => $v !== null));

        return $os->fresh(['customer', 'vehicle', 'creator', 'items']);
    }

    // -------------------------------------------------------------------------
    // Status transitions
    // -------------------------------------------------------------------------

    public function changeStatus(OrderService $os, string $newStatus, User $user, ?string $note = null): OrderService
    {
        if (! $os->canTransitionTo($newStatus)) {
            throw ValidationException::withMessages([
                'status' => "Cannot transition from [{$os->status}] to [{$newStatus}].",
            ]);
        }

        DB::transaction(function () use ($os, $newStatus, $user, $note) {
            $os->update(['status' => $newStatus]);
            $this->recordHistory($os, $newStatus, $user, $note);

            if ($newStatus === OrderService::STATUS_COMPLETED) {
                $this->onCompleted($os);
            }
        });

        return $os->fresh(['customer', 'vehicle', 'items', 'histories.changedBy']);
    }

    // -------------------------------------------------------------------------
    // Items management
    // -------------------------------------------------------------------------

    public function addItem(OrderService $os, array $data): OrderServiceItem
    {
        $this->assertEditable($os);

        $item = $this->resolveItem($data['type'], $data['item_id']);

        $unitPrice  = $data['unit_price'] ?? $item->price;
        $quantity   = $data['quantity'] ?? 1;
        $totalPrice = round($unitPrice * $quantity, 2);

        $osItem = $os->items()->create([
            'type'        => $data['type'],
            'item_id'     => $item->id,
            'item_name'   => $item->name,
            'unit_price'  => $unitPrice,
            'quantity'    => $quantity,
            'total_price' => $totalPrice,
        ]);

        $this->recalculateTotal($os);

        return $osItem;
    }

    public function removeItem(OrderService $os, int $itemId): void
    {
        $this->assertEditable($os);

        $item = $os->items()->findOrFail($itemId);
        $item->delete();

        $this->recalculateTotal($os);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function recalculateTotal(OrderService $os): void
    {
        $total = $os->items()->sum('total_price');
        $os->update(['total_amount' => $total]);
    }

    private function recordHistory(OrderService $os, string $status, User $user, ?string $note = null): void
    {
        $os->histories()->create([
            'status'     => $status,
            'changed_by' => $user->id,
            'note'       => $note,
            'changed_at' => now(),
        ]);
    }

    private function assertEditable(OrderService $os): void
    {
        if (in_array($os->status, [OrderService::STATUS_COMPLETED, OrderService::STATUS_CANCELED])) {
            throw ValidationException::withMessages([
                'os' => "Cannot modify an OS with status [{$os->status}].",
            ]);
        }
    }

    private function resolveItem(string $type, int $id): Service|Product
    {
        return match ($type) {
            'service' => Service::findOrFail($id),
            'product' => Product::findOrFail($id),
            default   => throw ValidationException::withMessages(['type' => "Unknown item type [{$type}]."]),
        };
    }

    /**
     * Hook called when an OS reaches "completed" status.
     * Plug financial and invoicing integrations here in the future.
     */
    private function onCompleted(OrderService $os): void
    {
        // TODO: event(new OrderServiceCompleted($os));
        // TODO: financial module integration
        // TODO: NF-e / NFS-e invoicing integration
    }
}
