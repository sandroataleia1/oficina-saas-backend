<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderServiceItem extends Model
{
    protected $fillable = [
        'order_service_id',
        'type',
        'item_id',
        'item_name',
        'unit_price',
        'quantity',
        'total_price',
    ];

    protected $casts = [
        'unit_price'  => 'float',
        'total_price' => 'float',
        'quantity'    => 'integer',
    ];

    const TYPE_SERVICE = 'service';
    const TYPE_PRODUCT = 'product';

    // --- Relationships ---

    public function orderService(): BelongsTo
    {
        return $this->belongsTo(OrderService::class);
    }

    /**
     * Resolve the underlying service or product model.
     */
    public function resolvedItem(): Service|Product|null
    {
        return match ($this->type) {
            self::TYPE_SERVICE => Service::find($this->item_id),
            self::TYPE_PRODUCT => Product::find($this->item_id),
            default            => null,
        };
    }
}
