<x-app-layout>
    <x-slot name="header">Mouvements de stock</x-slot>

    @php
        $typeLabels = [
            'purchase' => 'Achat', 'sale' => 'Vente', 'loss' => 'Perte', 'damage' => 'Produit endommagé',
            'internal_consumption' => 'Consommation interne', 'donation' => 'Don', 'adjustment' => 'Ajustement', 'other' => 'Autre',
        ];
    @endphp

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <select name="product_id" class="border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">Tous les produits</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>
                <select name="type" class="border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">Tous les types</option>
                    @foreach ($typeLabels as $key => $label)
                        <option value="{{ $key }}" @selected(request('type') == $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <button class="px-3 py-2 bg-gray-100 rounded-md text-sm text-gray-700 hover:bg-gray-200">Filtrer</button>
            </form>
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Produit</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Quantité</th>
                    <th class="px-4 py-3">Stock après</th>
                    <th class="px-4 py-3">Utilisateur</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($movements as $movement)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $movement->product->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $typeLabels[$movement->type] ?? $movement->type }}</td>
                        <td class="px-4 py-3 font-medium {{ $movement->quantity_kg >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $movement->quantity_kg >= 0 ? '+' : '' }}{{ number_format($movement->quantity_kg, 2, ',', ' ') }} kg
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ number_format($movement->stock_after_kg, 2, ',', ' ') }} kg</td>
                        <td class="px-4 py-3 text-gray-500">{{ $movement->user->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Aucun mouvement.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $movements->links() }}</div>
    </div>
</x-app-layout>
