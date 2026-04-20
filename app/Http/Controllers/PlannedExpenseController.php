<?php

namespace App\Http\Controllers;

use App\Models\PlannedExpense;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlannedExpenseController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $plannedExpenses = PlannedExpense::with(['category'])
            ->where('family_id', $family?->id)
            ->orderBy('planned_date', 'asc')
            ->get();

        return view('planned-expenses.index', compact('plannedExpenses'));
    }

    public function create()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $categories = Category::where('family_id', $family?->id)
            ->where('type', 'expense')
            ->get();

        return view('planned-expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'amount'        => 'required|numeric|min:0',
            'planned_date'  => 'required|date',
            'description'   => 'nullable|string',
            'is_recurring'  => 'boolean',
        ]);

        PlannedExpense::create([
            'family_id'     => $family->id,
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'amount'        => $request->amount,
            'planned_date'  => $request->planned_date,
            'description'   => $request->description,
            'is_recurring'  => $request->boolean('is_recurring'),
            'status'        => 'pending',
        ]);

        return redirect()->route('planned-expenses.index')
            ->with('success', 'Dépense prévue ajoutée avec succès !');
    }

    public function edit(PlannedExpense $plannedExpense)
    {
        $this->authorizePlannedExpense($plannedExpense);

        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;
        $categories = Category::where('family_id', $family?->id)
            ->where('type', 'expense')
            ->get();

        return view('planned-expenses.edit', compact('plannedExpense', 'categories'));
    }

    public function update(Request $request, PlannedExpense $plannedExpense)
    {
        $this->authorizePlannedExpense($plannedExpense);

        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'amount'        => 'required|numeric|min:0',
            'planned_date'  => 'required|date',
            'description'   => 'nullable|string',
            'is_recurring'  => 'boolean',
            'status'        => 'required|in:pending,completed,cancelled',
        ]);

        $plannedExpense->update($request->only([
            'name', 'category_id', 'amount', 'planned_date',
            'description', 'is_recurring', 'status'
        ]));

        return redirect()->route('planned-expenses.index')
            ->with('success', 'Dépense prévue mise à jour avec succès !');
    }

    public function destroy(PlannedExpense $plannedExpense)
    {
        $this->authorizePlannedExpense($plannedExpense);
        $plannedExpense->delete();

        return redirect()->route('planned-expenses.index')
            ->with('success', 'Dépense prévue supprimée.');
    }

    private function authorizePlannedExpense(PlannedExpense $plannedExpense)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;
        if ($plannedExpense->family_id !== $familyId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
