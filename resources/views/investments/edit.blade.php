@extends('layouts.app')

@section('title', 'Modifier Investissement - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Modifier l'investissement / épargne</h4>
        <a href="{{ route('investments.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('investments.update', $investment) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $investment->name) }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="savings" {{ old('type', $investment->type) === 'savings' ? 'selected' : '' }}>Épargne</option>
                                    <option value="asset" {{ old('type', $investment->type) === 'asset' ? 'selected' : '' }}>Bien matériel</option>
                                    <option value="business" {{ old('type', $investment->type) === 'business' ? 'selected' : '' }}>Commerce</option>
                                    <option value="loan" {{ old('type', $investment->type) === 'loan' ? 'selected' : '' }}>Prêt accordé</option>
                                    <option value="bank" {{ old('type', $investment->type) === 'bank' ? 'selected' : '' }}>Placement bancaire</option>
                                </select>
                                @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Compte source <span class="text-danger">*</span></label>
                                <select name="account_id" class="form-select @error('account_id') is-invalid @enderror" required>
                                    <option value="">Sélectionnez le compte</option>
                                    @foreach($accounts as $account)
                                        <option value="{{ $account->id }}"
                                            {{ old('account_id', $investment->account_id) == $account->id ? 'selected' : '' }}>
                                            {{ $account->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Montant investi (XOF) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="amount" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                           value="{{ old('amount', $investment->amount) }}" required>
                                    <span class="input-group-text">XOF</span>
                                </div>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Date de l'investissement</label>
                                <input type="date" name="investment_date" class="form-control"
                                       value="{{ old('investment_date', $investment->investment_date->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Valeur actuelle (XOF)</label>
                            <div class="input-group">
                                <input type="number" name="current_value" step="0.01" class="form-control"
                                       value="{{ old('current_value', $investment->current_value) }}">
                                <span class="input-group-text">XOF</span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Date de retour prévue</label>
                            <input type="date" name="expected_return_date" class="form-control"
                                   value="{{ old('expected_return_date', $investment->expected_return_date?->format('Y-m-d')) }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Statut</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $investment->status) === 'active' ? 'selected' : '' }}>En cours</option>
                                <option value="completed" {{ old('status', $investment->status) === 'completed' ? 'selected' : '' }}>Terminé</option>
                                <option value="sold" {{ old('status', $investment->status) === 'sold' ? 'selected' : '' }}>Vendu / Récupéré</option>
                                <option value="cancelled" {{ old('status', $investment->status) === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                            </select>
                            <small class="text-muted">
                                Exemple : Achat du terrain = "Terminé" |
                                Construction de la maison = "En cours"
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $investment->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Notes supplémentaires</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes', $investment->notes) }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('investments.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer les modifications</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
