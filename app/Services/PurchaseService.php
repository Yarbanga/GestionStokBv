<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly PaymentService $paymentService,
    ) {
    }

    /**
     * @param  array{supplier_id:int, purchase_date:string, discount?:float, notes?:string, amount_paid?:float, payment_method?:string,
     *     items: array<int, array{product_id:int, unit:string, quantity:float, unit_price:float}>} $data
     */
    public function create(array $data, User $user): Purchase
    {
        return DB::transaction(function () use ($data, $user) {
            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'],
                'user_id' => $user->id,
                'reference' => $this->nextReference(),
                'purchase_date' => $data['purchase_date'],
                'discount' => $data['discount'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $subtotal = 0.0;

            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $quantityKg = $this->stockService->toKg($product, (float) $itemData['quantity'], $itemData['unit']);
                $total = round((float) $itemData['quantity'] * (float) $itemData['unit_price'], 2);

                $purchase->items()->create([
                    'product_id' => $product->id,
                    'unit' => $itemData['unit'],
                    'quantity' => $itemData['quantity'],
                    'quantity_kg' => $quantityKg,
                    'unit_price' => $itemData['unit_price'],
                    'total' => $total,
                ]);

                $this->stockService->increase($product, $quantityKg, 'purchase', $user, $purchase);

                $subtotal += $total;
            }

            $discount = (float) ($data['discount'] ?? 0);
            $total = round($subtotal - $discount, 2);
            $amountPaid = (float) ($data['amount_paid'] ?? 0);

            $purchase->update([
                'subtotal' => round($subtotal, 2),
                'total' => $total,
                'amount_due' => $total,
                'payment_status' => $this->paymentService->resolveStatus(0, $total),
            ]);

            // La dette envers le fournisseur augmente dès la création de l'achat.
            $this->paymentService->debitSupplier($purchase->supplier, $total, $purchase, "Achat {$purchase->reference}");

            if ($amountPaid > 0) {
                $this->paymentService->record(
                    $purchase->fresh(),
                    $amountPaid,
                    $data['payment_method'] ?? 'cash',
                    $user,
                );
            }

            return $purchase->fresh(['items', 'supplier']);
        });
    }

    private function nextReference(): string
    {
        $year = now()->year;
        $count = Purchase::query()->whereYear('created_at', $year)->count() + 1;

        return sprintf('ACH-%d-%05d', $year, $count);
    }
}
