@extends('layouts.app')

@section('title', 'Nouvelle Catégorie - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Créer une nouvelle catégorie</h4>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <!-- Nom -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom de la catégorie <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ex: Alimentation" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Type (Dépense / Revenu) -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="type-expense" value="expense"
                                           {{ old('type') === 'expense' || !old('type') ? 'checked' : '' }} required>
                                    <label class="form-check-label text-danger" for="type-expense">
                                        Dépense
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="type-income" value="income"
                                        {{ old('type') === 'income' ? 'checked' : '' }}>
                                    <label class="form-check-label text-success" for="type-income">
                                        Revenu
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Couleur -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Couleur <span class="text-danger">*</span></label>
                            <input type="color" name="color" class="form-control form-control-color w-100"
                                   value="{{ old('color', '#10b981') }}" required>
                            @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Icône (optionnel) -->
                        <div class="mb-4">
                            <label class="form-label fw-medium">Icône (Bootstrap Icons)</label>
                            <input type="text" name="icon" class="form-control"
                                   value="{{ old('icon') }}" placeholder="bi-cart, bi-car-front, bi-film...">
                            <small class="text-muted">Exemple : bi-cart, bi-piggy-bank, bi-briefcase</small>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary me-2">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Créer la catégorie</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
