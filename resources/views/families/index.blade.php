@extends('layouts.app')

@section('title', 'Mes Familles - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Mes Familles</h4>
            <p class="text-muted">Gérez vos différentes familles</p>
        </div>
        <a href="{{ route('families.create') }}" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-circle me-2"></i> Créer une nouvelle famille
        </a>
    </div>

    <div class="row g-4">
        @forelse($families as $family)
            <div class="col-lg-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="card-title fw-semibold">{{ $family->name }}</h5>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-currency-exchange"></i> {{ $family->currency }}
                                </p>
                            </div>
                            @if($family->isOwnedBy(Auth::user()))
                                <span class="badge bg-primary">Propriétaire</span>
                            @endif
                        </div>

                        <div class="mt-4">
                            <div class="d-flex justify-content-between text-sm">
                                <span class="text-muted">Membres :</span>
                                <strong>{{ $family->members()->count() }}</strong>
                            </div>
                            <div class="d-flex justify-content-between text-sm mt-2">
                                <span class="text-muted">Comptes :</span>
                                <strong>{{ $family->accounts()->count() }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 d-flex gap-2 p-3">
                        <a href="{{ route('families.show', $family) }}" class="btn btn-sm btn-outline-info flex-grow-1">
                            <i class="bi bi-eye"></i> Voir détails
                        </a>

                        @if($family->isOwnedBy(Auth::user()))
                            <a href="{{ route('families.edit', $family) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>

                            <form action="{{ route('families.destroy', $family) }}" method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Supprimer cette famille ? Cette action est irréversible.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-12">
                    <i class="bi bi-house-door display-1 text-muted"></i>
                    <h5 class="mt-4">Vous n'avez aucune famille</h5>
                    <p class="text-muted">Créez votre première famille pour commencer à gérer vos finances.</p>
                    <a href="{{ route('families.create') }}" class="btn btn-success mt-3">Créer ma première famille</a>
                </div>
            </div>
        @endforelse
    </div>

@endsection
