<x-app-layout>
    <x-slot name="header">Produits</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex flex-wrap gap-3 items-center justify-between">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Rechercher un produit..." class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <select name="category_id" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-1 text-sm text-gray-600">
                    <input type="checkbox" name="low_stock" value="1" @checked(request('low_stock')) class="rounded border-gray-300 text-emerald-600">
                    Stock faible
                </label>
                <button class="px-3 py-2 bg-gray-100 rounded-md text-sm text-gray-700 hover:bg-gray-200">Filtrer</button>
            </form>

            @can('products.manage')
            <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouveau produit</a>
            @endcan
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Produit</th>
                    <th class="px-4 py-3">Catégorie</th>
                    <th class="px-4 py-3">Stock (kg)</th>
                    <th class="px-4 py-3">Équivalent</th>
                    <th class="px-4 py-3">Prix vente</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($products as $product)
                    @php $equiv = $product->stockAsBagsAndKg(); @endphp
                    <tr class="{{ $product->isLowStock() ? 'bg-red-50/40' : '' }}">
                        <td class="px-4 py-3 text-gray-500">{{ $product->code }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $product->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 {{ $product->isLowStock() ? 'text-red-600 font-semibold' : 'text-gray-700' }}">
                            {{ number_format($product->stock_quantity_kg, 2, ',', ' ') }} kg
                        </td>
                        <td class="px-4 py-3 text-gray-500">
                            @if ($product->sellsByBag())
                                {{ $equiv['bags'] }} sacs + {{ number_format($equiv['remainder_kg'], 2, ',', ' ') }} kg
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-700">
                            @if ($product->sellsByBag())
                                {{ number_format($product->sale_price_bag, 0, ',', ' ') }} F/sac
                            @endif
                            <br class="{{ $product->sellsByBag() ? '' : 'hidden' }}">
                            <span class="text-xs text-gray-400">{{ number_format($product->sale_price_kg, 0, ',', ' ') }} F/kg</span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('products.manage')
                            <a href="{{ route('products.edit', $product) }}" class="text-emerald-700 hover:underline">Modifier</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce produit ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Aucun produit.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $products->links() }}</div>
    </div>
</x-app-layout>
