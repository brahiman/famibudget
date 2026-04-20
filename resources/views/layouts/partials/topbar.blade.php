<!-- Topbar Start - Version Professionnelle FamiBudget -->
<div class="topbar-custom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">

            <!-- Left Side -->
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                <li>
                    <button type="button" class="button-toggle-menu nav-link">
                        <iconify-icon icon="solar:hamburger-menu-linear" class="fs-22 align-middle"></iconify-icon>
                    </button>
                </li>

                <!-- Logo + Famille courante -->
                <li class="d-none d-lg-flex align-items-center ms-3">
                    <i class="bi bi-piggy-bank-fill fs-4 text-success me-2"></i>
                    <span class="fw-bold fs-5">FamiBudget</span>
                </li>

                <!-- Sélecteur de Famille (si plusieurs familles) -->
                @if(Auth::user()->families()->count() > 1)
                    <li class="ms-4 d-none d-md-block">
                        <select class="form-select form-select-sm" style="min-width: 180px;" onchange="window.location=this.value">
                            @foreach(Auth::user()->families as $fam)
                                <option value="{{ route('dashboard') }}"
                                    {{ ($fam->id === ($family->id ?? 0)) ? 'selected' : '' }}>
                                    {{ $fam->name }}
                                </option>
                            @endforeach
                        </select>
                    </li>
                @endif
            </ul>

            <!-- Right Side -->
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center gap-3">

                <!-- Bouton Ajouter une dépense (style identique à ton image originale) -->
                <li>
                    <button class="btn btn-success rounded-pill px-4 py-2 fw-medium"
                            data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                        <i class="bi bi-plus-circle me-2"></i> Nouvelle dépense
                    </button>
                </li>

                <!-- Dark / Light Mode -->
                <li class="d-none d-sm-flex">
                    <button type="button" class="btn nav-link" id="light-dark-mode">
                        <iconify-icon icon="solar:sun-2-bold-duotone" class="fs-22 dark-mode"></iconify-icon>
                        <iconify-icon icon="solar:moon-bold-duotone" class="fs-22 light-mode"></iconify-icon>
                    </button>
                </li>

                <!-- Notifications -->
                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                        <iconify-icon icon="solar:bell-bing-bold-duotone" class="fs-22"></iconify-icon>
                        <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-lg">
                        <div class="dropdown-header">Notifications</div>
                        <a class="dropdown-item" href="#">Nouvelle dépense ajoutée par Marie</a>
                        <a class="dropdown-item" href="#">Budget Transport presque épuisé</a>
                    </div>
                </li>

                <!-- Profil Utilisateur -->
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" href="#">
                        <img src="{{ asset('assets/images/users/avatar/avatar-07.svg') }}"
                             alt="Profil" class="rounded-circle me-2" width="36" height="36">
                        <span class="d-none d-md-inline fw-medium">{{ Auth::user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <a class="dropdown-item" href="{{ route('profile.password.edit') }}">
                            <i class="bi bi-key me-2"></i> Changer mon mot de passe
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-gear me-2"></i> Paramètres
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                        </a>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- Topbar End -->
