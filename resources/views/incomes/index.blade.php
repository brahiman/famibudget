@extends('layouts.app')

@section('title', 'Revenus - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Tous les revenus</h4>
            <p class="text-muted">Historique complet des revenus de la famille</p>
        </div>
        <a href="{{ route('incomes.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Nouveau revenu
        </a>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('incomes.export.excel') }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-2"></i> Excel
        </a>

        <a href="{{ route('incomes.export.pdf') }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-2"></i> PDF
        </a>
    </div>


    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Catégorie</th>
                        <th>Description</th>
                        <th>Compte</th>
                        <th>Membre</th>
                        <th class="text-end">Montant</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($incomes as $income)
                        <tr>
                            <td class="fw-medium">
                                {{ $income->transaction_date->format('d/m/Y') }}
                            </td>
                            <td>
                                    <span class="badge px-3 py-2"
                                          style="background-color: {{ $income->category->color ?? '#10b981' }}20;
                                                 color: {{ $income->category->color ?? '#10b981' }};">
                                        {{ $income->category->name }}
                                    </span>
                            </td>
                            <td class="text-dark">{{ $income->description }}</td>
                            <td>
                                <small class="text-muted">{{ $income->account->name ?? '—' }}</small>
                            </td>
                            <td>
                                <span class="text-dark">{{ $income->member?->name ?? '—' }}</span>
                            </td>
                            <td class="text-end text-success fw-semibold">
                                +{{ number_format($income->amount, 0, ',', ' ') }} XOF
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-muted">
                                Aucun revenu enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div>
                Affichage {{ $incomes->firstItem() ?? 0 }} à {{ $incomes->lastItem() ?? 0 }}
                sur {{ $incomes->total() }} revenus
            </div>
            <div>
                {{ $incomes->links() }}
            </div>
        </div>
    </div>

@endsection
