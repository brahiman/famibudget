<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FamiBudget')</title>

    <!-- Venix CSS -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/perso-style.css') }}" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Breeze / Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body data-menu-color="dark" data-sidebar="default" class="">

<div id="app-layout">

    <!-- Topbar de Venix -->
    @include('layouts.partials.topbar')

    <!-- Sidebar de Venix -->
    @include('layouts.partials.sidebar')

    <!-- Content -->
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                @yield('content')

            </div>
        </div>

        <!-- Footer Venix -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col fs-13 text-muted text-center">
                        &copy; {{ date('Y') }} FamiBudget - Gestion Budgétaire Familiale
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<!-- Scripts Venix -->
<script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/iconify-icon/iconify-icon.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

<!-- Breeze scripts -->
@vite(['resources/js/app.js'])
@stack('scripts')

<!-- Modal Nouvelle Dépense -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-semibold" id="addExpenseModalLabel">Nouvelle dépense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                @include('expenses.partials.quick-form')
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-success px-5" id="saveExpenseBtn">
                    Enregistrer la dépense
                </button>
            </div>
        </div>
    </div>
</div>

</body>
</html>
