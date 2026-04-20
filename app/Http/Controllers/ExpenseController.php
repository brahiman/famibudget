<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExpenseController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$family) {
            return redirect()->route('dashboard')->with('error', 'Aucune famille trouvée.');
        }

        $expenses = Transaction::with(['category', 'member', 'beneficiary', 'account'])
            ->where('family_id', $family->id)
            ->where('type', 'expense')
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $accounts = Account::where('family_id', $family?->id)->get();
        $categories = Category::where('family_id', $family?->id)
            ->where('type', 'expense')
            ->get();
        $members = Member::where('family_id', $family?->id)
            ->where('is_active', true)
            ->get();

        return view('expenses.create', compact('accounts', 'categories', 'members'));
    }

    public function store(Request $request)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $request->validate([
            'transaction_date' => 'required|date',
            'amount'           => 'required|numeric|min:0',
            'category_id'      => 'required|exists:categories,id',
            'account_id'       => 'required|exists:accounts,id',
            'member_id'        => 'required|exists:members,id',           // Payeur obligatoire
            'beneficiary_id'   => 'nullable|exists:members,id',
            'external_beneficiary' => 'nullable|string|max:255',
            'description'      => 'required|string|max:255',
            'notes'            => 'nullable|string',
        ]);

        // Logique de bénéficiaire
        $beneficiaryId = null;
        $externalBeneficiary = null;

        if ($request->beneficiary_type === 'external') {
            $externalBeneficiary = $request->external_beneficiary;
        } elseif ($request->beneficiary_id) {
            $beneficiaryId = $request->beneficiary_id;
        } else {
            // Par défaut : Famille entière (beneficiary_id reste null)
        }

        Transaction::create([
            'family_id'          => $family->id,
            'account_id'         => $request->account_id,
            'category_id'        => $request->category_id,
            'member_id'          => $request->member_id,           // Payeur
            'beneficiary_id'     => $beneficiaryId,                // Bénéficiaire interne
            'external_beneficiary' => $externalBeneficiary,        // Bénéficiaire externe
            'type'               => 'expense',
            'amount'             => $request->amount,
            'transaction_date'   => $request->transaction_date,
            'description'        => $request->description,
            'notes'              => $request->notes,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Dépense enregistrée avec succès !');
    }

    // ====================== EXPORTS ======================

    public function exportExpensesExcel()
    {
        return Excel::download(new \App\Exports\ExpensesExport, 'depenses_famibudget_' . now()->format('Y-m-d_His') . '.xlsx');
    }

    public function exportExpensesPdf()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $expenses = Transaction::with(['category', 'member', 'beneficiary', 'account'])
            ->where('family_id', $family?->id)
            ->where('type', 'expense')
            ->orderBy('transaction_date', 'desc')
            ->get();

        $pdf = Pdf::loadView('exports.expenses', compact('expenses'))
            ->setPaper('a4', 'landscape')
            ->setOptions(['defaultFont' => 'DejaVu Sans']);

        return $pdf->download('depenses_famibudget_' . now()->format('Y-m-d_His') . '.pdf');
    }
}
