<x-app-layout>
    <x-slot name="header">Clients</x-slot>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex flex-wrap gap-3 items-center justify-between">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Rechercher un client..." class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <select name="type" class="border-gray-300 rounded-md shadow-sm text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Tous les types</option>
                    @foreach (['particulier','eleveur','ferme','revendeur','grossiste'] as $type)
                        <option value="{{ $type }}" @selected(request('type') == $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
                <label class="flex items-center gap-1 text-sm text-gray-600">
                    <input type="checkbox" name="with_credit" value="1" @checked(request('with_credit')) class="rounded border-gray-300 text-emerald-600">
                    Avec crédit
                </label>
                <button class="px-3 py-2 bg-gray-100 rounded-md text-sm text-gray-700 hover:bg-gray-200">Filtrer</button>
            </form>
            @can('customers.manage')
            <a href="{{ route('customers.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouveau client</a>
            @endcan
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Téléphone</th>
                    <th class="px-4 py-3">Crédit</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($customers as $customer)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-800"><a href="{{ route('customers.show', $customer) }}" class="hover:text-emerald-700">{{ $customer->name }}</a></td>
                        <td class="px-4 py-3 text-gray-500">{{ ucfirst($customer->type) }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $customer->phone ?? '—' }}</td>
                        <td class="px-4 py-3 {{ $customer->balance > 0 ? 'text-amber-600 font-semibold' : 'text-gray-500' }}">{{ number_format($customer->balance, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('customers.manage')
                            <a href="{{ route('customers.edit', $customer) }}" class="text-emerald-700 hover:underline">Modifier</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce client ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Aucun client.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $customers->links() }}</div>
    </div>
</x-app-layout>
