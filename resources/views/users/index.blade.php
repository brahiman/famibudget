@extends('layouts.app')

@section('title', 'Utilisateurs - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Utilisateurs de la famille</h4>
            <p class="text-muted">Gestion des membres ayant accès à l'application</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-person-plus me-2"></i> Inviter un utilisateur
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="fw-medium">
                                {{ $user->name }}
                                @if($user->id === Auth::id())
                                    <span class="badge bg-primary ms-2">Vous</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->member?->role === 'adulte')
                                    <span class="badge bg-success">Adulte</span>
                                @else
                                    <span class="badge bg-warning text-dark">Enfant</span>
                                @endif
                            </td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="text-success"><i class="bi bi-check-circle"></i> Actif</span>
                                @else
                                    <span class="text-warning"><i class="bi bi-clock"></i> En attente</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($user->id !== Auth::id()) <!-- Empêcher de se supprimer soi-même -->
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Supprimer cet utilisateur ? Cette action est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                Aucun utilisateur trouvé.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
