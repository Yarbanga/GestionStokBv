<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Convertit une quantité de sacs en kilogrammes pour un produit donné.
     */
    public function bagsToKg(Product $product, float $bags): float
    {
        return round($bags * (float) $product->weight_per_bag, 2);
    }

    /**
     * Convertit une quantité (sac ou kg) en kilogrammes, l'unité de référence du stock.
     */
    public function toKg(Product $product, float $quantity, string $unit): float
    {
        return $unit === 'bag' ? $this->bagsToKg($product, $quantity) : round($quantity, 2);
    }

    public function increase(
        Product $product,
        float $quantityKg,
        string $type,
        User $user,
        ?Model $reference = null,
        ?string $reason = null,
    ): StockMovement {
        return DB::transaction(function () use ($product, $quantityKg, $type, $user, $reference, $reason) {
            $locked = Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();

            $newStock = round((float) $locked->stock_quantity_kg + $quantityKg, 2);
            $locked->update(['stock_quantity_kg' => $newStock]);
            $product->setAttribute('stock_quantity_kg', $newStock);

            return StockMovement::create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity_kg' => $quantityKg,
                'stock_after_kg' => $newStock,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'reason' => $reason,
                'user_id' => $user->id,
            ]);
        });
    }

    public function decrease(
        Product $product,
        float $quantityKg,
        string $type,
        User $user,
        ?Model $reference = null,
        ?string $reason = null,
    ): StockMovement {
        return DB::transaction(function () use ($product, $quantityKg, $type, $user, $reference, $reason) {
            $locked = Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();

            if ((float) $locked->stock_quantity_kg < $quantityKg) {
                throw new InsufficientStockException(
                    "Stock insuffisant pour {$locked->name} : disponible {$locked->stock_quantity_kg} kg, demandé {$quantityKg} kg."
                );
            }

            $newStock = round((float) $locked->stock_quantity_kg - $quantityKg, 2);
            $locked->update(['stock_quantity_kg' => $newStock]);
            $product->setAttribute('stock_quantity_kg', $newStock);

            return StockMovement::create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity_kg' => -$quantityKg,
                'stock_after_kg' => $newStock,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
                'reason' => $reason,
                'user_id' => $user->id,
            ]);
        });
    }

    /**
     * Ajuste le stock suite à un inventaire physique (point 22 du cahier des charges).
     */
    public function reconcile(Product $product, float $physicalStockKg, User $user, ?string $reason = null): void
    {
        DB::transaction(function () use ($product, $physicalStockKg, $user, $reason) {
            $locked = Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();
            $theoretical = (float) $locked->stock_quantity_kg;
            $difference = round($physicalStockKg - $theoretical, 2);

            \App\Models\StockAdjustment::create([
                'product_id' => $product->id,
                'theoretical_stock_kg' => $theoretical,
                'physical_stock_kg' => $physicalStockKg,
                'difference_kg' => $difference,
                'reason' => $reason,
                'user_id' => $user->id,
                'adjustment_date' => now()->toDateString(),
            ]);

            if ($difference === 0.0) {
                return;
            }

            if ($difference > 0) {
                $this->increase($product, $difference, 'adjustment', $user, reason: $reason ?? 'Ajustement inventaire');
            } else {
                $this->decrease($product, abs($difference), 'adjustment', $user, reason: $reason ?? 'Ajustement inventaire');
            }
        });
    }
}
