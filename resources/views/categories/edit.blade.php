@extends('layouts.app')

@section('title', 'Modifier Catégorie - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Modifier la catégorie</h4>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom de la catégorie <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" value="expense"
                                        {{ ($category->type === 'expense') ? 'checked' : '' }}>
                                    <label class="form-check-label text-danger">Dépense</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" value="income"
                                        {{ ($category->type === 'income') ? 'checked' : '' }}>
                                    <label class="form-check-label text-success">Revenu</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Couleur</label>
                            <input type="color" name="color" class="form-control form-control-color w-100"
                                   value="{{ old('color', $category->color) }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Icône</label>
                            <input type="text" name="icon" class="form-control"
                                   value="{{ old('icon', $category->icon) }}" placeholder="bi-cart">
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer les modifications</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
