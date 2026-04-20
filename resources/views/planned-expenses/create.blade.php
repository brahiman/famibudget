@extends('layouts.app')

@section('title', 'Nouvelle Dépense Prévue - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Nouvelle dépense prévue</h4>
        <a href="{{ route('planned-expenses.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('planned-expenses.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom de la dépense <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ex: Achat de moto, Mariage de Aïcha..." required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Catégorie <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Montant prévu (XOF) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="amount" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                       placeholder="0.00" value="{{ old('amount') }}" required>
                                <span class="input-group-text">XOF</span>
                            </div>
                            @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Date prévue <span class="text-danger">*</span></label>
                            <input type="date" name="planned_date" class="form-control @error('planned_date') is-invalid @enderror"
                                   value="{{ old('planned_date') }}" required>
                            @error('planned_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Description (optionnel)</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Détails supplémentaires...">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_recurring" id="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_recurring">
                                    Cette dépense est récurrente (annuelle)
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('planned-expenses.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer la prévision</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
