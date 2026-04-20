<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$family) {
            return redirect()->route('dashboard')->with('error', 'Aucune famille trouvée.');
        }

        $budgets = Budget::with('category')
            ->where('family_id', $family->id)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get()
            ->map(function ($budget) {
                // Calcul du montant dépensé pour cette catégorie ce mois
                $spent = \App\Models\Transaction::where('family_id', $budget->family_id)
                    ->where('category_id', $budget->category_id)
                    ->whereYear('transaction_date', $budget->year)
                    ->whereMonth('transaction_date', $budget->month)
                    ->where('type', 'expense')
                    ->sum('amount');

                $percentage = $budget->amount > 0 ? round(($spent / $budget->amount) * 100) : 0;

                // On ajoute ces valeurs temporaires au modèle
                $budget->spent = $spent;
                $budget->percentage = $percentage;

                return $budget;
            });

        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $categories = Category::where('family_id', $family?->id)
            ->where('type', 'expense')
            ->get();

        return view('budgets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'year'        => 'required|integer|min:2020',
            'month'       => 'required|integer|between:1,12',
            'amount'      => 'required|numeric|min:0',
        ]);

        Budget::create([
            'family_id'   => $family->id,
            'category_id' => $request->category_id,
            'year'        => $request->year,
            'month'       => $request->month,
            'amount'      => $request->amount,
        ]);

        return redirect()->route('budgets.index')
            ->with('success', 'Budget enregistré avec succès !');
    }

    public function edit(Budget $budget)
    {
        $this->authorizeBudget($budget);
        $categories = Category::where('family_id', $budget->family_id)
            ->where('type', 'expense')
            ->get();

        return view('budgets.edit', compact('budget', 'categories'));
    }

    public function update(Request $request, Budget $budget)
    {
        $this->authorizeBudget($budget);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'year'        => 'required|integer|min:2020',
            'month'       => 'required|integer|between:1,12',
            'amount'      => 'required|numeric|min:0',
        ]);

        // Vérification d'unicité manuelle (en ignorant l'enregistrement actuel)
        $exists = Budget::where('family_id', $budget->family_id)
            ->where('category_id', $request->category_id)
            ->where('year', $request->year)
            ->where('month', $request->month)
            ->where('id', '!=', $budget->id)           // ← Important : on ignore le budget actuel
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'category_id' => 'Un budget existe déjà pour cette catégorie, ce mois et cette année.'
            ])->withInput();
        }

        $budget->update([
            'category_id' => $request->category_id,
            'year'        => $request->year,
            'month'       => $request->month,
            'amount'      => $request->amount,
        ]);

        return redirect()->route('budgets.index')
            ->with('success', 'Budget modifié avec succès !');
    }

    public function destroy(Budget $budget)
    {
        $this->authorizeBudget($budget);
        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Budget supprimé avec succès.');
    }

    private function authorizeBudget(Budget $budget)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;
        if ($budget->family_id !== $familyId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
