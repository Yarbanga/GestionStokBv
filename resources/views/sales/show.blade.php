<x-app-layout>
    <x-slot name="header">Vente {{ $sale->invoice_number }}</x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="Total" :value="number_format($sale->total, 0, ',', ' ').' F'" />
        <x-stat-card label="Payé" :value="number_format($sale->amount_paid, 0, ',', ' ').' F'" />
        <x-stat-card label="Reste à payer" :value="number_format($sale->amount_due, 0, ',', ' ').' F'" tone="amber" />
        <div class="bg-white rounded-lg border border-gray-200 p-5 flex flex-col justify-center">
            <div class="text-sm text-gray-500 mb-1">Statut</div>
            <x-payment-status-badge :status="$sale->payment_status" />
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 mb-6">
        <div class="p-4 border-b flex justify-between items-center">
            <div>
                <div class="text-sm text-gray-500">Client</div>
                <div class="font-medium text-gray-800">{{ $sale->customer->name ?? 'Client de passage' }}</div>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-sm text-gray-500">{{ $sale->sale_date->format('d/m/Y') }}</div>
                <a href="{{ route('sales.invoice', $sale) }}" target="_blank" class="text-sm text-emerald-700 hover:underline">🧾 Voir la facture</a>
            </div>
        </div>
        <table class="min-w-full text-sm divide-y divide-gray-100">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-2">Produit</th>
                    <th class="px-4 py-2">Quantité</th>
                    <th class="px-4 py-2">Prix unitaire</th>
                    <th class="px-4 py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($sale->items as $item)
                    <tr>
                        <td class="px-4 py-2 text-gray-800">{{ $item->product->name }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ rtrim(rtrim(number_format($item->quantity, 2, ',', ' '), '0'), ',') }} {{ $item->unit === 'bag' ? 'sac(s)' : 'kg' }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ number_format($item->unit_price, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-2 text-right font-medium">{{ number_format($item->total, 0, ',', ' ') }} F</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @can('payments.manage')
        @if ($sale->amount_due > 0)
        <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Enregistrer un paiement</h3>
            <form method="POST" action="{{ route('payments.store') }}" class="flex flex-wrap gap-3 items-end">
                @csrf
                <input type="hidden" name="payable_type" value="sale">
                <input type="hidden" name="payable_id" value="{{ $sale->id }}">
                <div>
                    <x-input-label for="amount" value="Montant" />
                    <x-text-input type="number" step="0.01" name="amount" id="amount" max="{{ $sale->amount_due }}" value="{{ $sale->amount_due }}" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="method" value="Mode" />
                    <select name="method" id="method" class="mt-1 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="cash">Espèces</option>
                        <option value="orange_money">Orange Money</option>
                        <option value="moov_money">Moov Money</option>
                        <option value="wave">Wave</option>
                        <option value="transfer">Virement</option>
                        <option value="check">Chèque</option>
                        <option value="other">Autre</option>
                    </select>
                </div>
                <x-primary-button>Encaisser</x-primary-button>
            </form>
        </div>
        @endif
    @endcan

    <div class="bg-white rounded-lg border border-gray-200">
        <h3 class="font-semibold text-gray-800 p-4 border-b">Paiements</h3>
        <table class="min-w-full text-sm divide-y divide-gray-100">
            @forelse ($sale->payments as $payment)
                <tr>
                    <td class="px-4 py-2 text-gray-500">{{ $payment->payment_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $payment->method }}</td>
                    <td class="px-4 py-2 text-right font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} F</td>
                </tr>
            @empty
                <tr><td class="px-4 py-4 text-center text-gray-400">Aucun paiement.</td></tr>
            @endforelse
        </table>
    </div>
</x-app-layout>
