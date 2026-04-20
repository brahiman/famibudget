<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $loans = Loan::with('payments')
            ->where('family_id', $family?->id)
            ->orderBy('loan_date', 'desc')
            ->paginate(10);   // ← Change get() par paginate(10)

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.create');
    }

    public function store(Request $request)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $request->validate([
            'name'          => 'required|string|max:255',
            'lender'        => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'interest_rate' => 'nullable|numeric|min:0',
            'loan_date'     => 'required|date',
            'due_date'      => 'nullable|date',
            'description'   => 'nullable|string',
        ]);

        Loan::create([
            'family_id'     => $family->id,
            'name'          => $request->name,
            'lender'        => $request->lender,
            'amount'        => $request->amount,
            'interest_rate' => $request->interest_rate,
            'loan_date'     => $request->loan_date,
            'due_date'      => $request->due_date,
            'description'   => $request->description,
            'status'        => 'active',
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Prêt enregistré avec succès !');
    }

    public function show(Loan $loan)
    {
        $this->authorizeLoan($loan);
        $loan->load('payments');
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $this->authorizeLoan($loan);
        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan)
    {
        $this->authorizeLoan($loan);

        $request->validate([
            'name'          => 'required|string|max:255',
            'lender'        => 'required|string|max:255',
            'amount'        => 'required|numeric|min:0',
            'interest_rate' => 'nullable|numeric|min:0',
            'due_date'      => 'nullable|date',
            'status'        => 'required|in:active,completed,overdue',
            'description'   => 'nullable|string',
        ]);

        // Sécurité : Si des paiements existent déjà, on ne permet pas de baisser le montant total
        if ($loan->payments->count() > 0 && $request->amount < $loan->amount) {
            return back()->withErrors(['amount' => 'Vous ne pouvez pas réduire le montant total car des paiements ont déjà été enregistrés.']);
        }

        $loan->update([
            'name'          => $request->name,
            'lender'        => $request->lender,
            'amount'        => $request->amount,
            'interest_rate' => $request->interest_rate,
            'due_date'      => $request->due_date,
            'status'        => $request->status,
            'description'   => $request->description,
        ]);

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Prêt mis à jour avec succès.');
    }

    // Suppression d'un prêt complet
    public function destroy(Loan $loan)
    {
        $this->authorizeLoan($loan);

        // Sécurité : On ne permet pas de supprimer un prêt qui a des paiements
        if ($loan->payments->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un prêt qui a déjà des paiements enregistrés.');
        }

        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Prêt supprimé avec succès.');
    }

    // Suppression d'un paiement individuel
    public function destroyPayment(Loan $loan, LoanPayment $payment)
    {
        $this->authorizeLoan($loan);

        if ($payment->loan_id !== $loan->id) {
            abort(403, 'Accès non autorisé.');
        }

        $payment->delete();

        // Mise à jour du statut du prêt
        $loan = $loan->fresh();
        if ($loan->remaining_amount <= 0) {
            $loan->update(['status' => 'completed']);
        } elseif ($loan->status === 'completed') {
            $loan->update(['status' => 'active']);
        }

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Paiement supprimé avec succès. Le restant a été recalculé.');
    }

    // Ajout d'un paiement
    public function addPayment(Request $request, Loan $loan)
    {
        $this->authorizeLoan($loan);

        $request->validate([
            'amount_paid'   => 'required|numeric|min:0|max:' . $loan->remaining_amount,
            'payment_date'  => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        LoanPayment::create([
            'loan_id'      => $loan->id,
            'amount_paid'  => $request->amount_paid,
            'payment_date' => $request->payment_date,
            'notes'        => $request->notes,
        ]);

        // Mise à jour automatique du statut
        if ($loan->fresh()->remaining_amount <= 0) {
            $loan->update(['status' => 'completed']);
        } elseif ($loan->due_date && $loan->due_date < now() && $loan->status === 'active') {
            $loan->update(['status' => 'overdue']);
        }

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Paiement enregistré avec succès !');
    }

    public function updatePayment(Request $request, Loan $loan, LoanPayment $payment)
    {
        $this->authorizeLoan($loan);

        if ($payment->loan_id !== $loan->id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'amount_paid'  => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        $payment->update([
            'amount_paid'  => $request->amount_paid,
            'payment_date' => $request->payment_date,
            'notes'        => $request->notes,
        ]);

        // Mise à jour du statut du prêt
        $loan = $loan->fresh();
        if ($loan->remaining_amount <= 0) {
            $loan->update(['status' => 'completed']);
        } elseif ($loan->status === 'completed') {
            $loan->update(['status' => 'active']);
        }

        return redirect()->route('loans.show', $loan)
            ->with('success', 'Paiement modifié avec succès.');
    }

    private function authorizeLoan(Loan $loan)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;
        if ($loan->family_id !== $familyId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
