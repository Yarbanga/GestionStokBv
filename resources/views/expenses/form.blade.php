<x-app-layout>
    <x-slot name="header">{{ $expense->exists ? 'Modifier la dépense' : 'Nouvelle dépense' }}</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl">
        <form method="POST" action="{{ $expense->exists ? route('expenses.update', $expense) : route('expenses.store') }}" class="space-y-4">
            @csrf
            @if ($expense->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="expense_category_id" value="Catégorie" />
                    <select id="expense_category_id" name="expense_category_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">Sélectionner...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('expense_category_id', $expense->expense_category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('expense_category_id')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="amount" value="Montant (F)" />
                    <x-text-input type="number" step="0.01" id="amount" name="amount" class="mt-1 block w-full" value="{{ old('amount', $expense->amount) }}" required />
                    <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="expense_date" value="Date" />
                    <x-text-input type="date" id="expense_date" name="expense_date" class="mt-1 block w-full" value="{{ old('expense_date', optional($expense->expense_date)->toDateString() ?? now()->toDateString()) }}" required />
                </div>
                <div>
                    <x-input-label for="payment_method" value="Mode de paiement" />
                    <select id="payment_method" name="payment_method" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach (['cash'=>'Espèces','orange_money'=>'Orange Money','moov_money'=>'Moov Money','wave'=>'Wave','transfer'=>'Virement','check'=>'Chèque','other'=>'Autre'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('payment_method', $expense->payment_method ?? 'cash') == $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <x-input-label for="description" value="Description" />
                <x-text-input id="description" name="description" class="mt-1 block w-full" value="{{ old('description', $expense->description) }}" />
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('expenses.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
