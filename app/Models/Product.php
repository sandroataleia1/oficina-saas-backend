<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'price', 'stock_quantity', 'sku'];

    protected $casts = [
        'price'          => 'float',
        'stock_quantity' => 'integer',
    ];

    public function hasStock(int $qty = 1): bool
    {
        return $this->stock_quantity >= $qty;
    }
}
