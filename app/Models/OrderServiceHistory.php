<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderServiceHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_service_id',
        'status',
        'changed_by',
        'note',
        'changed_at',
    ];

    protected $casts = ['changed_at' => 'datetime'];

    // --- Relationships ---

    public function orderService(): BelongsTo
    {
        return $this->belongsTo(OrderService::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
