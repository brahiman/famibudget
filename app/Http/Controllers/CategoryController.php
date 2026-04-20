<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;

        $categories = Category::where('family_id', $familyId)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;

        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:expense,income',
            'color' => 'required|string|size:7', // ex: #10b981
            'icon'  => 'nullable|string',
        ]);

        Category::create([
            'family_id' => $familyId,
            'name'      => $request->name,
            'type'      => $request->type,
            'color'     => $request->color,
            'icon'      => $request->icon,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès !');
    }

    public function edit(Category $category)
    {
        // Sécurité : on vérifie que la catégorie appartient à la famille de l'utilisateur
        $this->authorizeCategory($category);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($category);

        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:expense,income',
            'color' => 'required|string|size:7',
            'icon'  => 'nullable|string',
        ]);

        $category->update([
            'name'  => $request->name,
            'type'  => $request->type,
            'color' => $request->color,
            'icon'  => $request->icon,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie modifiée avec succès !');
    }

    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès !');
    }

    // Méthode de sécurité
    private function authorizeCategory(Category $category)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;
        if ($category->family_id !== $familyId) {
            abort(403, 'Accès non autorisé');
        }
    }
}
