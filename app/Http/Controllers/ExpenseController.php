<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = function ($query) use ($request) {
            $query
                ->when($request->filled('expense_category_id'), fn ($q) => $q->where('expense_category_id', $request->expense_category_id))
                ->when($request->filled('from'), fn ($q) => $q->whereDate('expense_date', '>=', $request->from))
                ->when($request->filled('to'), fn ($q) => $q->whereDate('expense_date', '<=', $request->to));
        };

        $expenses = Expense::query()
            ->with('category', 'user')
            ->tap($filters)
            ->latest('expense_date')
            ->paginate(30)
            ->withQueryString();

        $total = Expense::query()->tap($filters)->sum('amount');
        $categories = ExpenseCategory::orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'categories', 'total'));
    }

    public function create(): View
    {
        return view('expenses.form', [
            'expense' => new Expense(),
            'categories' => ExpenseCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;

        Expense::create($data);

        return redirect()->route('expenses.index')->with('success', 'Dépense enregistrée.');
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.form', [
            'expense' => $expense,
            'categories' => ExpenseCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validated($request));

        return redirect()->route('expenses.index')->with('success', 'Dépense mise à jour.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Dépense supprimée.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'expense_date' => 'required|date',
            'payment_method' => 'required|in:cash,orange_money,moov_money,wave,transfer,check,other',
        ]);
    }
}
