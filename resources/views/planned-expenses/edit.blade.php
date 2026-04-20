@extends('layouts.app')

@section('title', 'Modifier Dépense Prévue - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Modifier la dépense prévue</h4>
        <a href="{{ route('planned-expenses.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('planned-expenses.update', $plannedExpense) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom de la dépense <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $plannedExpense->name) }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Catégorie</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $plannedExpense->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Montant prévu (XOF)</label>
                            <div class="input-group">
                                <input type="number" name="amount" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                       value="{{ old('amount', $plannedExpense->amount) }}" required>
                                <span class="input-group-text">XOF</span>
                            </div>
                            @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Date prévue</label>
                            <input type="date" name="planned_date" class="form-control @error('planned_date') is-invalid @enderror"
                                   value="{{ old('planned_date', $plannedExpense->planned_date->format('Y-m-d')) }}" required>
                            @error('planned_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $plannedExpense->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_recurring" id="is_recurring" value="1"
                                    {{ old('is_recurring', $plannedExpense->is_recurring) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_recurring">
                                    Cette dépense est récurrente
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Statut</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ old('status', $plannedExpense->status) === 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="completed" {{ old('status', $plannedExpense->status) === 'completed' ? 'selected' : '' }}>Réalisée</option>
                                <option value="cancelled" {{ old('status', $plannedExpense->status) === 'cancelled' ? 'selected' : '' }}>Annulée</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('planned-expenses.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer les modifications</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
