@php
    $navItem = function (string $routeName, string $label, string $icon) {
        $active = request()->routeIs($routeName.'*');
        $classes = $active
            ? 'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium bg-emerald-50 text-emerald-700'
            : 'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900';

        return compact('active', 'classes');
    };
@endphp

<div class="fixed inset-0 z-30 bg-black/30 lg:hidden" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>

<aside
    class="fixed z-40 inset-y-0 left-0 w-64 bg-white border-r border-gray-200 flex flex-col transform transition-transform lg:static lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="font-bold text-emerald-700 text-lg">AgriStock</a>
        <button class="lg:hidden text-gray-400" @click="sidebarOpen = false">✕</button>
    </div>

    <nav class="flex-1 overflow-y-auto p-3 space-y-1">
        <a href="{{ route('dashboard') }}" class="{{ $navItem('dashboard', '', '')['classes'] }}">
            🏠 Tableau de bord
        </a>

        @can('products.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Produits</div>
        <a href="{{ route('products.index') }}" class="{{ $navItem('products', '', '')['classes'] }}">📦 Liste des produits</a>
        @can('categories.manage')
        <a href="{{ route('categories.index') }}" class="{{ $navItem('categories', '', '')['classes'] }}">🏷️ Catégories</a>
        @endcan
        @endcan

        @can('purchases.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Achats</div>
        <a href="{{ route('purchases.index') }}" class="{{ $navItem('purchases', '', '')['classes'] }}">📥 Achats</a>
        @endcan

        @can('sales.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Ventes</div>
        <a href="{{ route('sales.index') }}" class="{{ $navItem('sales', '', '')['classes'] }}">🛒 Ventes</a>
        @endcan

        @can('stock.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Stock</div>
        <a href="{{ route('stock-movements.index') }}" class="{{ $navItem('stock-movements', '', '')['classes'] }}">📊 Mouvements</a>
        <a href="{{ route('stock-adjustments.index') }}" class="{{ $navItem('stock-adjustments', '', '')['classes'] }}">🧮 Inventaire</a>
        @endcan

        @can('customers.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Clients</div>
        <a href="{{ route('customers.index') }}" class="{{ $navItem('customers', '', '')['classes'] }}">👥 Liste des clients</a>
        @endcan

        @can('suppliers.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Fournisseurs</div>
        <a href="{{ route('suppliers.index') }}" class="{{ $navItem('suppliers', '', '')['classes'] }}">🏢 Liste des fournisseurs</a>
        @endcan

        @can('payments.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Finances</div>
        <a href="{{ route('payments.index') }}" class="{{ $navItem('payments', '', '')['classes'] }}">💰 Paiements</a>
        @endcan
        @can('expenses.view')
        <a href="{{ route('expenses.index') }}" class="{{ $navItem('expenses', '', '')['classes'] }}">💸 Dépenses</a>
        @endcan

        @can('reports.view')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Rapports</div>
        <a href="{{ route('reports.index') }}" class="{{ $navItem('reports', '', '')['classes'] }}">📈 Rapports</a>
        @endcan

        @can('users.manage')
        <div class="pt-3 text-xs font-semibold uppercase text-gray-400 px-3">Administration</div>
        <a href="{{ route('users.index') }}" class="{{ $navItem('users', '', '')['classes'] }}">👤 Utilisateurs</a>
        <a href="{{ route('settings.edit') }}" class="{{ $navItem('settings', '', '')['classes'] }}">⚙️ Paramètres</a>
        @endcan
    </nav>
</aside>
