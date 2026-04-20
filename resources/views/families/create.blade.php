@extends('layouts.app')

@section('title', 'Créer une Famille - FamiBudget')

@section('content')

    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-semibold">Créer une nouvelle famille</h4>
            <a href="{{ route('families.index') }}" class="btn btn-secondary">← Retour</a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-5">

                        <form action="{{ route('families.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-medium">Nom de la famille <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="Ex: Famille BOURGOU" required>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Devise <span class="text-danger">*</span></label>
                                <select name="currency" class="form-select @error('currency') is-invalid @enderror" required>
                                    <option value="XOF" {{ old('currency') === 'XOF' ? 'selected' : '' }}>XOF - Franc CFA</option>
                                    <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="USD" {{ old('currency') === 'USD' ? 'selected' : '' }}>USD - Dollar</option>
                                </select>
                                @error('currency')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Description (optionnel)</label>
                                <textarea name="description" class="form-control" rows="3"
                                          placeholder="Description de la famille...">{{ old('description') }}</textarea>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('families.index') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success px-5">Créer la famille</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
