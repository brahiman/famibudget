@extends('layouts.app')

@section('title', 'Ajouter un Membre - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Ajouter un nouveau membre</h4>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('members.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom complet du membre <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ex: Sophie BOURGOU" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Rôle dans la famille <span class="text-danger">*</span></label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">Sélectionnez un rôle</option>
                                <option value="adulte" {{ old('role') === 'adulte' ? 'selected' : '' }}>Adulte</option>
                                <option value="enfant" {{ old('role') === 'enfant' ? 'selected' : '' }}>Enfant</option>
                            </select>
                            @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Date de naissance (optionnel)</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Membre actif
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('members.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Ajouter le membre</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
