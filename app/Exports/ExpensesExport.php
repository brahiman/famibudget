<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExpensesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        return Transaction::with(['category', 'member', 'beneficiary', 'account'])
            ->where('family_id', $family?->id)
            ->where('type', 'expense')
            ->orderBy('transaction_date', 'desc')
            ->get();
    }

    public function map($expense): array
    {
        return [
            $expense->transaction_date->format('d/m/Y'),
            $expense->description,
            $expense->category?->name ?? '—',
            $expense->member?->name ?? '—',
            $expense->getBeneficiaryNameAttribute(),
            $expense->account?->name ?? '—',
            number_format($expense->amount, 0, ',', ' ') . ' XOF',
        ];
    }

    public function headings(): array
    {
        return ['Date', 'Description', 'Catégorie', 'Payeur', 'Bénéficiaire', 'Compte', 'Montant'];
    }
}
