<x-app-layout>
    <x-slot name="header">Catégories de dépenses</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Nom</th>
                        <th class="px-4 py-3">Dépenses liées</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <tr x-data="{ editing: false }">
                            <td class="px-4 py-3">
                                <span x-show="!editing">{{ $category->name }}</span>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('expense-categories.update', $category) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $category->name }}" class="border-gray-300 rounded-md text-sm">
                                    <button class="text-emerald-700 text-xs hover:underline">OK</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $category->expenses_count }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button @click="editing = !editing" class="text-emerald-700 hover:underline text-sm">Modifier</button>
                                <form action="{{ route('expense-categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline text-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-400">Aucune catégorie.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-5 h-fit">
            <h3 class="font-semibold text-gray-800 mb-3">Nouvelle catégorie</h3>
            <form method="POST" action="{{ route('expense-categories.store') }}" class="space-y-3">
                @csrf
                <x-text-input name="name" class="block w-full" placeholder="Nom de la catégorie" required />
                <x-input-error :messages="$errors->get('name')" />
                <x-primary-button>Ajouter</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>
