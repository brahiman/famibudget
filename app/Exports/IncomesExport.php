<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class IncomesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        return Transaction::with(['category', 'member', 'beneficiary', 'account'])
            ->where('family_id', $family?->id)
            ->where('type', 'income')
            ->orderBy('transaction_date', 'desc')
            ->get();
    }

    public function map($income): array
    {
        return [
            $income->transaction_date->format('d/m/Y'),
            $income->description,
            $income->category?->name ?? '—',
            $income->member?->name ?? '—',
            $income->account?->name ?? '—',
            '+' . number_format($income->amount, 0, ',', ' ') . ' XOF',
        ];
    }

    public function headings(): array
    {
        return ['Date', 'Description', 'Catégorie',  'Bénéficiaire', 'Compte', 'Montant'];
    }
}
