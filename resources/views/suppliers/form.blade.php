<x-app-layout>
    <x-slot name="header">{{ $supplier->exists ? 'Modifier le fournisseur' : 'Nouveau fournisseur' }}</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-2xl">
        <form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}" class="space-y-4">
            @csrf
            @if ($supplier->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="name" value="Nom" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $supplier->name) }}" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="company" value="Entreprise" />
                    <x-text-input id="company" name="company" class="mt-1 block w-full" value="{{ old('company', $supplier->company) }}" />
                </div>
                <div>
                    <x-input-label for="phone" value="Téléphone" />
                    <x-text-input id="phone" name="phone" class="mt-1 block w-full" value="{{ old('phone', $supplier->phone) }}" />
                </div>
                <div>
                    <x-input-label for="contact_name" value="Contact" />
                    <x-text-input id="contact_name" name="contact_name" class="mt-1 block w-full" value="{{ old('contact_name', $supplier->contact_name) }}" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="address" value="Adresse" />
                    <x-text-input id="address" name="address" class="mt-1 block w-full" value="{{ old('address', $supplier->address) }}" />
                </div>
            </div>

            <div>
                <x-input-label for="notes" value="Observations" />
                <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes', $supplier->notes) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $supplier->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm">
                Fournisseur actif
            </label>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('suppliers.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
