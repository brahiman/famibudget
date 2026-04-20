@extends('layouts.app')

@section('title', 'Nouveau Revenu - FamiBudget')

@section('content')

    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-semibold">Nouveau Revenu</h4>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Retour</a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-5">

                        <form action="{{ route('incomes.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="transaction_date"
                                           class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Montant (XOF) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="amount" step="0.01"
                                               class="form-control" placeholder="0.00" required>
                                        <span class="input-group-text">XOF</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Catégorie de revenu <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Sélectionnez une catégorie</option>
                                    @foreach(\App\Models\Category::where('type', 'income')->get() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <input type="text" name="description" class="form-control"
                                       placeholder="Ex: Salaire du mois" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Compte crédité <span class="text-danger">*</span></label>
                                    <select name="account_id" class="form-select" required>
                                        <option value="">Sélectionnez un compte</option>
                                        @foreach(\App\Models\Account::all() as $acc)
                                            <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Membre bénéficiaire</label>
                                    <select name="member_id" class="form-select">
                                        <option value="">Qui reçoit ce revenu ?</option>
                                        @foreach(\App\Models\Member::all() as $m)
                                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Notes (optionnel)</label>
                                <textarea name="notes" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success px-5">Enregistrer le revenu</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
