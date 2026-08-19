<x-app-layout>
    <x-slot name="header">Nouvelle vente</x-slot>

    <div
        class="bg-white rounded-lg border border-gray-200 p-6"
        x-data="saleForm({{ $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'weight_per_bag' => (float) $p->weight_per_bag,
            'sells_by_bag' => $p->sellsByBag(),
            'sale_price_bag' => (float) $p->sale_price_bag,
            'sale_price_kg' => (float) $p->sale_price_kg,
            'stock_quantity_kg' => (float) $p->stock_quantity_kg,
        ])->values()->toJson() }})"
    >
        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div>
                    <x-input-label for="customer_id" value="Client (optionnel)" />
                    <select id="customer_id" name="customer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Vente comptant / client de passage</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="sale_date" value="Date" />
                    <x-text-input type="date" id="sale_date" name="sale_date" class="mt-1 block w-full" value="{{ old('sale_date', now()->toDateString()) }}" required />
                </div>
                <div>
                    <x-input-label for="discount" value="Remise (F)" />
                    <x-text-input type="number" step="0.01" id="discount" name="discount" class="mt-1 block w-full" value="0" />
                </div>
            </div>

            <table class="min-w-full text-sm border border-gray-200 rounded-md overflow-hidden">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr>
                        <th class="px-3 py-2">Produit</th>
                        <th class="px-3 py-2 w-28">Unité</th>
                        <th class="px-3 py-2 w-28">Quantité</th>
                        <th class="px-3 py-2 w-32">Prix unitaire</th>
                        <th class="px-3 py-2 w-32">Total</th>
                        <th class="px-3 py-2 w-10"></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, index) in items" :key="index">
                        <tr class="border-t border-gray-100">
                            <td class="px-3 py-2">
                                <select :name="`items[${index}][product_id]`" x-model.number="item.product_id" @change="onProductChange(item)" required class="w-full border-gray-300 rounded-md text-sm">
                                    <option value="">Sélectionner...</option>
                                    <template x-for="p in products" :key="p.id">
                                        <option :value="p.id" x-text="p.name"></option>
                                    </template>
                                </select>
                                <p class="text-xs text-gray-400 mt-1" x-show="productOf(item)" x-text="'Stock : ' + (productOf(item)?.stock_quantity_kg ?? 0) + ' kg'"></p>
                            </td>
                            <td class="px-3 py-2">
                                <select :name="`items[${index}][unit]`" x-model="item.unit" @change="onProductChange(item)" class="w-full border-gray-300 rounded-md text-sm">
                                    <option value="bag" x-show="productOf(item)?.sells_by_bag">Sac</option>
                                    <option value="kg">Kg</option>
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.01" min="0.01" :name="`items[${index}][quantity]`" x-model.number="item.quantity" class="w-full border-gray-300 rounded-md text-sm" required>
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" step="0.01" min="0" :name="`items[${index}][unit_price]`" x-model.number="item.unit_price" class="w-full border-gray-300 rounded-md text-sm" required>
                            </td>
                            <td class="px-3 py-2 text-right font-medium" x-text="formatMoney(item.quantity * item.unit_price)"></td>
                            <td class="px-3 py-2 text-right">
                                <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700">✕</button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <x-input-error :messages="$errors->get('items')" class="mt-1" />

            <button type="button" @click="addItem" class="mt-3 text-sm text-emerald-700 hover:underline">+ Ajouter une ligne</button>

            <div class="mt-6 flex justify-end">
                <div class="w-64 space-y-1 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Sous-total</span><span x-text="formatMoney(subtotal)"></span></div>
                    <div class="flex justify-between font-semibold text-base border-t pt-1"><span>Total</span><span x-text="formatMoney(total)"></span></div>
                </div>
            </div>

            <div class="mt-6 border-t pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="amount_paid" value="Montant payé maintenant (F)" />
                    <x-text-input type="number" step="0.01" id="amount_paid" name="amount_paid" class="mt-1 block w-full" x-bind:value="total" />
                    <p class="text-xs text-gray-400 mt-1">Laissez inférieur au total pour enregistrer une vente à crédit.</p>
                </div>
                <div>
                    <x-input-label for="payment_method" value="Mode de paiement" />
                    <select id="payment_method" name="payment_method" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="cash">Espèces</option>
                        <option value="orange_money">Orange Money</option>
                        <option value="moov_money">Moov Money</option>
                        <option value="wave">Wave</option>
                        <option value="transfer">Virement</option>
                        <option value="check">Chèque</option>
                        <option value="other">Autre</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <x-input-label for="notes" value="Notes" />
                <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
            </div>

            <div class="flex items-center gap-3 pt-6">
                <x-primary-button>Enregistrer la vente</x-primary-button>
                <a href="{{ route('sales.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function saleForm(products) {
            return {
                products,
                items: [{ product_id: '', unit: 'bag', quantity: 1, unit_price: 0 }],
                get subtotal() {
                    return this.items.reduce((sum, i) => sum + (i.quantity * i.unit_price || 0), 0);
                },
                get total() {
                    return this.subtotal;
                },
                productOf(item) {
                    return this.products.find(p => p.id === item.product_id);
                },
                onProductChange(item) {
                    const p = this.productOf(item);
                    if (!p) return;
                    if (!p.sells_by_bag && item.unit === 'bag') item.unit = 'kg';
                    item.unit_price = item.unit === 'bag' ? p.sale_price_bag : p.sale_price_kg;
                },
                addItem() {
                    this.items.push({ product_id: '', unit: 'bag', quantity: 1, unit_price: 0 });
                },
                removeItem(index) {
                    if (this.items.length > 1) this.items.splice(index, 1);
                },
                formatMoney(v) {
                    return new Intl.NumberFormat('fr-FR').format(Math.round(v || 0)) + ' F';
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
