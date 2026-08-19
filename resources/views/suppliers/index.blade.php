<x-app-layout>
    <x-slot name="header">Fournisseurs</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex flex-wrap gap-3 items-center justify-between">
            <form method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Rechercher un fournisseur..." class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </form>
            @can('suppliers.manage')
            <a href="{{ route('suppliers.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouveau fournisseur</a>
            @endcan
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3">Dette</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-800"><a href="{{ route('suppliers.show', $supplier) }}" class="hover:text-emerald-700">{{ $supplier->name }}</a></td>
                        <td class="px-4 py-3 text-gray-500">{{ $supplier->phone ?? '—' }}</td>
                        <td class="px-4 py-3 {{ $supplier->balance > 0 ? 'text-amber-600 font-semibold' : 'text-gray-500' }}">{{ number_format($supplier->balance, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('suppliers.manage')
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="text-emerald-700 hover:underline">Modifier</a>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce fournisseur ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">Aucun fournisseur.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $suppliers->links() }}</div>
    </div>
</x-app-layout>
