<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    protected $fillable = [
        'product_id',
        'theoretical_stock_kg',
        'physical_stock_kg',
        'difference_kg',
        'reason',
        'user_id',
        'adjustment_date',
    ];

    protected function casts(): array
    {
        return [
            'theoretical_stock_kg' => 'decimal:2',
            'physical_stock_kg' => 'decimal:2',
            'difference_kg' => 'decimal:2',
            'adjustment_date' => 'date',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
