<!-- Sidebar Start -->
<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>
        <div id="sidebar-menu">

            <!-- Logo -->
            <div class="logo-box">
                <a href="{{ route('dashboard') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <i class="bi bi-piggy-bank-fill fs-4 text-primary"></i>
                    </span>
                    <span class="logo-lg fw-bold">
                        <i class="bi bi-piggy-bank-fill fs-4 text-primary"></i> FamiBudget
                    </span>
                </a>
            </div>

            <!-- Sélecteur de Famille -->
            @if(Auth::user()->families()->count() > 1)
                <div class="px-3 mt-3 mb-4">
                    <small class="text-light px-2">FAMILLE ACTUELLE</small>
                    <select class="form-select form-select-sm mt-2" onchange="window.location=this.value">
                        @foreach(Auth::user()->families as $fam)
                            <option value="{{ route('dashboard') }}"
                                {{ ($fam->id === ($family->id ?? 0)) ? 'selected' : '' }}>
                                {{ $fam->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <ul id="side-navbar" class="mt-2">

                <li class="menu-title">Principal</li>

                <li>
                    <a href="{{ route('dashboard') }}" class="tp-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:home-2-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Tableau de bord </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('families.index') }}" class="tp-link {{ request()->routeIs('families.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:house-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Mes Familles </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('members.index') }}" class="tp-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:users-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Membres </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('categories.index') }}" class="tp-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:folder-with-files-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Catégories </span>
                    </a>
                </li>

                <li class="menu-title mt-4">Finances</li>

                <!-- Dépenses -->
                <li>
                <a href="{{ route('expenses.index') }}" class="tp-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:receipt-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                    <span class="sidebar-text"> Dépenses </span>
                </a>
                </li>
                <!-- Revenus -->
                <li>
                    <a href="{{ route('incomes.index') }}" class="tp-link {{ request()->routeIs('incomes.*') ? 'active' : '' }}">
                         <span class="nav-icon">
                            <iconify-icon icon="solar:money-bag-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Revenus </span>
                    </a>
                </li>

                <!-- Prêts & Dettes -->
                <li>
                    <a href="{{ route('loans.index') }}" class="tp-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:hand-money-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Prêts & Dettes </span>
                    </a>
                </li>

                <!-- Investissements & Épargnes -->
                <li>
                    <a href="{{ route('investments.index') }}" class="tp-link {{ request()->routeIs('investments.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:chart-2-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Investissements & Épargnes </span>
                    </a>
                </li>

                <!-- Budgets (icône corrigée) -->
                <li>
                    <a href="{{ route('budgets.index') }}" class="tp-link {{ request()->routeIs('budgets.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:wallet-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Budgets </span>
                    </a>
                </li>

                <li class="menu-title mt-4">Outils</li>

                <li>
                    <a href="{{ route('users.index') }}" class="tp-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <span class="nav-icon">
                            <iconify-icon icon="solar:user-bold-duotone" width="20" height="20"></iconify-icon>
                        </span>
                        <span class="sidebar-text"> Utilisateurs </span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- Sidebar End -->
