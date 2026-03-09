<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $expenses = Expense::when($request->date, fn($q) => $q->whereDate('created_at', $request->date))
            ->latest()
            ->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Expense::create($request->only('name', 'amount', 'price'));

        return redirect()->route('expenses.index')->with('success', 'Xarajat muvaffaqiyatli qo\'shildi');
    }

    public function show(Expense $expense)
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $expense->update($request->only('name', 'amount', 'price'));

        return redirect()->route('expenses.index')->with('success', 'Xarajat muvaffaqiyatli yangilandi');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Xarajat o\'chirildi');
    }
}