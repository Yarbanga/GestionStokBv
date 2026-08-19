<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'supplier_id',
        'code',
        'name',
        'brand',
        'description',
        'image',
        'weight_per_bag',
        'purchase_price_bag',
        'sale_price_bag',
        'purchase_price_kg',
        'sale_price_kg',
        'stock_quantity_kg',
        'minimum_stock_kg',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'weight_per_bag' => 'decimal:2',
            'purchase_price_bag' => 'decimal:2',
            'sale_price_bag' => 'decimal:2',
            'purchase_price_kg' => 'decimal:2',
            'sale_price_kg' => 'decimal:2',
            'stock_quantity_kg' => 'decimal:2',
            'minimum_stock_kg' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function sellsByBag(): bool
    {
        return ! is_null($this->weight_per_bag) && (float) $this->weight_per_bag > 0;
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock_quantity_kg <= (float) $this->minimum_stock_kg;
    }

    /**
     * Nombre de sacs pleins et reste en kg pour l'affichage intelligent du stock (point 12 du cahier des charges).
     */
    public function stockAsBagsAndKg(): array
    {
        if (! $this->sellsByBag()) {
            return ['bags' => 0, 'remainder_kg' => (float) $this->stock_quantity_kg];
        }

        $stockCents = (int) round(((float) $this->stock_quantity_kg) * 100);
        $bagCents = (int) round(((float) $this->weight_per_bag) * 100);

        $bags = intdiv($stockCents, $bagCents);
        $remainderCents = $stockCents - ($bags * $bagCents);

        return [
            'bags' => $bags,
            'remainder_kg' => round($remainderCents / 100, 2),
        ];
    }
}
