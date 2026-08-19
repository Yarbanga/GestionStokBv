<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerAccount;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\SupplierAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Enregistre un paiement contre une vente ou un achat, et met à jour la dette du client/fournisseur.
     */
    public function record(
        Sale|Purchase $payable,
        float $amount,
        string $method,
        User $user,
        ?string $reference = null,
        ?string $notes = null,
        ?string $paymentDate = null,
    ): Payment {
        return DB::transaction(function () use ($payable, $amount, $method, $user, $reference, $notes, $paymentDate) {
            $payment = Payment::create([
                'payable_type' => $payable->getMorphClass(),
                'payable_id' => $payable->getKey(),
                'customer_id' => $payable instanceof Sale ? $payable->customer_id : null,
                'supplier_id' => $payable instanceof Purchase ? $payable->supplier_id : null,
                'user_id' => $user->id,
                'amount' => $amount,
                'method' => $method,
                'reference' => $reference,
                'payment_date' => $paymentDate ?? now()->toDateString(),
                'notes' => $notes,
            ]);

            $locked = $payable::query()->whereKey($payable->getKey())->lockForUpdate()->firstOrFail();
            $newPaid = round((float) $locked->amount_paid + $amount, 2);
            $newDue = round((float) $locked->total - $newPaid, 2);

            $locked->update([
                'amount_paid' => $newPaid,
                'amount_due' => max($newDue, 0),
                'payment_status' => $this->resolveStatus($newPaid, (float) $locked->total),
            ]);

            if ($payable instanceof Sale && $payable->customer_id) {
                $this->creditCustomer($payable->customer, $amount, $payment, "Paiement facture {$payable->invoice_number}");
            }

            if ($payable instanceof Purchase) {
                $this->creditSupplier($payable->supplier, $amount, $payment, "Paiement achat {$payable->reference}");
            }

            return $payment;
        });
    }

    public function debitCustomer(Customer $customer, float $amount, Model $source, ?string $description = null): CustomerAccount
    {
        $locked = Customer::query()->whereKey($customer->getKey())->lockForUpdate()->firstOrFail();
        $balance = round((float) $locked->balance + $amount, 2);
        $locked->update(['balance' => $balance]);
        $customer->setAttribute('balance', $balance);

        return CustomerAccount::create([
            'customer_id' => $customer->id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_after' => $balance,
            'source_type' => $source->getMorphClass(),
            'source_id' => $source->getKey(),
            'description' => $description,
        ]);
    }

    public function creditCustomer(Customer $customer, float $amount, Model $source, ?string $description = null): CustomerAccount
    {
        $locked = Customer::query()->whereKey($customer->getKey())->lockForUpdate()->firstOrFail();
        $balance = round((float) $locked->balance - $amount, 2);
        $locked->update(['balance' => $balance]);
        $customer->setAttribute('balance', $balance);

        return CustomerAccount::create([
            'customer_id' => $customer->id,
            'type' => 'credit',
            'amount' => $amount,
            'balance_after' => $balance,
            'source_type' => $source->getMorphClass(),
            'source_id' => $source->getKey(),
            'description' => $description,
        ]);
    }

    public function debitSupplier(Supplier $supplier, float $amount, Model $source, ?string $description = null): SupplierAccount
    {
        $locked = Supplier::query()->whereKey($supplier->getKey())->lockForUpdate()->firstOrFail();
        $balance = round((float) $locked->balance + $amount, 2);
        $locked->update(['balance' => $balance]);
        $supplier->setAttribute('balance', $balance);

        return SupplierAccount::create([
            'supplier_id' => $supplier->id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_after' => $balance,
            'source_type' => $source->getMorphClass(),
            'source_id' => $source->getKey(),
            'description' => $description,
        ]);
    }

    public function creditSupplier(Supplier $supplier, float $amount, Model $source, ?string $description = null): SupplierAccount
    {
        $locked = Supplier::query()->whereKey($supplier->getKey())->lockForUpdate()->firstOrFail();
        $balance = round((float) $locked->balance - $amount, 2);
        $locked->update(['balance' => $balance]);
        $supplier->setAttribute('balance', $balance);

        return SupplierAccount::create([
            'supplier_id' => $supplier->id,
            'type' => 'credit',
            'amount' => $amount,
            'balance_after' => $balance,
            'source_type' => $source->getMorphClass(),
            'source_id' => $source->getKey(),
            'description' => $description,
        ]);
    }

    public function resolveStatus(float $amountPaid, float $total): string
    {
        if ($amountPaid <= 0) {
            return 'unpaid';
        }

        return $amountPaid >= $total ? 'paid' : 'partial';
    }
}
