<x-app-layout>
    <x-slot name="header">{{ $customer->exists ? 'Modifier le client' : 'Nouveau client' }}</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-2xl">
        <form method="POST" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" class="space-y-4">
            @csrf
            @if ($customer->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="name" value="Nom" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $customer->name) }}" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="type" value="Type de client" />
                    <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (['particulier','eleveur','ferme','revendeur','grossiste'] as $type)
                            <option value="{{ $type }}" @selected(old('type', $customer->type ?? 'particulier') == $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="phone" value="Téléphone" />
                    <x-text-input id="phone" name="phone" class="mt-1 block w-full" value="{{ old('phone', $customer->phone) }}" />
                </div>
                <div>
                    <x-input-label for="address" value="Adresse" />
                    <x-text-input id="address" name="address" class="mt-1 block w-full" value="{{ old('address', $customer->address) }}" />
                </div>
            </div>

            <div>
                <x-input-label for="notes" value="Observations" />
                <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes', $customer->notes) }}</textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $customer->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm">
                Client actif
            </label>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
