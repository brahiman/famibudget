@extends('layouts.app')

@section('title', 'Budgets - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Budgets Mensuels</h4>
            <p class="text-muted">Gestion des budgets par catégorie</p>
        </div>
        <a href="{{ route('budgets.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Nouveau budget
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Catégorie</th>
                        <th>Mois / Année</th>
                        <th class="text-end">Budget Alloué</th>
                        <th class="text-end">Dépensé</th>
                        <th class="text-center">% Utilisé</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($budgets as $budget)
                        <tr>
                            <td>
                <span class="badge px-3 py-2" style="background-color: {{ $budget->category->color ?? '#6b7280' }}20; color: {{ $budget->category->color ?? '#6b7280' }}">
                    {{ $budget->category->name }}
                </span>
                            </td>
                            <td>{{ $budget->month }} / {{ $budget->year }}</td>
                            <td class="text-end fw-medium">{{ number_format($budget->amount, 0, ',', ' ') }} XOF</td>
                            <td class="text-end text-danger fw-medium">
                                -{{ number_format($budget->spent ?? 0, 0, ',', ' ') }} XOF
                            </td>
                            <td class="text-center">
                <span class="fw-bold" style="color: {{ $budget->percentage > 90 ? '#ef4444' : ($budget->percentage > 70 ? '#f59e0b' : '#10b981') }}">
                    {{ $budget->percentage }}%
                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('budgets.destroy', $budget) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce budget ?')">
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
                                Aucun budget défini pour le moment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
