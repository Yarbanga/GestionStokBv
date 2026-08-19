<x-app-layout>
    <x-slot name="header">{{ $customer->name }}</x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Crédit (dette client)" :value="number_format($customer->balance, 0, ',', ' ').' F'" tone="amber" />
        <x-stat-card label="Type" :value="ucfirst($customer->type)" />
        <x-stat-card label="Téléphone" :value="$customer->phone ?? '—'" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-lg border border-gray-200">
            <h3 class="font-semibold text-gray-800 p-4 border-b">Ventes récentes</h3>
            <table class="min-w-full text-sm divide-y divide-gray-100">
                @forelse ($sales as $sale)
                    <tr>
                        <td class="px-4 py-2 text-gray-500">{{ $sale->sale_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-gray-700"><a href="{{ route('sales.show', $sale) }}" class="hover:text-emerald-700">{{ $sale->invoice_number }}</a></td>
                        <td class="px-4 py-2 text-right font-medium">{{ number_format($sale->total, 0, ',', ' ') }} F</td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-4 text-center text-gray-400">Aucune vente.</td></tr>
                @endforelse
            </table>
        </div>

        <div class="bg-white rounded-lg border border-gray-200">
            <h3 class="font-semibold text-gray-800 p-4 border-b">Historique du compte</h3>
            <table class="min-w-full text-sm divide-y divide-gray-100">
                @forelse ($accounts as $account)
                    <tr>
                        <td class="px-4 py-2 text-gray-500">{{ $account->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $account->description }}</td>
                        <td class="px-4 py-2 text-right font-medium {{ $account->type === 'debit' ? 'text-amber-600' : 'text-green-600' }}">
                            {{ $account->type === 'debit' ? '+' : '-' }}{{ number_format($account->amount, 0, ',', ' ') }} F
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-4 py-4 text-center text-gray-400">Aucun mouvement.</td></tr>
                @endforelse
            </table>
        </div>
    </div>
</x-app-layout>
