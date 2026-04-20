@extends('layouts.app')

@section('title', 'Détails de la Famille - FamiBudget')

@section('content')

    <div class="py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-semibold mb-1">{{ $family->name }}</h4>
                <p class="text-muted mb-0">
                    <i class="bi bi-currency-exchange"></i> Devise : <strong>{{ $family->currency }}</strong>
                </p>
            </div>
            <div>
                @if($family->isOwnedBy(Auth::user()))
                    <a href="{{ route('families.edit', $family) }}" class="btn btn-outline-primary me-2">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                @endif
                <a href="{{ route('families.index') }}" class="btn btn-secondary">← Retour à la liste</a>
            </div>
        </div>

        <div class="row g-4">

            <!-- Informations générales -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informations</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted">Propriétaire</small>
                            <p class="fw-medium">{{ $family->owner->name }}</p>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">Date de création</small>
                            <p class="fw-medium">{{ $family->created_at->format('d/m/Y') }}</p>
                        </div>
                        @if($family->description)
                            <div>
                                <small class="text-muted">Description</small>
                                <p class="text-muted">{{ $family->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Statistiques</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Membres</span>
                            <strong class="fs-5">{{ $family->members()->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Comptes</span>
                            <strong class="fs-5">{{ $family->accounts()->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Catégories</span>
                            <strong class="fs-5">{{ $family->categories()->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Transactions</span>
                            <strong class="fs-5">{{ $family->transactions()->count() }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Membres de la famille -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Membres</h5>
                        <a href="{{ route('members.create') }}" class="btn btn-sm btn-outline-success">Ajouter</a>
                    </div>
                    <div class="card-body">
                        @foreach($family->members as $member)
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                                         style="width: 45px; height: 45px;">
                                        <span class="fw-bold text-primary">{{ substr($member->name, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <div class="fw-medium">{{ $member->name }}</div>
                                    <small class="text-muted">{{ ucfirst($member->role) }}</small>
                                </div>
                                @if($family->isOwnedBy(Auth::user()))
                                    <button class="btn btn-sm btn-outline-danger"
                                            onclick="if(confirm('Retirer ce membre ?')) window.location.href='#'">
                                        Retirer
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
