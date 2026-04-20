@extends('layouts.app')

@section('title', 'Nouvelle Dépense - FamiBudget')

@section('content')

    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-semibold">Nouvelle Dépense</h4>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Retour</a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body p-5">

                        <form action="{{ route('expenses.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                                    <input type="date" name="transaction_date" class="form-control"
                                           value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-medium">Montant (XOF) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="amount" step="0.01" class="form-control"
                                               value="{{ old('amount') }}" required>
                                        <span class="input-group-text">XOF</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Catégorie <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Sélectionnez une catégorie</option>
                                    @foreach(\App\Models\Category::where('type', 'expense')->get() as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-medium">Description <span class="text-danger">*</span></label>
                                <input type="text" name="description" class="form-control"
                                       placeholder="Ex: Don à l'association, Frais médicaux de mon frère..."
                                       value="{{ old('description') }}" required>
                            </div>

                            <div class="row">
                                <!-- Payeur -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-medium">Payeur <span class="text-danger">*</span></label>
                                    <select name="member_id" class="form-select" required>
                                        <option value="">Qui a payé ?</option>
                                        @foreach($members ?? [] as $member)
                                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                                {{ $member->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Bénéficiaire -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-medium">Bénéficiaire</label>
                                    <select name="beneficiary_type" id="beneficiary_type" class="form-select">
                                        <option value="family">Famille entière</option>
                                        @foreach($members ?? [] as $member)
                                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach
                                        <option value="external">Autre personne / Association (extérieur)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Champ qui apparaît seulement si "Autre" est sélectionné -->
                            <div class="mb-4" id="external_beneficiary_field" style="display: none;">
                                <label class="form-label fw-medium">Nom du bénéficiaire externe <span class="text-danger">*</span></label>
                                <input type="text" name="external_beneficiary" id="external_beneficiary"
                                       class="form-control" placeholder="Ex: Association des veuves, Mon frère Souleymane, etc.">
                            </div>

                            <!-- Compte -->
                            <div class="mb-4">
                                <label class="form-label fw-medium">Compte utilisé <span class="text-danger">*</span></label>
                                <select name="account_id" class="form-select" required>
                                    <option value="">Sélectionnez un compte</option>
                                    @foreach($accounts ?? [] as $account)
                                        <option value="{{ $account->id }}">{{ $account->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Annuler</a>
                                <button type="submit" class="btn btn-success px-5">Enregistrer la dépense</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.getElementById('beneficiary_type').addEventListener('change', function() {
            const externalField = document.getElementById('external_beneficiary_field');
            if (this.value === 'external') {
                externalField.style.display = 'block';
                document.getElementById('external_beneficiary').required = true;
            } else {
                externalField.style.display = 'none';
                document.getElementById('external_beneficiary').required = false;
            }
        });
    </script>
@endpush
