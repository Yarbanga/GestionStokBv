<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function dashboardSummary(): array
    {
        $today = Carbon::today();
        $startOfWeek = Carbon::today()->startOfWeek();
        $startOfMonth = Carbon::today()->startOfMonth();

        $stockValue = Product::query()
            ->selectRaw('COALESCE(SUM(stock_quantity_kg * purchase_price_kg), 0) as value')
            ->value('value');

        return [
            'sales_today' => (float) Sale::query()->whereDate('sale_date', $today)->sum('total'),
            'sales_week' => (float) Sale::query()->whereDate('sale_date', '>=', $startOfWeek)->sum('total'),
            'sales_month' => (float) Sale::query()->whereDate('sale_date', '>=', $startOfMonth)->sum('total'),
            'purchases_month' => (float) Purchase::query()->whereDate('purchase_date', '>=', $startOfMonth)->sum('total'),
            'expenses_month' => (float) Expense::query()->whereDate('expense_date', '>=', $startOfMonth)->sum('amount'),
            'stock_value' => (float) $stockValue,
            'stock_total_kg' => (float) Product::query()->sum('stock_quantity_kg'),
            'products_count' => Product::query()->where('status', 'active')->count(),
            'low_stock_count' => Product::query()->whereColumn('stock_quantity_kg', '<=', 'minimum_stock_kg')->count(),
            'low_stock_products' => Product::query()
                ->whereColumn('stock_quantity_kg', '<=', 'minimum_stock_kg')
                ->orderBy('stock_quantity_kg')
                ->limit(10)
                ->get(),
            'customer_credit' => (float) Customer::query()->sum('balance'),
            'supplier_debt' => (float) Supplier::query()->sum('balance'),
            'top_products' => $this->topSellingProducts($startOfMonth, $today),
        ];
    }

    public function topSellingProducts(Carbon $from, Carbon $to, int $limit = 5)
    {
        return SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->whereBetween('sales.sale_date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('products.id', 'products.name')
            ->selectRaw('products.id, products.name, SUM(sale_items.quantity_kg) as total_kg, SUM(sale_items.total) as total_amount')
            ->orderByDesc('total_amount')
            ->limit($limit)
            ->get();
    }

    public function financialSummary(Carbon $from, Carbon $to): array
    {
        $revenue = (float) Sale::query()->whereBetween('sale_date', [$from->toDateString(), $to->toDateString()])->sum('total');
        $cogs = (float) SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.sale_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('COALESCE(SUM(sale_items.purchase_unit_price * sale_items.quantity), 0) as cogs')
            ->value('cogs');
        $expenses = (float) Expense::query()->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])->sum('amount');
        $purchases = (float) Purchase::query()->whereBetween('purchase_date', [$from->toDateString(), $to->toDateString()])->sum('total');

        $grossMargin = round($revenue - $cogs, 2);
        $netProfit = round($grossMargin - $expenses, 2);

        return [
            'revenue' => $revenue,
            'cogs' => $cogs,
            'gross_margin' => $grossMargin,
            'expenses' => $expenses,
            'purchases' => $purchases,
            'net_profit' => $netProfit,
        ];
    }

    public function stockMovementsReport(Carbon $from, Carbon $to, ?int $productId = null)
    {
        return DB::table('stock_movements')
            ->join('products', 'products.id', '=', 'stock_movements.product_id')
            ->whereBetween('stock_movements.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->when($productId, fn ($q) => $q->where('stock_movements.product_id', $productId))
            ->select('stock_movements.*', 'products.name as product_name', 'products.code as product_code')
            ->orderByDesc('stock_movements.created_at')
            ->get();
    }
}
