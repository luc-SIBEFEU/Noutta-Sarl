<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>@yield('titre', 'Noutta Sarl — Votre Partenaire de Confiance')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="{{ asset('img/noutta_sarl.png') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

<header>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start , container-fluid-->
    <div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="top-bar row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <small><i class="fa fa-map-marker-alt text-primary me-2"></i>Ambam, Kribi - Cameroun</small>
                <small class="ms-4"><i class="bi bi-clock text-primary me-2"></i>08 h 00 - 18 h 00</small>
            </div>
            <div class="col-lg-6 px-5 text-end">
                <small><a href="mailto:noutta.cm@gmail.com"><i class="fa fa-envelope text-primary me-2"></i>noutta.cm@gmail.com</a></small>
                <small class="ms-4"><i class="fa fa-phone-alt text-primary me-2"></i><a href="tel:+237671223244">+237 671 223 244</a>/<a href="tel:+237696117574">+237 696 117 574</a></small>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
            <a href="{{ route('home') }}" class="navbar-brand ms-4 ms-lg-0">
                <h1 class="display-5 text-primary m-0"><img src="img/noutta_sarl.png" width="60px"> NOUTTA Sarl</h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="{{ route('home') }}" class="nav-item nav-link active">Accueil</a>
                    <a href="{{ route('about') }}" class="nav-item nav-link">À propos</a>
                    <!-- <a href="service.html" class="nav-item nav-link">Services</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Autres pages</a>
                        <div class="dropdown-menu border-light m-0">
                            <a href="project.html" class="dropdown-item">Nos solutions</a>
                            <a href="feature.html" class="dropdown-item">Nos engagements</a>
                            <a href="team.html" class="dropdown-item">Notre équipe</a>
                            <a href="testimonial.html" class="dropdown-item">Témoignages</a>
                            <a href="404.html" class="dropdown-item">Erreur 404</a>
                        </div>
                    </div> -->
                    <a href="{{ route('contact') }}" class="nav-item nav-link">Contact</a>
                </div>
                <div class="d-none d-lg-flex ms-2">
                    <a class="btn btn-light btn-sm-square rounded-circle ms-3" href="">
                        <small class="fab fa-facebook-f text-primary"></small>
                    </a>
                    <a class="btn btn-light btn-sm-square rounded-circle ms-3" href="">
                        <small class="fab fa-twitter text-primary"></small>
                    </a>
                    <a class="btn btn-light btn-sm-square rounded-circle ms-3" href="">
                        <small class="bi bi-linkedin text-primary"></small>
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>
<!-- Navbar End -->

<main>
    @yield('contenu')
</main>

<footer>
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h1 class="text-white mb-4">NOUTTA Sarl</h1>
                    <p class="mb-2" style="width: 70%; text-align : justify;">Votre partenaire pour vos paiements sécurisés et prestations Douanes et Impôts</p>
                    <div class="d-none d-lg-flex ms-2">
                    <a class="btn btn-light btn-sm-square rounded-circle ms-3" href="">
                        <small class="fab fa-facebook-f text-primary"></small>
                    </a>
                    <a class="btn btn-light btn-sm-square rounded-circle ms-3" href="">
                        <small class="fab fa-twitter text-primary"></small>
                    </a>
                    <a class="btn btn-light btn-sm-square rounded-circle ms-3" href="">
                        <small class="bi bi-linkedin text-primary"></small>
                    </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Nos bureaux</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Ambam - Hôtel des Finances</p>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Ambam - ESTLC, campus de Nkoumekeke</p>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Kribi - voisinage de la MEAO</p>
                </div>
                <!-- <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Services</h4>
                    <a class="btn btn-link" href="service.html">Paiements d'impôts et de droits</a>
                    <a class="btn btn-link" href="service.html">Frais de scolarité</a>
                    <a class="btn btn-link" href="service.html">Transport & logistique</a>
                    <a class="btn btn-link" href="service.html">Secrétariat bureautique</a>
                    <a class="btn btn-link" href="service.html">Campost Money</a>
                </div> -->
                <div class="col-lg-2 col-md-6">
                    <h4 class="text-white mb-4">Liens utiles</h4>
                    <a class="btn btn-link" href="{{ route('about') }}">À propos</a>
                    <a class="btn btn-link" href="service.html">Nos services</a>
                    <a class="btn btn-link" href="project.html">Nos solutions</a>
                    <a class="btn btn-link" href="{{ route('contact') }}">Nous contacter</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Contact</h4>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i><a class="text-light" href="tel:+237671223244">+237 671 223 244</a></p>
                    <p class="mb-2"><i class="fab fa-whatsapp me-3"></i><a class="text-light" href="tel:+237696117574">+237 696 117 574</a></p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i><a class="text-light" href="mailto:noutta.cm@gmail.com">noutta.cm@gmail.com</a></p>
                
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="border-bottom" href="{{ route('home') }}">NOUTTA Sarl</a>. Tous droits réservés.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Ambam &amp; Kribi - Cameroun
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>
</footer>

 <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>