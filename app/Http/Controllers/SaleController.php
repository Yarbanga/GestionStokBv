<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\AuditService;
use App\Services\SaleService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = Sale::query()
            ->with('customer')
            ->when($request->filled('customer_id'), fn ($q) => $q->where('customer_id', $request->customer_id))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('sale_date', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('sale_date', '<=', $request->to))
            ->latest('sale_date')
            ->paginate(20)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get();

        return view('sales.index', compact('sales', 'customers'));
    }

    public function create(): View
    {
        return view('sales.form', [
            'customers' => Customer::orderBy('name')->get(),
            'products' => Product::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, SaleService $saleService, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'amount_paid' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|in:cash,orange_money,moov_money,wave,transfer,check,other',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.unit' => 'required|in:bag,kg',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'nullable|numeric|min:0',
        ]);

        try {
            $sale = $saleService->create($data, $request->user());
        } catch (InsufficientStockException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $audit->log('sale.created', $sale, null, $sale->toArray());

        return redirect()->route('sales.show', $sale)->with('success', "Vente {$sale->invoice_number} enregistrée avec succès.");
    }

    public function show(Sale $sale): View
    {
        $sale->load('items.product', 'customer', 'payments.user');

        return view('sales.show', compact('sale'));
    }

    public function invoice(Sale $sale): Response
    {
        $sale->load('items.product', 'customer');

        $pdf = Pdf::loadView('sales.invoice', compact('sale'));

        return $pdf->stream("facture-{$sale->invoice_number}.pdf");
    }
}
