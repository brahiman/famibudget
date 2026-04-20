@extends('layouts.app')

@section('title', 'Investissements & Épargnes - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Investissements & Épargnes</h4>
            <p class="text-muted">Suivi de vos placements, épargnes et biens familiaux</p>
        </div>
        <a href="{{ route('investments.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Nouvel investissement
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Compte source</th>
                        <th>Date d'investissement</th>
                        <th class="text-end">Montant investi</th>
                        <th class="text-end">Valeur actuelle</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($investments as $investment)
                        <tr>
                            <td class="fw-medium">{{ $investment->name }}</td>
                            <td>
                                <span class="badge bg-info">{{ $investment->type_label }}</span>
                            </td>
                            <td>{{ $investment->account?->name ?? '—' }}</td>
                            <td>{{ $investment->investment_date->format('d/m/Y') }}</td>
                            <td class="text-end fw-bold">
                                {{ number_format($investment->amount, 0, ',', ' ') }} XOF
                            </td>
                            <td class="text-end fw-bold {{ $investment->current_value && $investment->current_value > $investment->amount ? 'text-success' : '' }}">
                                @if($investment->current_value)
                                    {{ number_format($investment->current_value, 0, ',', ' ') }} XOF
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if($investment->status === 'active')
                                    <span class="badge bg-primary">En cours</span>
                                @elseif($investment->status === 'completed')
                                    <span class="badge bg-success">Terminé</span>
                                @elseif($investment->status === 'sold')
                                    <span class="badge bg-warning">Vendu</span>
                                @else
                                    <span class="badge bg-secondary">Annulé</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('investments.edit', $investment) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('investments.show', $investment) }}" class="btn btn-sm btn-outline-info me-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('investments.destroy', $investment) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cet investissement ?')">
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
                            <td colspan="8" class="text-center py-8 text-muted">
                                Aucun investissement ou épargne enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
