<x-app-layout>
    <x-slot name="header">Tableau de bord</x-slot>

    <!-- Welcome header -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Bonjour, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
            <p class="mt-0.5 text-sm text-gray-500">{{ ucfirst(now()->locale('fr')->isoFormat('dddd D MMMM YYYY')) }}</p>
        </div>
        <div class="flex items-center gap-2">
            @can('sales.manage')
            <a href="{{ route('sales.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Nouvelle vente
            </a>
            @endcan
            @can('purchases.manage')
            <a href="{{ route('purchases.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-300 transition hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Nouvel achat
            </a>
            @endcan
        </div>
    </div>

    @if ($summary['low_stock_count'] > 0)
        <div class="mb-6 flex items-center gap-3 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
            <svg class="h-5 w-5 flex-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
            <span><strong class="font-semibold">{{ $summary['low_stock_count'] }} produit(s)</strong> {{ $summary['low_stock_count'] > 1 ? 'sont' : 'est' }} en dessous du stock minimum.</span>
        </div>
    @endif

    <!-- Primary KPIs -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card icon="cash" tone="brand" label="Ventes du jour" :value="number_format($summary['sales_today'], 0, ',', ' ').' F'" />
        <x-stat-card icon="trend-up" tone="brand" label="Ventes du mois" :value="number_format($summary['sales_month'], 0, ',', ' ').' F'" :hint="'Semaine : '.number_format($summary['sales_week'], 0, ',', ' ').' F'" />
        <x-stat-card icon="cash" :tone="$financial['net_profit'] >= 0 ? 'brand' : 'red'" label="Bénéfice net (mois)" :value="number_format($financial['net_profit'], 0, ',', ' ').' F'" hint="Marge - dépenses" />
        <x-stat-card icon="box" label="Valeur du stock" :value="number_format($summary['stock_value'], 0, ',', ' ').' F'" :hint="number_format($summary['stock_total_kg'], 0, ',', ' ').' kg au total'" />
    </div>

    <!-- Secondary KPIs -->
    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card icon="truck" label="Achats du mois" :value="number_format($summary['purchases_month'], 0, ',', ' ').' F'" />
        <x-stat-card icon="cart" label="Dépenses du mois" :value="number_format($summary['expenses_month'], 0, ',', ' ').' F'" />
        <x-stat-card icon="users" tone="amber" label="Crédits clients" :value="number_format($summary['customer_credit'], 0, ',', ' ').' F'" hint="Montant dû par les clients" />
        <x-stat-card icon="truck" tone="amber" label="Dettes fournisseurs" :value="number_format($summary['supplier_debt'], 0, ',', ' ').' F'" hint="Montant dû aux fournisseurs" />
    </div>

    <!-- Detail panels -->
    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h3 class="flex items-center gap-2 font-semibold text-gray-800">
                    <svg class="h-5 w-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                    Produits en stock faible
                </h3>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">{{ $summary['low_stock_count'] }}</span>
            </div>
            <div class="p-2">
                @if ($summary['low_stock_products']->isEmpty())
                    <p class="px-3 py-6 text-center text-sm text-gray-400">Tous les produits sont au-dessus du seuil minimum.</p>
                @else
                    <ul class="divide-y divide-gray-50">
                        @foreach ($summary['low_stock_products'] as $product)
                            <li>
                                <a href="{{ route('products.edit', $product) }}" class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm transition hover:bg-gray-50">
                                    <span class="font-medium text-gray-700">{{ $product->name }}</span>
                                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-600">{{ number_format($product->stock_quantity_kg, 0, ',', ' ') }} kg</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h3 class="flex items-center gap-2 font-semibold text-gray-800">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-8.25-4.5L3.75 7.5m16.5 0l-8.25 4.5m8.25-4.5v9l-8.25 4.5m0-9L3.75 7.5m8.25 4.5v9M3.75 7.5v9l8.25 4.5" /></svg>
                    Produits les plus vendus
                </h3>
                <span class="text-xs text-gray-400">Ce mois-ci</span>
            </div>
            <div class="p-2">
                @if ($summary['top_products']->isEmpty())
                    <p class="px-3 py-6 text-center text-sm text-gray-400">Aucune vente ce mois-ci.</p>
                @else
                    <ul class="divide-y divide-gray-50">
                        @foreach ($summary['top_products'] as $index => $item)
                            <li class="flex items-center gap-3 rounded-lg px-3 py-2.5">
                                <span class="flex h-6 w-6 flex-none items-center justify-center rounded-full bg-emerald-50 text-xs font-bold text-emerald-700">{{ $index + 1 }}</span>
                                <span class="flex-1 text-sm font-medium text-gray-700">{{ $item->name }}</span>
                                <div class="text-right">
                                    <div class="text-sm font-semibold text-gray-800">{{ number_format($item->total_amount, 0, ',', ' ') }} F</div>
                                    <div class="text-xs text-gray-400">{{ number_format($item->total_kg, 0, ',', ' ') }} kg</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
