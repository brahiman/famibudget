<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Category;
use App\Models\Account;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class IncomeController extends Controller
{
    /**
     * Liste des revenus
     */
    public function index()
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;

        $incomes = Transaction::with(['category', 'member', 'account'])
            ->where('family_id', $familyId)
            ->where('type', 'income')
            ->orderBy('transaction_date', 'desc')
            ->paginate(15);

        return view('incomes.index', compact('incomes'));
    }

    /**
     * Formulaire de création d'un revenu
     */
    public function create()
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;

        $categories = Category::where('family_id', $familyId)
            ->where('type', 'income')
            ->get();

        $accounts = Account::where('family_id', $familyId)->get();
        $members = Member::where('family_id', $familyId)->get();

        return view('incomes.create', compact('categories', 'accounts', 'members'));
    }

    /**
     * Enregistrer un revenu
     */
    public function store(Request $request)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;

        $request->validate([
            'transaction_date' => 'required|date',
            'category_id'      => 'required|exists:categories,id',
            'account_id'       => 'required|exists:accounts,id',
            'member_id'        => 'nullable|exists:members,id',
            'amount'           => 'required|numeric|min:0.01',
            'description'      => 'required|string|max:255',
            'notes'            => 'nullable|string',
        ]);

        Transaction::create([
            'family_id'        => $familyId,
            'member_id'        => $request->member_id,
            'account_id'       => $request->account_id,
            'category_id'      => $request->category_id,
            'type'             => 'income',
            'amount'           => $request->amount,
            'transaction_date' => $request->transaction_date,
            'description'      => $request->description,
            'notes'            => $request->notes,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Revenu enregistré avec succès !');
    }

    // ====================== EXPORTS ======================

    public function exportIncomesExcel()
    {
        return Excel::download(new \App\Exports\IncomesExport, 'revenus_famibudget_' . now()->format('Y-m-d_His') . '.xlsx');
    }

    public function exportIncomesPdf()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $incomes = Transaction::with(['category', 'member', 'account'])
            ->where('family_id', $family?->id)
            ->where('type', 'income')
            ->orderBy('transaction_date', 'desc')
            ->get();

        $pdf = Pdf::loadView('exports.incomes', compact('incomes'))
            ->setPaper('a4', 'landscape')
            ->setOptions(['defaultFont' => 'DejaVu Sans']);

        return $pdf->download('revenus_famibudget_' . now()->format('Y-m-d_His') . '.pdf');
    }
}
