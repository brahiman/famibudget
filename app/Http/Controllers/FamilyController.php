<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FamilyController extends Controller
{
    public function index()
    {
        $families = Auth::user()->families()->get();   // Toutes les familles de l'utilisateur

        return view('families.index', compact('families'));
    }

    public function create()
    {
        return view('families.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'currency'    => 'required|string|size:3',
            'description' => 'nullable|string|max:500',
        ]);

        $family = Family::create([
            'name'       => $request->name,
            'currency'   => $request->currency,
            'owner_id'   => Auth::id(),
            'description'=> $request->description,
        ]);

        // Créer automatiquement le membre propriétaire
        \App\Models\Member::create([
            'family_id' => $family->id,
            'user_id'   => Auth::id(),
            'name'      => Auth::user()->name,
            'role'      => 'adulte',
            'is_active' => true,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Famille créée avec succès ! Vous en êtes le propriétaire.');
    }

    public function show(Family $family)
    {
        $this->authorizeFamily($family);
        return view('families.show', compact('family'));
    }

    public function edit(Family $family)
    {
        $this->authorizeFamily($family);
        return view('families.edit', compact('family'));
    }

    public function update(Request $request, Family $family)
    {
        $this->authorizeFamily($family);

        $request->validate([
            'name'        => 'required|string|max:255',
            'currency'    => 'required|string|size:3',
            'description' => 'nullable|string|max:500',
        ]);

        $family->update($request->only(['name', 'currency', 'description']));

        return redirect()->route('families.index')
            ->with('success', 'Famille mise à jour avec succès.');
    }

    public function destroy(Family $family)
    {
        $this->authorizeFamily($family);

        // Sécurité : on ne supprime pas la famille si elle a des données importantes
        if ($family->transactions()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une famille qui contient des transactions.');
        }

        $family->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Famille supprimée avec succès.');
    }

    // Sécurité : seul le propriétaire peut modifier/supprimer la famille
    private function authorizeFamily(Family $family)
    {
        if ($family->owner_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer cette famille.');
        }
    }
}
