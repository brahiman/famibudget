<?php

namespace App\Exports;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CategoriesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        return Category::where('family_id', $family?->id)->get();
    }

    public function map($category): array
    {
        return [
            $category->name,
            ucfirst($category->type),
            $category->color,
        ];
    }

    public function headings(): array
    {
        return ['Nom', 'Type', 'Couleur'];
    }
}
