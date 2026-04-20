@extends('layouts.app')

@section('title', 'Détails du Prêt - {{ $loan->name }}')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">{{ $loan->name }}</h4>
            <p class="text-muted">Créancier : {{ $loan->lender }}</p>
        </div>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <div class="row g-4">
        <!-- Informations du prêt -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <div class="row mb-5">
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Montant total</p>
                            <h3 class="fw-bold">{{ number_format($loan->amount, 0, ',', ' ') }} XOF</h3>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Déjà payé</p>
                            <h3 class="fw-bold text-success">{{ number_format($loan->paid_amount, 0, ',', ' ') }} XOF</h3>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Restant à payer</p>
                            <h3 class="fw-bold text-danger">{{ number_format($loan->remaining_amount, 0, ',', ' ') }} XOF</h3>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <p class="text-muted mb-2">Date du prêt</p>
                            <p class="fs-5">{{ $loan->loan_date->format('d F Y') }}</p>
                        </div>
                        @if($loan->due_date)
                            <div class="col-md-6">
                                <p class="text-muted mb-2">Date limite</p>
                                <p class="fs-5">{{ $loan->due_date->format('d F Y') }}</p>
                            </div>
                        @endif
                    </div>

                    @if($loan->description)
                        <div class="mt-5">
                            <p class="text-muted mb-2">Motif</p>
                            <p>{{ $loan->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statut -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <p class="text-muted mb-2">Statut actuel</p>
                    <span class="badge fs-5 px-4 py-2 {{ $loan->status === 'active' ? 'bg-primary' : ($loan->status === 'completed' ? 'bg-success' : 'bg-warning') }}">
                        {{ $loan->status_label }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique des paiements -->
    <!-- Historique des paiements -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Historique des paiements</h5>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                + Ajouter un paiement
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th class="text-end">Montant payé</th>
                        <th>Notes</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($loan->payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="text-end fw-medium text-success">
                                +{{ number_format($payment->amount_paid, 0, ',', ' ') }} XOF
                            </td>
                            <td>{{ $payment->notes ?? '—' }}</td>
                            <td class="text-center">
                                <!-- Modifier -->
                                <button class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPaymentModal"
                                        data-id="{{ $payment->id }}"
                                        data-amount="{{ $payment->amount_paid }}"
                                        data-date="{{ $payment->payment_date->format('Y-m-d') }}"
                                        data-notes="{{ $payment->notes ?? '' }}">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <!-- Supprimer -->
                                <form action="{{ route('loans.payments.destroy', [$loan, $payment]) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce paiement ?')">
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
                            <td colspan="4" class="text-center py-6 text-muted">
                                Aucun paiement enregistré pour ce prêt.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Ajout de Paiement -->
    <div class="modal fade" id="addPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('loans.payments.store', $loan) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Montant payé (XOF) <span class="text-danger">*</span></label>
                            <input type="number" name="amount_paid" step="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date du paiement</label>
                            <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Enregistrer le paiement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Modification de Paiement -->
    <div class="modal fade" id="editPaymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le paiement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editPaymentForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="payment_id" id="edit_payment_id">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Montant payé (XOF) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="amount_paid" id="edit_amount_paid" step="0.01" class="form-control" required>
                                <span class="input-group-text">XOF</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date du paiement</label>
                            <input type="date" name="payment_date" id="edit_payment_date" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" id="edit_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const editModal = document.getElementById('editPaymentModal');

                editModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;

                    const paymentId = button.getAttribute('data-id');
                    const loanId = "{{ $loan->id }}";

                    // Remplir le formulaire
                    document.getElementById('edit_payment_id').value = paymentId;
                    document.getElementById('edit_amount_paid').value = button.getAttribute('data-amount');
                    document.getElementById('edit_payment_date').value = button.getAttribute('data-date');
                    document.getElementById('edit_notes').value = button.getAttribute('data-notes') || '';

                    // Définir l'action du formulaire correctement
                    const form = document.getElementById('editPaymentForm');
                    form.action = `/loans/${loanId}/payments/${paymentId}`;
                });
            });
        </script>
    @endpush
@endsection
