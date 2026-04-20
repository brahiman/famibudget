@extends('layouts.app')

@section('title', 'Nouveau Prêt - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Nouveau Prêt / Dette</h4>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('loans.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom du prêt <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ex: Prêt pour terrain, Prêt chez Souleymane" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Créancier / Personne <span class="text-danger">*</span></label>
                            <input type="text" name="lender" class="form-control @error('lender') is-invalid @enderror"
                                   value="{{ old('lender') }}" placeholder="Ex: Souleymane, Banque Coris, Voisin..." required>
                            @error('lender')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Montant total emprunté (XOF) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="amount" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                           value="{{ old('amount') }}" required>
                                    <span class="input-group-text">XOF</span>
                                </div>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Taux d'intérêt (%) <small class="text-muted">(optionnel)</small></label>
                                <input type="number" name="interest_rate" step="0.01" class="form-control"
                                       value="{{ old('interest_rate') }}" placeholder="Ex: 5.5">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Date du prêt <span class="text-danger">*</span></label>
                                <input type="date" name="loan_date" class="form-control @error('loan_date') is-invalid @enderror"
                                       value="{{ old('loan_date', date('Y-m-d')) }}" required>
                                @error('loan_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Date limite de remboursement</label>
                                <input type="date" name="due_date" class="form-control"
                                       value="{{ old('due_date') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Description / Motif</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Ex: Prêt pour achat de terrain...">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('loans.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer le prêt</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
