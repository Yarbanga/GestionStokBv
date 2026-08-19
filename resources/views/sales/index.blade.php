<x-app-layout>
    <x-slot name="header">Ventes</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex flex-wrap gap-3 items-center justify-between">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <select name="customer_id" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Tous les clients</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" @selected(request('customer_id') == $customer->id)>{{ $customer->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <button class="px-3 py-2 bg-gray-100 rounded-md text-sm text-gray-700 hover:bg-gray-200">Filtrer</button>
            </form>
            @can('sales.manage')
            <a href="{{ route('sales.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouvelle vente</a>
            @endcan
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Facture</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Client</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($sales as $sale)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-800"><a href="{{ route('sales.show', $sale) }}" class="hover:text-emerald-700">{{ $sale->invoice_number }}</a></td>
                        <td class="px-4 py-3 text-gray-500">{{ $sale->sale_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $sale->customer->name ?? 'Client de passage' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ number_format($sale->total, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3">
                            <x-payment-status-badge :status="$sale->payment_status" />
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Aucune vente.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $sales->links() }}</div>
    </div>
</x-app-layout>
