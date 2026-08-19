<x-app-layout>
    <x-slot name="header">Rapports</x-slot>

    <form method="GET" class="flex flex-wrap gap-2 items-center mb-6">
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="border-gray-300 rounded-md shadow-sm text-sm">
        <span class="text-gray-400">→</span>
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="border-gray-300 rounded-md shadow-sm text-sm">
        <button class="px-3 py-2 bg-emerald-600 text-white rounded-md text-sm hover:bg-emerald-700">Actualiser</button>
    </form>

    <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
        <h3 class="font-semibold text-gray-800 mb-4">Rapport financier</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-sm">
            <div><div class="text-gray-500">Chiffre d'affaires</div><div class="text-lg font-semibold">{{ number_format($financial['revenue'], 0, ',', ' ') }} F</div></div>
            <div><div class="text-gray-500">Coût des marchandises vendues</div><div class="text-lg font-semibold">{{ number_format($financial['cogs'], 0, ',', ' ') }} F</div></div>
            <div><div class="text-gray-500">Marge brute</div><div class="text-lg font-semibold text-emerald-700">{{ number_format($financial['gross_margin'], 0, ',', ' ') }} F</div></div>
            <div><div class="text-gray-500">Achats</div><div class="text-lg font-semibold">{{ number_format($financial['purchases'], 0, ',', ' ') }} F</div></div>
            <div><div class="text-gray-500">Dépenses</div><div class="text-lg font-semibold">{{ number_format($financial['expenses'], 0, ',', ' ') }} F</div></div>
            <div><div class="text-gray-500">Bénéfice net</div><div class="text-lg font-semibold {{ $financial['net_profit'] >= 0 ? 'text-emerald-700' : 'text-red-600' }}">{{ number_format($financial['net_profit'], 0, ',', ' ') }} F</div></div>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Produits les plus vendus</h3>
        <table class="min-w-full text-sm divide-y divide-gray-100">
            <thead class="text-left text-gray-500">
                <tr><th class="py-2">Produit</th><th class="py-2">Quantité vendue</th><th class="py-2 text-right">Montant</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($topProducts as $item)
                    <tr>
                        <td class="py-2 text-gray-800">{{ $item->name }}</td>
                        <td class="py-2 text-gray-500">{{ number_format($item->total_kg, 0, ',', ' ') }} kg</td>
                        <td class="py-2 text-right font-medium">{{ number_format($item->total_amount, 0, ',', ' ') }} F</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="py-6 text-center text-gray-400">Aucune vente sur la période.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
