@extends('layouts.guest')

@section('title', 'Connexion - FamiBudget')

@section('content')

    <div class="account-page">
        <div class="container-fluid p-0">
            <div class="row g-0 px-3 py-3 vh-100">

                <!-- Partie gauche : Image + Témoignages -->
                <div class="col-xl-6 col-lg-6 col-md-6 d-md-block d-none body-color justify-content-center align-items-center rounded-4">
                    <div class="text-center px-4">
                            <div class="swiper-wrapper">

                                <div class="swiper-slide">
                                    <div class="carousel-images mb-5">
                                        <img src="{{ asset('assets/images/auth/login_first.svg') }}" alt="Login" class="img-fluid">
                                    </div>
                                    <p class="prelead mb-2 text-white">
                                        "FamiBudget a simplifié la gestion de nos finances familiales. Nous voyons enfin où va notre argent !"
                                    </p>
                                    <h4 class="mb-1 fs-16 text-white">Brahiman BOURGOU</h4>
                                    <p class="mb-0 text-white-50">Chef de famille</p>
                                </div>




                        </div>
                    </div>
                </div>

                <!-- Partie droite : Formulaire -->
                <div class="col-xl-6 col-lg-6 col-md-6 d-flex justify-content-center align-items-center">
                    <div class="col-xl-8 mx-auto">

                        <div class="mb-4 text-start">
                            <div class="auth-brand">
                                <a href="{{ route('dashboard') }}">
                                <span class="logo-lg">
                                    <i class="bi bi-piggy-bank-fill fs-3 text-success"></i>
                                    <span class="fw-bold ms-2">FamiBudget</span>
                                </span>
                                </a>
                            </div>
                        </div>

                        <div class="auth-title-section mb-4 text-start">
                            <h4 class="text-dark fw-medium mb-2">Bienvenue</h4>
                            <p class="text-muted fs-14 mb-0">Connectez-vous pour accéder à vos finances familiales</p>
                        </div>

                        <div class="card mb-0 shadow-none border">
                            <div class="card-body p-lg-4">

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input id="email" type="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               name="email" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label">Mot de passe</label>
                                        <input id="password" type="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               name="password" required>
                                        @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-between mb-4">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                                        </div>
                                        <a href="{{ route('password.request') }}" class="text-muted fs-14">Mot de passe oublié ?</a>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary fw-semibold py-2">
                                            Se connecter
                                        </button>
                                    </div>
                                </form>

                                <div class="text-center mt-4">
                                    <p class="mb-0 text-muted">
                                        Vous n'avez pas de compte ?
                                        <a href="{{ route('register') }}" class="text-primary fw-medium">Créer un compte</a>
                                    </p>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/libs/swiper/swiper-bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.testi-swiper', {
                loop: true,
                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                },
                effect: 'fade',
                fadeEffect: { crossFade: true }
            });
        });
    </script>
@endpush
