@extends('layouts.app')

@section('title', 'Membres de la Famille - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Membres de la famille</h4>
            <p class="text-muted">Gestion des personnes de la famille</p>
        </div>
        <a href="{{ route('members.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-person-plus me-2"></i> Ajouter un membre
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td class="fw-medium">{{ $member->name }}</td>
                            <td>
                                @if($member->role === 'adulte')
                                    <span class="badge bg-success">Adulte</span>
                                @else
                                    <span class="badge bg-warning text-dark">Enfant</span>
                                @endif
                            </td>
                            <td>
                                @if($member->is_active)
                                    <span class="text-success"><i class="bi bi-check-circle"></i> Actif</span>
                                @else
                                    <span class="text-danger"><i class="bi bi-x-circle"></i> Inactif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce membre ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-muted">
                                Aucun membre dans cette famille.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
