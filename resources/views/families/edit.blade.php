@extends('layouts.app')

@section('title', 'Modifier Famille - FamiBudget')

@section('content')

    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-semibold">Modifier la famille</h4>
            <a href="{{ route('families.index') }}" class="btn btn-secondary">← Retour</a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-5">

                        <form action="{{ route('families.update', $family) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="form-label fw-medium">Nom de la famille <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       value="{{ old('name', $family->name) }}" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Devise</label>
                                <select name="currency" class="form-select">
                                    <option value="XOF" {{ $family->currency === 'XOF' ? 'selected' : '' }}>XOF - Franc CFA</option>
                                    <option value="EUR" {{ $family->currency === 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="USD" {{ $family->currency === 'USD' ? 'selected' : '' }}>USD - Dollar</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $family->description) }}</textarea>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('families.index') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success px-5">Enregistrer les modifications</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
