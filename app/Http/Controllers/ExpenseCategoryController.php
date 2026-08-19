<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ExpenseCategory::withCount('expenses')->orderBy('name')->get();

        return view('expense-categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('expense_categories', 'name')],
        ]);

        ExpenseCategory::create($request->only('name'));

        return redirect()->route('expense-categories.index')->with('success', 'Catégorie de dépense créée.');
    }

    public function update(Request $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('expense_categories', 'name')->ignore($expenseCategory->id)],
        ]);

        $expenseCategory->update($request->only('name'));

        return redirect()->route('expense-categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        if ($expenseCategory->expenses()->exists()) {
            return back()->with('error', 'Impossible de supprimer : des dépenses utilisent cette catégorie.');
        }

        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')->with('success', 'Catégorie supprimée.');
    }
}
