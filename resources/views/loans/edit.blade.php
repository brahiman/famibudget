@extends('layouts.app')

@section('title', 'Modifier le Prêt - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Modifier le Prêt</h4>
        <a href="{{ route('loans.show', $loan) }}" class="btn btn-secondary">← Retour aux détails</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('loans.update', $loan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom du prêt <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $loan->name) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Créancier <span class="text-danger">*</span></label>
                            <input type="text" name="lender" class="form-control"
                                   value="{{ old('lender', $loan->lender) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Montant total emprunté (XOF)</label>
                                <div class="input-group">
                                    <input type="number" name="amount" step="0.01" class="form-control"
                                           value="{{ old('amount', $loan->amount) }}"
                                           @if($loan->payments->count() > 0) readonly @endif>
                                    <span class="input-group-text">XOF</span>
                                </div>
                                @if($loan->payments->count() > 0)
                                    <small class=" p-1 text-danger">Montant non modifiable car des paiements existent déjà</small>
                                @endif
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Taux d'intérêt (%) <small class="text-muted">(optionnel)</small></label>
                                <input type="number" name="interest_rate" step="0.01" class="form-control"
                                       value="{{ old('interest_rate', $loan->interest_rate) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Date du prêt</label>
                                <input type="date" name="loan_date" class="form-control"
                                       value="{{ old('loan_date', $loan->loan_date->format('Y-m-d')) }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Date limite de remboursement</label>
                                <input type="date" name="due_date" class="form-control"
                                       value="{{ old('due_date', $loan->due_date?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Statut</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $loan->status) === 'active' ? 'selected' : '' }}>En cours</option>
                                <option value="completed" {{ old('status', $loan->status) === 'completed' ? 'selected' : '' }}>Terminé</option>
                                <option value="overdue" {{ old('status', $loan->status) === 'overdue' ? 'selected' : '' }}>En retard</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $loan->description) }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer les modifications</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
