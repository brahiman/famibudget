@extends('layouts.app')

@section('title', 'Dépenses Prévues - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Dépenses Prévues</h4>
            <p class="text-muted">Anticipez vos grosses dépenses futures</p>
        </div>
        <a href="{{ route('planned-expenses.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Nouvelle prévision
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Date prévue</th>
                        <th class="text-end">Montant</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($plannedExpenses as $expense)
                        <tr>
                            <td class="fw-medium">{{ $expense->name }}</td>
                            <td>
                                    <span class="badge" style="background-color: {{ $expense->category->color ?? '#6b7280' }}20; color: {{ $expense->category->color ?? '#6b7280' }}">
                                        {{ $expense->category->name }}
                                    </span>
                            </td>
                            <td>{{ $expense->planned_date->format('d/m/Y') }}</td>
                            <td class="text-end fw-bold text-danger">
                                {{ number_format($expense->amount, 0, ',', ' ') }} XOF
                            </td>
                            <td>
                                @if($expense->status === 'pending')
                                    <span class="badge bg-warning">En attente</span>
                                @elseif($expense->status === 'completed')
                                    <span class="badge bg-success">Réalisée</span>
                                @else
                                    <span class="badge bg-secondary">Annulée</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('planned-expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('planned-expenses.destroy', $expense) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette prévision ?')">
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
                            <td colspan="6" class="text-center py-8 text-muted">
                                Aucune dépense prévue pour le moment.<br>
                                <small>Exemple : Achat de moto, Mariage de Aïcha, etc.</small>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
