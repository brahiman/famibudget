@extends('layouts.app')

@section('title', 'Nouvel Investissement / Épargne - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Nouvel Investissement / Épargne</h4>
        <a href="{{ route('investments.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('investments.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ex: Épargne pour moto, Achat terrain, Mariage Aïcha" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">Sélectionnez le type</option>
                                    <option value="savings" {{ old('type') == 'savings' ? 'selected' : '' }}>Épargne</option>
                                    <option value="asset" {{ old('type') == 'asset' ? 'selected' : '' }}>Bien matériel (moto, terrain...)</option>
                                    <option value="business" {{ old('type') == 'business' ? 'selected' : '' }}>Commerce / Business</option>
                                    <option value="loan" {{ old('type') == 'loan' ? 'selected' : '' }}>Prêt accordé</option>
                                    <option value="bank" {{ old('type') == 'bank' ? 'selected' : '' }}>Placement bancaire</option>
                                </select>
                                @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Compte source (d'où sort l'argent) <span class="text-danger">*</span></label>
                                <select name="account_id" class="form-select @error('account_id') is-invalid @enderror" required>
                                    <option value="">Sélectionnez le compte</option>
                                    @foreach($accounts as $account)
                                        <option value="{{ $account->id }}" {{ old('account_id') == $account->id ? 'selected' : '' }}>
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
                                           value="{{ old('amount') }}" required>
                                    <span class="input-group-text">XOF</span>
                                </div>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Date de l'investissement <span class="text-danger">*</span></label>
                                <input type="date" name="investment_date" class="form-control @error('investment_date') is-invalid @enderror"
                                       value="{{ old('investment_date', date('Y-m-d')) }}" required>
                                @error('investment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Date de retour prévue (optionnel)</label>
                            <input type="date" name="expected_return_date" class="form-control"
                                   value="{{ old('expected_return_date') }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Description / Détails</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Ex: Épargne mensuelle pour acheter une moto...">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Notes supplémentaires</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('investments.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer l'investissement</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
