<x-app-layout>
    <x-slot name="header">Achats</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex flex-wrap gap-3 items-center justify-between">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <select name="supplier_id" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Tous les fournisseurs</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <button class="px-3 py-2 bg-gray-100 rounded-md text-sm text-gray-700 hover:bg-gray-200">Filtrer</button>
            </form>
            @can('purchases.manage')
            <a href="{{ route('purchases.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouvel achat</a>
            @endcan
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Référence</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Fournisseur</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($purchases as $purchase)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-800"><a href="{{ route('purchases.show', $purchase) }}" class="hover:text-emerald-700">{{ $purchase->reference }}</a></td>
                        <td class="px-4 py-3 text-gray-500">{{ $purchase->purchase_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $purchase->supplier->name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ number_format($purchase->total, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3">
                            <x-payment-status-badge :status="$purchase->payment_status" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Aucun achat.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $purchases->links() }}</div>
    </div>
</x-app-layout>
