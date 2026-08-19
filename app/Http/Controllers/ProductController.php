<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Services\AuditService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('code', 'like', "%{$request->search}%");
            }))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->boolean('low_stock'), fn ($q) => $q->whereColumn('stock_quantity_kg', '<=', 'minimum_stock_kg'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        return view('products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, AuditService $audit, StockService $stockService): RedirectResponse
    {
        $openingStockKg = (float) $request->input('opening_stock_kg', 0);
        $data = $this->validated($request);

        $product = Product::create($data);
        $audit->log('product.created', $product, null, $product->toArray());

        if ($openingStockKg > 0) {
            $stockService->increase($product, $openingStockKg, 'other', $request->user(), reason: 'Stock initial');
        }

        return redirect()->route('products.index')->with('success', 'Produit créé avec succès.');
    }

    public function edit(Product $product): View
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product, AuditService $audit): RedirectResponse
    {
        $old = $product->toArray();
        $data = $this->validated($request, $product->id);

        $product->update($data);
        $audit->log('product.updated', $product, $old, $product->toArray());

        return redirect()->route('products.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->saleItems()->exists() || $product->purchaseItems()->exists()) {
            return back()->with('error', 'Impossible de supprimer : ce produit a des mouvements associés.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produit supprimé.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('products', 'code')->ignore($ignoreId)],
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'weight_per_bag' => 'nullable|numeric|min:0.01',
            'purchase_price_bag' => 'nullable|numeric|min:0',
            'sale_price_bag' => 'nullable|numeric|min:0',
            'purchase_price_kg' => 'required|numeric|min:0',
            'sale_price_kg' => 'required|numeric|min:0',
            'minimum_stock_kg' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        return $data;
    }
}
