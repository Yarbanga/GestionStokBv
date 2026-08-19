<x-app-layout>
    <x-slot name="header">Inventaire</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="font-semibold text-gray-800">Historique des ajustements</h2>
            @can('stock.manage')
            <a href="{{ route('stock-adjustments.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouvel inventaire</a>
            @endcan
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Produit</th>
                    <th class="px-4 py-3">Stock théorique</th>
                    <th class="px-4 py-3">Stock physique</th>
                    <th class="px-4 py-3">Écart</th>
                    <th class="px-4 py-3">Motif</th>
                    <th class="px-4 py-3">Par</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($adjustments as $adjustment)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $adjustment->adjustment_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $adjustment->product->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ number_format($adjustment->theoretical_stock_kg, 2, ',', ' ') }} kg</td>
                        <td class="px-4 py-3 text-gray-500">{{ number_format($adjustment->physical_stock_kg, 2, ',', ' ') }} kg</td>
                        <td class="px-4 py-3 font-medium {{ $adjustment->difference_kg >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $adjustment->difference_kg >= 0 ? '+' : '' }}{{ number_format($adjustment->difference_kg, 2, ',', ' ') }} kg
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $adjustment->reason ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $adjustment->user->name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Aucun inventaire réalisé.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $adjustments->links() }}</div>
    </div>
</x-app-layout>
