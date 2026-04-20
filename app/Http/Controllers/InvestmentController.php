<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvestmentController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $investments = Investment::with(['account'])
            ->where('family_id', $family?->id)
            ->orderBy('investment_date', 'desc')
            ->get();

        return view('investments.index', compact('investments'));
    }

    public function create()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;
        $accounts = Account::where('family_id', $family?->id)->get();

        return view('investments.create', compact('accounts'));
    }
    public function show(Investment $investment)
    {
        $this->authorizeInvestment($investment);

        return view('investments.show', compact('investment'));
    }

    public function store(Request $request)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $request->validate([
            'name'                 => 'required|string|max:255',
            'type'                 => 'required|in:savings,asset,business,loan,bank',
            'account_id'           => 'required|exists:accounts,id',
            'amount'               => 'required|numeric|min:0',
            'investment_date'      => 'required|date',
            'expected_return_date' => 'nullable|date',
            'description'          => 'nullable|string',
            'notes'                => 'nullable|string',
        ]);

        Investment::create([
            'family_id'            => $family->id,
            'account_id'           => $request->account_id,
            'name'                 => $request->name,
            'type'                 => $request->type,
            'amount'               => $request->amount,
            'investment_date'      => $request->investment_date,
            'expected_return_date' => $request->expected_return_date,
            'description'          => $request->description,
            'notes'                => $request->notes,
            'status'               => 'active',
        ]);

        return redirect()->route('investments.index')
            ->with('success', 'Investissement / Épargne enregistré avec succès !');
    }

    public function edit(Investment $investment)
    {
        $this->authorizeInvestment($investment);
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;
        $accounts = Account::where('family_id', $family?->id)->get();

        return view('investments.edit', compact('investment', 'accounts'));
    }

    public function update(Request $request, Investment $investment)
    {
        $this->authorizeInvestment($investment);

        $request->validate([
            'name'                 => 'required|string|max:255',
            'type'                 => 'required|in:savings,asset,business,loan,bank',
            'account_id'           => 'required|exists:accounts,id',
            'amount'               => 'required|numeric|min:0',
            'current_value'        => 'nullable|numeric|min:0',
            'expected_return_date' => 'nullable|date',
            'status'               => 'required|in:active,completed,sold,cancelled',
        ]);

        $investment->update($request->only([
            'name', 'type', 'account_id', 'amount', 'current_value',
            'expected_return_date', 'status', 'description', 'notes'
        ]));

        return redirect()->route('investments.index')
            ->with('success', 'Investissement mis à jour avec succès.');
    }

    public function destroy(Investment $investment)
    {
        $this->authorizeInvestment($investment);
        $investment->delete();

        return redirect()->route('investments.index')
            ->with('success', 'Investissement supprimé.');
    }

    private function authorizeInvestment(Investment $investment)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;
        if ($investment->family_id !== $familyId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
