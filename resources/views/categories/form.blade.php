<x-app-layout>
    <x-slot name="header">{{ $category->exists ? 'Modifier la catégorie' : 'Nouvelle catégorie' }}</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl">
        <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="space-y-4">
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <div>
                <x-input-label for="name" value="Nom" />
                <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $category->name) }}" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('description', $category->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm">
                Catégorie active
            </label>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('categories.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
