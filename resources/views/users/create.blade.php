@extends('layouts.app')

@section('title', 'Inviter un utilisateur - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <h4 class="fw-semibold">Inviter un nouvel utilisateur</h4>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-medium">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Adresse email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Rôle <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="adulte">Adulte</option>
                                <option value="enfant">Enfant</option>
                            </select>
                        </div>

                        <div class="alert alert-warning">
                            <strong>Important :</strong><br>
                            Le mot de passe par défaut pour ce nouvel utilisateur sera :
                            <strong>{{ config('app.default_user_password') }}</strong><br>
                            L'utilisateur pourra le changer plus tard depuis son profil.
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success px-5">Créer l'utilisateur</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection
