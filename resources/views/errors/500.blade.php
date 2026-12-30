@extends('layout.app')
@section('title', 'Noutta sarl - Server Error')
@section('meta_description', 'Une erreur est survenue sur le serveur.')

@section('contenu')
    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="display-3 mb-4 animated slideInDown">Erreur 500</h1>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="#">Rubriques</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Erreur 500</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- 500 Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <i class="bi bi-exclamation-triangle display-1 text-primary"></i>
                    <h1 class="display-1">500</h1>
                    <h1 class="mb-4">Erreur Serveur</h1>
                    <p class="mb-4">Une erreur est survenue lors de cette operation.</p>
                    <a class="btn btn-primary py-3 px-5" href="{{ route('home') }}">Retour à l’accueil</a>
                </div>
            </div>
        </div>
    </div>
    <!-- 404 End -->

@endsection