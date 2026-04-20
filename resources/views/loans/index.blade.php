@extends('layouts.app')

@section('title', 'Mes Prêts - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Mes Prêts & Dettes</h4>
            <p class="text-muted">Suivi des emprunts et remboursements</p>
        </div>
        <a href="{{ route('loans.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Nouveau prêt
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Nom du prêt</th>
                        <th>Créancier</th>
                        <th class="text-end">Montant total</th>
                        <th class="text-end">Déjà payé</th>
                        <th class="text-end">Restant</th>
                        <th>Date du prêt</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td class="fw-medium">{{ $loan->name }}</td>
                            <td>{{ $loan->lender }}</td>
                            <td class="text-end fw-bold">{{ number_format($loan->amount, 0, ',', ' ') }} XOF</td>
                            <td class="text-end text-success fw-medium">
                                {{ number_format($loan->paid_amount, 0, ',', ' ') }} XOF
                            </td>
                            <td class="text-end fw-bold {{ $loan->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($loan->remaining_amount, 0, ',', ' ') }} XOF
                            </td>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td>
                                    <span class="badge {{
                                        $loan->status === 'active' ? 'bg-primary' :
                                        ($loan->status === 'completed' ? 'bg-success' : 'bg-warning') }}">
                                        {{ $loan->status_label }}
                                    </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-info me-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('loans.edit', $loan) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-muted">
                                Aucun prêt enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer">
            <div class="d-flex justify-content-end">
                {{ $loans->links() }}
            </div>
        </div>
    </div>

@endsection
