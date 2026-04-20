<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $family = $user->ownedFamily ?? $user->member?->family;

        if (!$family) {
            // Si l'utilisateur n'a pas encore de famille, on peut rediriger ou créer une par défaut
            return redirect()->route('dashboard')->with('error', 'Veuillez créer une famille d\'abord.');
        }

        $currentMonth = now()->month;
        $currentYear  = now()->year;

        // Données pour le dashboard
        $totalExpenses = \App\Models\Transaction::where('family_id', $family->id)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $currentYear)
            ->whereMonth('transaction_date', $currentMonth)
            ->sum('amount');

        $totalBudget = \App\Models\Budget::where('family_id', $family->id)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->sum('amount');

        $budgetRemaining = $totalBudget - $totalExpenses;

        $activeMembersCount = \App\Models\Member::where('family_id', $family->id)
            ->where('is_active', true)
            ->count();

        $recentTransactions = \App\Models\Transaction::with(['category', 'member'])
            ->where('family_id', $family->id)
            ->orderBy('transaction_date', 'desc')
            ->take(8)
            ->get();

        $categoryProgress = \App\Models\Budget::with('category')
            ->where('family_id', $family->id)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->get()
            ->map(function ($budget) use ($currentYear, $currentMonth) {
                $spent = \App\Models\Transaction::where('family_id', $budget->family_id)
                    ->where('category_id', $budget->category_id)
                    ->whereYear('transaction_date', $currentYear)
                    ->whereMonth('transaction_date', $currentMonth)
                    ->where('type', 'expense')
                    ->sum('amount');

                $percentage = $budget->amount > 0 ? round(($spent / $budget->amount) * 100) : 0;

                return [
                    'name'       => $budget->category->name ?? 'Inconnu',
                    'budget'     => $budget->amount,
                    'spent'      => $spent,
                    'percentage' => $percentage,
                    'color'      => $budget->category->color ?? '#6b7280'
                ];
            });

        $members = $family->members;

        return view('dashboard', compact(
            'family',
            'totalExpenses',
            'totalBudget',
            'budgetRemaining',
            'activeMembersCount',
            'recentTransactions',
            'categoryProgress',
            'members'
        ));
    }
}
