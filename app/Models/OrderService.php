<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'vehicle_id',
        'created_by',
        'status',
        'problem_description',
        'diagnosis',
        'notes',
        'total_amount',
        'financial_processed_at',
        'invoice_issued_at',
    ];

    protected $casts = [
        'total_amount'            => 'float',
        'financial_processed_at' => 'datetime',
        'invoice_issued_at'      => 'datetime',
    ];

    // --- Status constants ---

    const STATUS_OPEN             = 'open';
    const STATUS_WAITING_APPROVAL = 'waiting_approval';
    const STATUS_APPROVED         = 'approved';
    const STATUS_IN_PROGRESS      = 'in_progress';
    const STATUS_COMPLETED        = 'completed';
    const STATUS_CANCELED         = 'canceled';

    /**
     * Allowed forward transitions for each status.
     * The service layer enforces this map.
     */
    const STATUS_FLOW = [
        self::STATUS_OPEN             => [self::STATUS_WAITING_APPROVAL, self::STATUS_CANCELED],
        self::STATUS_WAITING_APPROVAL => [self::STATUS_APPROVED, self::STATUS_CANCELED],
        self::STATUS_APPROVED         => [self::STATUS_IN_PROGRESS, self::STATUS_CANCELED],
        self::STATUS_IN_PROGRESS      => [self::STATUS_COMPLETED, self::STATUS_CANCELED],
        self::STATUS_COMPLETED        => [],
        self::STATUS_CANCELED         => [],
    ];

    public function canTransitionTo(string $newStatus): bool
    {
        return in_array($newStatus, self::STATUS_FLOW[$this->status] ?? []);
    }

    // --- Relationships ---

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderServiceItem::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderServiceHistory::class);
    }
}
