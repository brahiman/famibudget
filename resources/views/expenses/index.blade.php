@extends('layouts.app')

@section('title', 'Liste des Dépenses - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-semibold mb-1">Liste des Dépenses</h4>
            <p class="text-muted mb-0">Toutes les dépenses enregistrées de la famille</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('expenses.create') }}" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-plus-circle me-2"></i> Nouvelle dépense
            </a>

            <a href="{{ route('expenses.export.excel') }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-2"></i> Excel
            </a>

            <a href="{{ route('expenses.export.pdf') }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-2"></i> PDF
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Catégorie</th>
                        <th>Payeur</th>
                        <th>Bénéficiaire</th>
                        <th>Compte</th>
                        <th class="text-end">Montant</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->transaction_date->format('d/m/Y') }}</td>
                            <td class="fw-medium">{{ $expense->description }}</td>
                            <td>
                                    <span class="badge" style="background-color: {{ $expense->category->color ?? '#6b7280' }}20; color: {{ $expense->category->color ?? '#6b7280' }}">
                                        {{ $expense->category->name }}
                                    </span>
                            </td>
                            <td>{{ $expense->member?->name ?? '—' }}</td>
                            <td>
                                @if($expense->external_beneficiary)
                                    <span class="text-muted">{{ $expense->external_beneficiary }} <small>(extérieur)</small></span>
                                @elseif($expense->beneficiary)
                                    {{ $expense->beneficiary->name }}
                                @else
                                    <span class="text-muted">Famille entière</span>
                                @endif
                            </td>
                            <td>{{ $expense->account?->name ?? '—' }}</td>
                            <td class="text-end fw-bold text-danger">
                                -{{ number_format($expense->amount, 0, ',', ' ') }} XOF
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-muted">
                                Aucune dépense enregistrée pour le moment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="text-muted small">
                    Affichage de <strong>{{ $expenses->firstItem() }}</strong> à
                    <strong>{{ $expenses->lastItem() }}</strong> sur
                    <strong>{{ $expenses->total() }}</strong> résultats
                </div>

                <div>
                    {{ $expenses->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
