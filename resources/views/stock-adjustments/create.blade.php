<x-app-layout>
    <x-slot name="header">Nouvel inventaire</x-slot>

    <div
        class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl"
        x-data="{
            products: {{ $products->map(fn ($p) => ['id' => $p->id, 'stock' => (float) $p->stock_quantity_kg])->values()->toJson() }},
            productId: '',
            physical: 0,
            get theoretical() { return this.products.find(p => p.id === this.productId)?.stock ?? 0 },
            get difference() { return (this.physical - this.theoretical).toFixed(2) },
        }"
    >
        <form method="POST" action="{{ route('stock-adjustments.store') }}" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="product_id" value="Produit" />
                <select id="product_id" name="product_id" x-model.number="productId" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Sélectionner...</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('product_id')" class="mt-1" />
            </div>

            <p class="text-sm text-gray-500">Stock théorique (système) : <span class="font-medium text-gray-800" x-text="theoretical.toFixed(2) + ' kg'"></span></p>

            <div>
                <x-input-label for="physical_stock_kg" value="Stock physique compté (kg)" />
                <x-text-input type="number" step="0.01" min="0" id="physical_stock_kg" name="physical_stock_kg" x-model.number="physical" class="mt-1 block w-full" required />
                <x-input-error :messages="$errors->get('physical_stock_kg')" class="mt-1" />
            </div>

            <p class="text-sm">Écart : <span class="font-semibold" :class="difference >= 0 ? 'text-green-600' : 'text-red-600'" x-text="(difference >= 0 ? '+' : '') + difference + ' kg'"></span></p>

            <div>
                <x-input-label for="reason" value="Motif de l'écart (optionnel)" />
                <x-text-input id="reason" name="reason" class="mt-1 block w-full" placeholder="Perte, casse, erreur de comptage..." />
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Valider l'inventaire</x-primary-button>
                <a href="{{ route('stock-adjustments.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
