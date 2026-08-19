<x-app-layout>
    <x-slot name="header">Paramètres</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <x-input-label for="company_name" value="Nom du commerce" />
                <x-text-input id="company_name" name="company_name" class="mt-1 block w-full" value="{{ old('company_name', $settings['company_name']) }}" />
            </div>
            <div>
                <x-input-label for="company_address" value="Adresse" />
                <x-text-input id="company_address" name="company_address" class="mt-1 block w-full" value="{{ old('company_address', $settings['company_address']) }}" />
            </div>
            <div>
                <x-input-label for="company_phone" value="Téléphone" />
                <x-text-input id="company_phone" name="company_phone" class="mt-1 block w-full" value="{{ old('company_phone', $settings['company_phone']) }}" />
            </div>

            <p class="text-xs text-gray-400">Ces informations apparaissent sur les factures générées.</p>

            <x-primary-button>Enregistrer</x-primary-button>
        </form>
    </div>
</x-app-layout>
