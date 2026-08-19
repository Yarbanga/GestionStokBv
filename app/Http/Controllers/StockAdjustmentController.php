<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAdjustment;
use App\Services\AuditService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function index(): View
    {
        $adjustments = StockAdjustment::query()
            ->with('product', 'user')
            ->latest()
            ->paginate(30);

        return view('stock-adjustments.index', compact('adjustments'));
    }

    public function create(): View
    {
        $products = Product::where('status', 'active')->orderBy('name')->get();

        return view('stock-adjustments.create', compact('products'));
    }

    public function store(Request $request, StockService $stockService, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'physical_stock_kg' => 'required|numeric|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $before = (float) $product->stock_quantity_kg;

        $stockService->reconcile($product, (float) $data['physical_stock_kg'], $request->user(), $data['reason'] ?? null);

        $audit->log('stock.reconciled', $product, ['stock_quantity_kg' => $before], ['stock_quantity_kg' => $data['physical_stock_kg']]);

        return redirect()->route('stock-adjustments.index')->with('success', 'Inventaire enregistré, le stock a été ajusté.');
    }
}
