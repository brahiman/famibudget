@extends('layouts.app')

@section('title', 'Tableau de bord - FamiBudget')

@section('content')

    @php
        $family = Auth::user()->ownedFamily ?? Auth::user()->member?->family;

        if (!$family) {
            $family = \App\Models\Family::first();
        }

        $currentMonth = now()->month;
        $currentYear  = now()->year;

        // Statistiques du mois
        $totalExpenses = \App\Models\Transaction::where('family_id', $family?->id)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $currentYear)
            ->whereMonth('transaction_date', $currentMonth)
            ->sum('amount');

        $totalIncomes = \App\Models\Transaction::where('family_id', $family?->id)
            ->where('type', 'income')
            ->whereYear('transaction_date', $currentYear)
            ->whereMonth('transaction_date', $currentMonth)
            ->sum('amount');

        $totalBudget = \App\Models\Budget::where('family_id', $family?->id)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->sum('amount');

        $budgetRemaining = $totalBudget - $totalExpenses;

        $activeMembersCount = \App\Models\Member::where('family_id', $family?->id)
            ->where('is_active', true)
            ->count();

        // Total des dépenses prévues (nouveau widget)
        $totalPlannedExpenses = \App\Models\PlannedExpense::where('family_id', $family?->id)
            ->where('status', 'pending')
            ->sum('amount');

        // Mouvements récents
        $recentTransactions = \App\Models\Transaction::with(['category', 'member'])
            ->where('family_id', $family?->id)
            ->orderBy('transaction_date', 'desc')
            ->take(8)
            ->get();

        // Progression des budgets
        $categoryProgress = \App\Models\Budget::with('category')
            ->where('family_id', $family?->id)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->get()
            ->map(function ($budget) use ($currentYear, $currentMonth) {
                $spent = \App\Models\Transaction::where('family_id', $budget->family_id)
                    ->where('category_id', $budget->category_id)
                    ->whereYear('transaction_date', $currentYear)
                    ->whereMonth('transaction_date', $currentMonth)
                    ->where('type', 'expense')
                    ->sum('amount');

                $percentage = $budget->amount > 0 ? round(($spent / $budget->amount) * 100) : 0;

                return [
                    'name'       => $budget->category->name ?? 'Inconnu',
                    'budget'     => $budget->amount,
                    'spent'      => $spent,
                    'percentage' => $percentage,
                    'color'      => $budget->category->color ?? '#6b7280'
                ];
            });

        $members = $family?->members ?? [];
    @endphp

    <div class="py-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-semibold mb-1">Bonjour, {{ Auth::user()->name }} !</h4>
            <p class="text-muted">Voici un aperçu complet de vos finances familiales.</p>
        </div>

        <button class="btn btn-success rounded-pill px-4 py-2" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="bi bi-plus-circle me-2"></i> Nouvelle dépense
        </button>
    </div>

    <!-- Cartes statistiques améliorées -->
    <div class="row g-4 mb-5">
        <!-- Dépenses ce mois -->
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Dépenses ce mois</p>
                            <h4 class="fw-bold mb-0 text-danger">{{ number_format($totalExpenses, 0, ',', ' ') }} XOF</h4>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-wallet2 fs-1 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenus ce mois -->
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Revenus ce mois</p>
                            <h4 class="fw-bold text-success mb-0">{{ number_format($totalIncomes, 0, ',', ' ') }} XOF</h4>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-cash-stack fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Budget restant -->
        <div class="col-lg-3 col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Budget restant</p>
                            <h4 class="fw-bold {{ $budgetRemaining >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                                {{ number_format(max($budgetRemaining, 0), 0, ',', ' ') }} XOF
                            </h4>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-piggy-bank fs-1 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NOUVEAU : Total des prévisions -->
        <div class="col-lg-3 col-md-6">
            <div class="card h-100 border-warning">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Dépenses prévues</p>
                            <h4 class="fw-bold text-warning mb-0">
                                {{ number_format($totalPlannedExpenses, 0, ',', ' ') }} XOF
                            </h4>
                            <small class="text-muted">À venir</small>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-calendar-check fs-1 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Dépenses Prévues à venir (améliorée) -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-check me-2"></i> Prochaines Dépenses Prévues
                    </h5>
                    <a href="{{ route('planned-expenses.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body p-0">
                    @php
                        $upcomingPlanned = \App\Models\PlannedExpense::with('category')
                            ->where('family_id', $family?->id)
                            ->where('planned_date', '>=', now())
                            ->where('status', 'pending')
                            ->orderBy('planned_date')
                            ->take(6)
                            ->get();
                    @endphp

                    @if($upcomingPlanned->isEmpty())
                        <div class="text-center py-6 text-muted">
                            Aucune dépense prévue dans les prochains mois.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>Dépense</th>
                                    <th>Catégorie</th>
                                    <th>Date</th>
                                    <th class="text-end">Montant</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($upcomingPlanned as $item)
                                    <tr>
                                        <td class="fw-medium">{{ $item->name }}</td>
                                        <td>
                                                <span class="badge" style="background-color: {{ $item->category->color ?? '#6b7280' }}20; color: {{ $item->category->color ?? '#6b7280' }}">
                                                    {{ $item->category->name }}
                                                </span>
                                        </td>
                                        <td class="text-muted">{{ $item->planned_date->format('d M Y') }}</td>
                                        <td class="text-end fw-bold text-danger">
                                            {{ number_format($item->amount, 0, ',', ' ') }} XOF
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <!-- Widget Investissements & Épargnes -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up-arrow me-2 text-primary"></i>
                        Investissements & Épargnes
                    </h5>
                    <a href="{{ route('investments.index') }}" class="btn btn-sm btn-outline-primary">
                        Voir tout
                    </a>
                </div>
                <div class="card-body">

                    @php
                        $totalInvested = \App\Models\Investment::where('family_id', $family?->id)->sum('amount');
                        $activeInvestmentsCount = \App\Models\Investment::where('family_id', $family?->id)
                            ->where('status', 'active')
                            ->count();

                        $upcomingInvestments = \App\Models\Investment::with('account')
                            ->where('family_id', $family?->id)
                            ->where('status', 'active')
                            ->whereNotNull('expected_return_date')
                            ->where('expected_return_date', '<=', now()->addMonths(6))
                            ->orderBy('expected_return_date')
                            ->take(3)
                            ->get();
                    @endphp

                    <div class="row text-center mb-4">
                        <div class="col-4 border-end">
                            <h3 class="fw-bold text-primary mb-0">{{ number_format($totalInvested, 0, ',', ' ') }}</h3>
                            <small class="text-muted">XOF investis au total</small>
                        </div>
                        <div class="col-4 border-end">
                            <h3 class="fw-bold text-success mb-0">{{ $activeInvestmentsCount }}</h3>
                            <small class="text-muted">Investissements en cours</small>
                        </div>
                        <div class="col-4">
                            <h3 class="fw-bold {{ $upcomingInvestments->count() > 0 ? 'text-warning' : 'text-muted' }} mb-0">
                                {{ $upcomingInvestments->count() }}
                            </h3>
                            <small class="text-muted">À échéance dans < 6 mois</small>
                        </div>
                    </div>

                    @if($upcomingInvestments->isNotEmpty())
                        <h6 class="small text-muted mb-3">Prochains retours / échéances :</h6>
                        <ul class="list-unstyled">
                            @foreach($upcomingInvestments as $inv)
                                <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <div>
                                        <strong>{{ $inv->name }}</strong><br>
                                        <small class="text-muted">{{ $inv->account?->name }}</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold">{{ number_format($inv->amount, 0, ',', ' ') }} XOF</div>
                                        <small class="text-muted">le {{ $inv->expected_return_date->format('d/m/Y') }}</small>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-center py-4 text-muted">
                            Aucun investissement avec échéance proche.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Onglets -->
    <div class="card">
        <div class="card-body">

            <ul class="nav nav-pills nav-justified bg-light rounded-3 p-1 mb-4" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" data-bs-toggle="tab" href="#movements" role="tab">
                        <i class="bi bi-arrow-left-right me-2"></i> Mouvements récents
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#budgets" role="tab">
                        <i class="bi bi-pie-chart me-2"></i> Progression du budget
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#members" role="tab">
                        <i class="bi bi-people me-2"></i> Membres
                    </a>
                </li>
            </ul>

            <div class="tab-content">

                <!-- Mouvements récents (Dépenses + Revenus) -->
                <div class="tab-pane fade show active" id="movements">
                    @if($recentTransactions->isEmpty())
                        <p class="text-center text-muted py-8">Aucun mouvement enregistré pour le moment.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Catégorie</th>
                                    <th>Description</th>
                                    <th class="text-end">Montant</th>
                                    <th>Membre</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentTransactions as $t)
                                    <tr>
                                        <td>{{ $t->transaction_date->format('d/m/Y') }}</td>
                                        <td>
                                                <span class="badge" style="background-color: {{ $t->category->color ?? '#6b7280' }}20; color: {{ $t->category->color ?? '#6b7280' }}">
                                                    {{ $t->category->name }}
                                                </span>
                                        </td>
                                        <td>{{ $t->description }}</td>
                                        <td class="text-end fw-medium">
                                            @if($t->type === 'income')
                                                <span class="text-success">+{{ number_format($t->amount, 0, ',', ' ') }} XOF</span>
                                            @else
                                                <span class="text-danger">-{{ number_format($t->amount, 0, ',', ' ') }} XOF</span>
                                            @endif
                                        </td>
                                        <td>{{ $t->member?->name ?? '—' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Progression du budget -->
                <div class="tab-pane fade" id="budgets">
                    @if($categoryProgress->isEmpty())
                        <p class="text-center text-muted py-8">Aucun budget défini pour ce mois.</p>
                    @else
                        <div class="row g-4">
                            @foreach($categoryProgress as $prog)
                                <div class="col-md-6">
                                    <div class="p-4 border rounded-3">
                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="fw-medium">{{ $prog['name'] }}</span>
                                            <span class="fw-bold" style="color: {{ $prog['color'] }}">{{ $prog['percentage'] }}%</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar"
                                                 style="width: {{ min($prog['percentage'], 100) }}%; background-color: {{ $prog['color'] }};">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between text-xs mt-2 text-muted">
                                            <span>Dépensé : {{ number_format($prog['spent'], 0, ',', ' ') }} XOF</span>
                                            <span>Budget : {{ number_format($prog['budget'], 0, ',', ' ') }} XOF</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Membres -->
                <div class="tab-pane fade" id="members">
                    @if($members->isEmpty())
                        <p class="text-center text-muted py-8">Aucun membre trouvé.</p>
                    @else
                        <div class="row g-4">
                            @foreach($members as $member)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="text-center p-4 border rounded-3">
                                        <div class="mx-auto mb-3 rounded-circle overflow-hidden" style="width: 80px; height: 80px; border: 3px solid #e5e7eb;">
                                            <div class="w-100 h-100 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center fs-3 fw-bold">
                                                {{ substr($member->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <h6 class="mb-1">{{ $member->name }}</h6>
                                        <p class="text-muted small">{{ ucfirst($member->role ?? 'Membre') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

@endsection
