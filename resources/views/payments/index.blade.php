<x-app-layout>
    <x-slot name="header">Paiements</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <select name="method" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Tous les modes</option>
                    @foreach (['cash'=>'Espèces','orange_money'=>'Orange Money','moov_money'=>'Moov Money','wave'=>'Wave','transfer'=>'Virement','check'=>'Chèque','other'=>'Autre'] as $key => $label)
                        <option value="{{ $key }}" @selected(request('method') == $key)>{{ $label }}</option>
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
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Client / Fournisseur</th>
                    <th class="px-4 py-3">Mode</th>
                    <th class="px-4 py-3">Enregistré par</th>
                    <th class="px-4 py-3 text-right">Montant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($payments as $payment)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $payment->payment_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $payment->payable instanceof \App\Models\Sale ? 'Vente' : 'Achat' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $payment->customer->name ?? $payment->supplier->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $payment->method }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $payment->user->name }}</td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format($payment->amount, 0, ',', ' ') }} F</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">Aucun paiement.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $payments->links() }}</div>
    </div>
</x-app-layout>
