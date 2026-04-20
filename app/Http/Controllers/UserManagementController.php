<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    public function index()
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$family) {
            return redirect()->route('dashboard')->with('error', 'Aucune famille trouvée.');
        }

        $users = User::whereHas('member', function ($query) use ($family) {
            $query->where('family_id', $family->id);
        })
            ->with('member')
            ->get();

        return view('users.index', compact('users', 'family'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role'  => 'required|in:adulte,enfant',
        ]);

        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        $defaultPassword = config('app.default_user_password', 'famibudget123');

        $user = User::create([
            'name'                  => $request->name,
            'email'                 => $request->email,
            'password'              => Hash::make($defaultPassword),
            'email_verified_at'     => now(),
            'must_change_password'  => true,
        ]);

        Member::create([
            'family_id' => $family->id,
            'user_id'   => $user->id,
            'name'      => $request->name,
            'role'      => $request->role,
            'is_active' => true,
        ]);

        return redirect()->route('users.index')
            ->with('success', "Utilisateur créé avec succès !<br>
                                            Email : <strong>{$user->email}</strong><br>
                                            Mot de passe temporaire : <strong>{$defaultPassword}</strong>");
    }

    public function edit(User $user)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        // Sécurité : on vérifie que l'utilisateur appartient à la famille
        if (!$user->member || $user->member->family_id !== $family->id) {
            abort(403, 'Accès non autorisé.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$user->member || $user->member->family_id !== $family->id) {
            abort(403, 'Accès non autorisé.');
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:adulte,enfant',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        $user->member->update([
            'name'      => $request->name,
            'role'      => $request->role,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès !');
    }

    public function destroy(User $user)
    {
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$user->member || $user->member->family_id !== $family->id || $user->id === Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        $user->member->delete();
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}
