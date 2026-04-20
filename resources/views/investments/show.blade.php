@extends('layouts.app')

@section('title', 'Détails de l\'Investissement - FamiBudget')

@section('content')

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">{{ $investment->name }}</h4>
            <p class="text-muted mb-0">{{ $investment->type_label }}</p>
        </div>
        <div>
            <a href="{{ route('investments.edit', $investment) }}" class="btn btn-primary me-2">
                <i class="bi bi-pencil me-2"></i> Modifier
            </a>
            <a href="{{ route('investments.index') }}" class="btn btn-secondary">
                ← Retour à la liste
            </a>
        </div>
    </div>

    <div class="row g-4">

        <!-- Carte principale -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Montant investi</p>
                            <h2 class="fw-bold text-primary">{{ number_format($investment->amount, 0, ',', ' ') }} XOF</h2>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Valeur actuelle</p>
                            <h2 class="fw-bold {{ $investment->current_value && $investment->current_value > $investment->amount ? 'text-success' : 'text-dark' }}">
                                @if($investment->current_value)
                                    {{ number_format($investment->current_value, 0, ',', ' ') }} XOF
                                @else
                                    Non renseignée
                                @endif
                            </h2>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="border rounded-3 p-4">
                                <p class="text-muted mb-2">Compte source</p>
                                <h5>{{ $investment->account?->name ?? '—' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded-3 p-4">
                                <p class="text-muted mb-2">Date d'investissement</p>
                                <h5>{{ $investment->investment_date->format('d F Y') }}</h5>
                            </div>
                        </div>
                    </div>

                    @if($investment->expected_return_date)
                        <div class="mt-4 border rounded-3 p-4">
                            <p class="text-muted mb-2">Date de retour prévue</p>
                            <h5>{{ $investment->expected_return_date->format('d F Y') }}</h5>
                        </div>
                    @endif

                    @if($investment->description)
                        <div class="mt-4">
                            <p class="text-muted mb-2">Description</p>
                            <p class="fs-6">{{ $investment->description }}</p>
                        </div>
                    @endif

                    @if($investment->notes)
                        <div class="mt-4">
                            <p class="text-muted mb-2">Notes supplémentaires</p>
                            <p class="fs-6">{{ $investment->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Carte latérale : Statut & Informations -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <span class="badge fs-6 px-4 py-2 {{
                            $investment->status === 'active' ? 'bg-primary' :
                            ($investment->status === 'completed' ? 'bg-success' :
                            ($investment->status === 'sold' ? 'bg-warning' : 'bg-secondary')) }}">
                            {{ $investment->status_label }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <p class="text-muted small mb-1">Type d'investissement</p>
                        <h5>{{ $investment->type_label }}</h5>
                    </div>

                    @if($investment->current_value)
                        <div class="mb-4">
                            <p class="text-muted small mb-1">Plus-value / Moins-value</p>
                            <h5 class="{{ $investment->current_value >= $investment->amount ? 'text-success' : 'text-danger' }}">
                                {{ number_format($investment->current_value - $investment->amount, 0, ',', ' ') }} XOF
                            </h5>
                        </div>
                    @endif

                    <div>
                        <a href="{{ route('investments.edit', $investment) }}" class="btn btn-outline-primary w-100 mb-2">
                            Modifier cet investissement
                        </a>
                        <form action="{{ route('investments.destroy', $investment) }}" method="POST"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet investissement ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
