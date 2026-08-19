<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'unit',
        'quantity',
        'quantity_kg',
        'unit_price',
        'purchase_unit_price',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'quantity_kg' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'purchase_unit_price' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function margin(): float
    {
        return ((float) $this->unit_price - (float) $this->purchase_unit_price) * (float) $this->quantity;
    }
}
