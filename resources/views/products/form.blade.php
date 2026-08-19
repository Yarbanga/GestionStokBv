<x-app-layout>
    <x-slot name="header">{{ $product->exists ? 'Modifier le produit' : 'Nouveau produit' }}</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-3xl">
        <form
            method="POST"
            action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}"
            class="space-y-6"
            x-data="{ weightPerBag: {{ old('weight_per_bag', $product->weight_per_bag) ?: 0 }}, openingKg: {{ old('opening_stock_kg', 0) }} }"
        >
            @csrf
            @if ($product->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="code" value="Code produit" />
                    <x-text-input id="code" name="code" class="mt-1 block w-full" value="{{ old('code', $product->code) }}" required />
                    <x-input-error :messages="$errors->get('code')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="name" value="Nom" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $product->name) }}" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="category_id" value="Catégorie" />
                    <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">—</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="supplier_id" value="Fournisseur principal" />
                    <select id="supplier_id" name="supplier_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">—</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="brand" value="Marque" />
                    <x-text-input id="brand" name="brand" class="mt-1 block w-full" value="{{ old('brand', $product->brand) }}" />
                </div>
                <div>
                    <x-input-label for="status" value="Statut" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="active" @selected(old('status', $product->status ?? 'active') == 'active')>Actif</option>
                        <option value="inactive" @selected(old('status', $product->status) == 'inactive')>Inactif</option>
                    </select>
                </div>
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-medium text-gray-700 mb-3">Conditionnement</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="weight_per_bag" value="Poids d'un sac (kg)" />
                        <x-text-input type="number" step="0.01" id="weight_per_bag" name="weight_per_bag" x-model="weightPerBag" class="mt-1 block w-full" value="{{ old('weight_per_bag', $product->weight_per_bag) }}" />
                        <p class="text-xs text-gray-400 mt-1">Laisser vide si le produit se vend uniquement au kg.</p>
                        <x-input-error :messages="$errors->get('weight_per_bag')" class="mt-1" />
                    </div>
                </div>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-medium text-gray-700 mb-3">Prix</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="purchase_price_bag" value="Prix d'achat / sac" />
                        <x-text-input type="number" step="0.01" id="purchase_price_bag" name="purchase_price_bag" class="mt-1 block w-full" value="{{ old('purchase_price_bag', $product->purchase_price_bag) }}" />
                    </div>
                    <div>
                        <x-input-label for="sale_price_bag" value="Prix de vente / sac" />
                        <x-text-input type="number" step="0.01" id="sale_price_bag" name="sale_price_bag" class="mt-1 block w-full" value="{{ old('sale_price_bag', $product->sale_price_bag) }}" />
                    </div>
                    <div>
                        <x-input-label for="purchase_price_kg" value="Prix d'achat / kg" />
                        <x-text-input type="number" step="0.01" id="purchase_price_kg" name="purchase_price_kg" class="mt-1 block w-full" value="{{ old('purchase_price_kg', $product->purchase_price_kg) }}" required />
                        <x-input-error :messages="$errors->get('purchase_price_kg')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="sale_price_kg" value="Prix de vente / kg" />
                        <x-text-input type="number" step="0.01" id="sale_price_kg" name="sale_price_kg" class="mt-1 block w-full" value="{{ old('sale_price_kg', $product->sale_price_kg) }}" required />
                        <x-input-error :messages="$errors->get('sale_price_kg')" class="mt-1" />
                    </div>
                </div>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-medium text-gray-700 mb-3">Stock</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @unless ($product->exists)
                        <div>
                            <x-input-label for="opening_stock_kg" value="Stock initial (kg)" />
                            <x-text-input type="number" step="0.01" id="opening_stock_kg" name="opening_stock_kg" x-model="openingKg" class="mt-1 block w-full" value="0" />
                            <p class="text-xs text-gray-400 mt-1" x-show="weightPerBag > 0" x-cloak>
                                ≈ <span x-text="weightPerBag > 0 ? Math.floor(openingKg / weightPerBag) : 0"></span> sacs
                                + <span x-text="weightPerBag > 0 ? (openingKg % weightPerBag).toFixed(2) : 0"></span> kg
                            </p>
                        </div>
                    @else
                        <div class="text-sm text-gray-500">
                            Stock actuel : <span class="font-medium text-gray-800">{{ number_format($product->stock_quantity_kg, 2, ',', ' ') }} kg</span>
                            <br>
                            <span class="text-xs">Utilisez les achats, ventes ou l'inventaire pour ajuster le stock.</span>
                        </div>
                    @endunless
                    <div>
                        <x-input-label for="minimum_stock_kg" value="Stock minimum (kg)" />
                        <x-text-input type="number" step="0.01" id="minimum_stock_kg" name="minimum_stock_kg" class="mt-1 block w-full" value="{{ old('minimum_stock_kg', $product->minimum_stock_kg ?? 0) }}" />
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
