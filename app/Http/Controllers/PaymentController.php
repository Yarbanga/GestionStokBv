<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use App\Services\AuditService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::query()
            ->with(['payable', 'customer', 'supplier', 'user'])
            ->when($request->filled('method'), fn ($q) => $q->where('method', $request->method))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('payment_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('payment_date', '<=', $request->to))
            ->latest('payment_date')
            ->paginate(30)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function store(Request $request, PaymentService $paymentService, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'payable_type' => 'required|in:sale,purchase',
            'payable_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,orange_money,moov_money,wave,transfer,check,other',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $payable = $data['payable_type'] === 'sale'
            ? Sale::findOrFail($data['payable_id'])
            : Purchase::findOrFail($data['payable_id']);

        if ($data['amount'] > (float) $payable->amount_due) {
            return back()->with('error', 'Le montant payé dépasse le reste à payer.');
        }

        $payment = $paymentService->record(
            $payable,
            (float) $data['amount'],
            $data['method'],
            $request->user(),
            $data['reference'] ?? null,
            $data['notes'] ?? null,
        );

        $audit->log('payment.recorded', $payment, null, $payment->toArray());

        return back()->with('success', 'Paiement enregistré avec succès.');
    }
}
