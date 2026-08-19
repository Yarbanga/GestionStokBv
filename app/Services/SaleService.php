<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(
        private readonly StockService $stockService,
        private readonly PaymentService $paymentService,
    ) {
    }

    /**
     * @param  array{customer_id?:int, sale_date:string, discount?:float, notes?:string, amount_paid?:float, payment_method?:string,
     *     items: array<int, array{product_id:int, unit:string, quantity:float, unit_price?:float}>} $data
     */
    public function create(array $data, User $user): Sale
    {
        return DB::transaction(function () use ($data, $user) {
            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'user_id' => $user->id,
                'invoice_number' => $this->nextInvoiceNumber(),
                'sale_date' => $data['sale_date'],
                'discount' => $data['discount'] ?? 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $subtotal = 0.0;

            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                $unit = $itemData['unit'];
                $quantity = (float) $itemData['quantity'];
                $quantityKg = $this->stockService->toKg($product, $quantity, $unit);

                $unitPrice = (float) ($itemData['unit_price']
                    ?? ($unit === 'bag' ? $product->sale_price_bag : $product->sale_price_kg));
                $purchaseUnitPrice = (float) ($unit === 'bag' ? $product->purchase_price_bag : $product->purchase_price_kg);

                $total = round($quantity * $unitPrice, 2);

                $sale->items()->create([
                    'product_id' => $product->id,
                    'unit' => $unit,
                    'quantity' => $quantity,
                    'quantity_kg' => $quantityKg,
                    'unit_price' => $unitPrice,
                    'purchase_unit_price' => $purchaseUnitPrice,
                    'total' => $total,
                ]);

                $this->stockService->decrease($product, $quantityKg, 'sale', $user, $sale);

                $subtotal += $total;
            }

            $discount = (float) ($data['discount'] ?? 0);
            $total = round($subtotal - $discount, 2);
            $amountPaid = (float) ($data['amount_paid'] ?? 0);

            $sale->update([
                'subtotal' => round($subtotal, 2),
                'total' => $total,
                'amount_due' => $total,
                'payment_status' => $this->paymentService->resolveStatus(0, $total),
            ]);

            if ($sale->customer_id) {
                // La dette du client augmente dès la création de la vente (point 15 du cahier des charges).
                $this->paymentService->debitCustomer($sale->customer, $total, $sale, "Vente {$sale->invoice_number}");
            }

            if ($amountPaid > 0) {
                $this->paymentService->record(
                    $sale->fresh(),
                    $amountPaid,
                    $data['payment_method'] ?? 'cash',
                    $user,
                );
            }

            return $sale->fresh(['items', 'customer']);
        });
    }

    private function nextInvoiceNumber(): string
    {
        $year = now()->year;
        $count = Sale::query()->whereYear('created_at', $year)->count() + 1;

        return sprintf('VTE-%d-%05d', $year, $count);
    }
}
