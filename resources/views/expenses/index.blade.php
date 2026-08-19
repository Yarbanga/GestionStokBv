<x-app-layout>
    <x-slot name="header">Dépenses</x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card label="Total (période filtrée)" :value="number_format($total, 0, ',', ' ').' F'" />
        <div class="sm:col-span-2 flex items-center justify-end">
            @can('expenses.manage')
            <a href="{{ route('expenses.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-md hover:bg-emerald-700">+ Nouvelle dépense</a>
            <a href="{{ route('expense-categories.index') }}" class="ml-3 text-sm text-gray-500 hover:underline">Gérer les catégories</a>
            @endcan
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200">
        <div class="p-4 border-b border-gray-200">
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <select name="expense_category_id" class="border-gray-300 rounded-md shadow-sm text-sm">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('expense_category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded-md shadow-sm text-sm">
                <button class="px-3 py-2 bg-gray-100 rounded-md text-sm text-gray-700 hover:bg-gray-200">Filtrer</button>
            </form>
        </div>

        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Catégorie</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">Montant</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($expenses as $expense)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $expense->expense_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $expense->category->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $expense->description ?? '—' }}</td>
                        <td class="px-4 py-3 font-medium">{{ number_format($expense->amount, 0, ',', ' ') }} F</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            @can('expenses.manage')
                            <a href="{{ route('expenses.edit', $expense) }}" class="text-emerald-700 hover:underline">Modifier</a>
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette dépense ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">Aucune dépense.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">{{ $expenses->links() }}</div>
    </div>
</x-app-layout>
