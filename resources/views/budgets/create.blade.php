@extends('layouts.app')

@section('title', 'Nouveau Budget - FamiBudget')

@section('content')

    @php
        $moisFr = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
        ];
    @endphp

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Créer un nouveau budget</h4>
        <a href="{{ route('budgets.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('budgets.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Catégorie <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach(\App\Models\Category::where('type', 'expense')->get() as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Année <span class="text-danger">*</span></label>
                                <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                                       value="{{ old('year', date('Y')) }}" min="2020" required>
                                @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-medium">Mois <span class="text-danger">*</span></label>
                                <select name="month" class="form-select @error('month') is-invalid @enderror" required>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ old('month') == $i ? 'selected' : '' }}>
                                            {{ $moisFr[$i] }}
                                        </option>
                                    @endfor
                                </select>
                                @error('month')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Montant du budget (XOF) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="amount" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                       placeholder="0.00" value="{{ old('amount') }}" required>
                                <span class="input-group-text">XOF</span>
                            </div>
                            @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('budgets.index') }}" class="btn btn-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Enregistrer le budget</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
