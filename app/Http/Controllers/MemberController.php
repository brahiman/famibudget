<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Family;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$family) {
            return redirect()->route('dashboard')->with('error', 'Aucune famille trouvée.');
        }

        $members = Member::where('family_id', $family->id)->get();

        return view('members.index', compact('members', 'family'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:adulte,enfant',
        ]);

        Member::create([
            'family_id' => $family->id,
            'name'      => $request->name,
            'role'      => $request->role,
            'is_active' => true,
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Membre ajouté avec succès !');
    }

    public function edit(Member $member)
    {
        $this->authorizeMember($member);
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $this->authorizeMember($member);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:adulte,enfant',
        ]);

        $member->update([
            'name'      => $request->name,
            'role'      => $request->role,
            'is_active' => $request->has('is_active'),   // Correction ici
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Membre mis à jour avec succès.');
    }

    public function destroy(Member $member)
    {
        $this->authorizeMember($member);
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Membre supprimé avec succès.');
    }

    // Sécurité : seul le propriétaire de la famille peut modifier/supprimer un membre
    private function authorizeMember(Member $member)
    {
        $familyId = Auth::user()->ownedFamily?->id ?? Auth::user()->member?->family_id;
        if ($member->family_id !== $familyId) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
