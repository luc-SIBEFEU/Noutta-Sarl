@extends('layout.app')

@section('contenu')
    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel-1.jpg" alt="Illustration">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-8">
                                    <p
                                        class="d-inline-block border border-white rounded text-primary fw-semi-bold py-1 px-3 animated slideInDown">
                                        Bienvenue chez NOUTTA Sarl</p>
                                    <h1 class="display-1 mb-4 animated slideInDown">Vos démarches fiscales, notre priorité
                                    </h1>
                                    <a href="{{ route('about') }}" class="btn btn-primary py-3 px-5 animated slideInDown">Découvrir</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-2.jpg" alt="Illustration">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-lg-7">
                                    <p
                                        class="d-inline-block border border-white rounded text-primary fw-semi-bold py-1 px-3 animated slideInDown">
                                        Bienvenue chez NOUTTA Sarl</p>
                                    <h1 class="display-1 mb-4 animated slideInDown">Des services fiables à vos côtés</h1>
                                    <a href="{{ route('about') }}" class="btn btn-primary py-3 px-5 animated slideInDown">Découvrir</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4 align-items-end mb-4">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid rounded" src="img/about.jpg">
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">À propos de NOUTTA Sarl</p>
                    <h1 class="display-5 mb-4">Des solutions pratiques pour vos démarches quotidiennes</h1>
                    <p class="mb-4">NOUTTA Sarl accompagne particuliers, entreprises et étudiants avec des services fiables à Ambam et à Kribi.</p>
                    <div class="border rounded p-4">
                        <nav>
                            <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
                                <button class="nav-link fw-semi-bold active" id="nav-story-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-story" type="button" role="tab" aria-controls="nav-story"
                                    aria-selected="true">Notre histoire</button>
                                <button class="nav-link fw-semi-bold" id="nav-mission-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-mission" type="button" role="tab" aria-controls="nav-mission"
                                    aria-selected="false">Notre mission</button>
                                <button class="nav-link fw-semi-bold" id="nav-vision-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-vision" type="button" role="tab" aria-controls="nav-vision"
                                    aria-selected="false">Notre vision</button>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-story" role="tabpanel"
                                aria-labelledby="nav-story-tab">
                                <p>Depuis 2015, NOUTTA Sarl accompagne particuliers, entreprises et étudiants avec des services fiables en vue de simplifier leurs démarches fiscales.</p>
                                <p class="mb-0">Créée par Mr. NOUTTA TCHOUNDJEN DERRICK HERMAN, NOUTTA Sarl s'engage à fournir des solutions fiscales efficaces et adaptées à chaque client.</p>
                            </div>
                            <div class="tab-pane fade" id="nav-mission" role="tabpanel"
                                aria-labelledby="nav-mission-tab">
                                <p>NOUTTA Sarl propose des prestations accessibles et adaptées aux besoins des particuliers, entreprises et établissements.</p>
                                <p class="mb-0">Nous facilitons vos démarches grâce à des équipes présentes à Ambam et à Kribi.</p>
                            </div>
                            <div class="tab-pane fade" id="nav-vision" role="tabpanel" aria-labelledby="nav-vision-tab">
                                <p>Nous sommes convaincus qu'une conformité fiscale est nécessaire pour exercer librement sur le territoire camerounais.</p>
                                <p class="mb-0">Nos services supplémentaires sont conçus pour répondre à vos besoins spécifiques.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border rounded p-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="row g-4">
                    <div class="col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                        <div class="h-100">
                            <div class="d-flex">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-times text-white"></i>
                                </div>
                                <div class="ps-3">
                                    <h4>Prix transparents</h4>
                                    <span>Des tarifs clairement communiqués avant chaque prestation.</span>
                                </div>
                                <div class="border-end d-none d-lg-block"></div>
                            </div>
                            <div class="border-bottom mt-4 d-block d-lg-none"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                        <div class="h-100">
                            <div class="d-flex">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-users text-white"></i>
                                </div>
                                <div class="ps-3">
                                    <h4>Accompagnement disponible</h4>
                                    <span>Suivi de votre situation fiscale.</span>
                                </div>
                                <div class="border-end d-none d-lg-block"></div>
                            </div>
                            <div class="border-bottom mt-4 d-block d-lg-none"></div>
                        </div>
                    </div>
                    <div class="col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                        <div class="h-100">
                            <div class="d-flex">
                                <div class="flex-shrink-0 btn-lg-square rounded-circle bg-primary">
                                    <i class="fa fa-phone text-white"></i>
                                </div>
                                <div class="ps-3">
                                    <h4>Contact</h4>
                                    <span>Nous sommes joignables par apples, mails, whatsApp ou sms.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Facts Start -->
    <div class="container-fluid facts my-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <i class="fa fa-users fa-3x text-white mb-3"></i>
                    <h1 class="display-4 text-white" data-toggle="counter-up">1234</h1>
                    <span class="fs-5 text-white">Clients accompagnés</span>
                    <hr class="bg-white w-25 mx-auto mb-0">
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <i class="fa fa-check fa-3x text-white mb-3"></i>
                    <h1 class="display-4 text-white" data-toggle="counter-up">1234</h1>
                    <span class="fs-5 text-white">Prestations réalisées</span>
                    <hr class="bg-white w-25 mx-auto mb-0">
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <i class="fa fa-users-cog fa-3x text-white mb-3"></i>
                    <h1 class="display-4 text-white" data-toggle="counter-up">1234</h1>
                    <span class="fs-5 text-white">Équipe dédiée</span>
                    <hr class="bg-white w-25 mx-auto mb-0">
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <i class="fa fa-award fa-3x text-white mb-3"></i>
                    <h1 class="display-4 text-white" data-toggle="counter-up">1234</h1>
                    <span class="fs-5 text-white">Distinctions obtenues</span>
                    <hr class="bg-white w-25 mx-auto mb-0">
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
    <div class="container-xxl feature py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">Nos engagements</p>
                    <h1 class="display-5 mb-4">Pourquoi choisir NOUTTA Sarl ?</h1>
                    <p class="mb-4">NOUTTA Sarl facilite vos démarches administratives et scolaires, et propose aussi des services de transport, de logistique et de secrétariat bureautique.</p>
                    <a class="btn btn-primary py-3 px-5" href="about.html">En savoir plus</a>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="row g-4">
                                <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                                    <div class="feature-box border rounded p-4">
                                        <i class="fa fa-check fa-3x text-primary mb-3"></i>
                                        <h4 class="mb-3">Démarches simplifiées</h4>
                                        <p class="mb-0">Nous vous accompagnons pour le paiement des impôts et des droits de douane.</p>
                                    </div>
                                </div>
                                <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                                    <div class="feature-box border rounded p-4">
                                        <i class="fa fa-check fa-3x text-primary mb-3"></i>
                                        <h4 class="mb-3">Services de proximité</h4>
                                        <p class="mb-0">Retrouvez nos bureaux à Ambam et à Kribi pour obtenir un accompagnement adapté.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 wow fadeIn" data-wow-delay="0.7s">
                            <div class="feature-box border rounded p-4">
                                <i class="fa fa-check fa-3x text-primary mb-3"></i>
                                <h4 class="mb-3">Paiements sécurisés</h4>
                                <p class="mb-0">Réglez vos frais scolaires et droits universitaires via Campost Money.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Service Start -->
    <div class="container-xxl service py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">Nos services</p>
                <h1 class="display-5 mb-5">Des prestations pratiques à Ambam et à Kribi</h1>
            </div>
            <div class="row g-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="col-lg-4">
                    <div class="nav nav-pills d-flex justify-content-between w-100 h-125 me-4">
                        <button class="nav-link w-100 d-flex align-items-center text-start border p-4 mb-4 active"
                            data-bs-toggle="pill" data-bs-target="#home-service-1" type="button">
                            <h5 class="m-0"><i class="fa fa-bars text-primary me-3"></i>Impôts et douanes</h5>
                        </button>
                        <button class="nav-link w-100 d-flex align-items-center text-start border p-4 mb-4"
                            data-bs-toggle="pill" data-bs-target="#home-service-2" type="button">
                            <h5 class="m-0"><i class="fa fa-bars text-primary me-3"></i>Frais scolaires et universitaires</h5>
                        </button>
                        <button class="nav-link w-100 d-flex align-items-center text-start border p-4 mb-4"
                            data-bs-toggle="pill" data-bs-target="#home-service-3" type="button">
                            <h5 class="m-0"><i class="fa fa-bars text-primary me-3"></i>Transport et logistique</h5>
                        </button>
                        <button class="nav-link w-100 d-flex align-items-center text-start border p-4 mb-4"
                            data-bs-toggle="pill" data-bs-target="#home-service-4" type="button">
                            <h5 class="m-0"><i class="fa fa-bars text-primary me-3"></i>Secrétariat bureautique</h5>
                        </button>
                        <button class="nav-link w-100 d-flex align-items-center text-start border p-4 mb-0"
                            data-bs-toggle="pill" data-bs-target="#home-service-5" type="button">
                            <h5 class="m-0"><i class="fa fa-bars text-primary me-3"></i>Informatique</h5>
                        </button>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content w-100">
                        <div class="tab-pane fade show active" id="home-service-1">
                            <div class="row g-4">
                                <div class="col-md-6" style="min-height: 350px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute rounded w-100 h-100" src="img/service-1.jpg" style="object-fit: cover;" alt="Paiements administratifs">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h3 class="mb-4">Paiement des impôts et droits de douane</h3>
                                    <p class="mb-4">NOUTTA Sarl vous accompagne dans le règlement de vos obligations fiscales et douanières.</p>
                                    <p><i class="fa fa-check text-primary me-3"></i>Accompagnement dans vos démarches</p>
                                    <p><i class="fa fa-check text-primary me-3"></i>Service disponible à Ambam et à Kribi</p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="home-service-2">
                            <div class="row g-4">
                                <div class="col-md-6" style="min-height: 350px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute rounded w-100 h-100" src="img/service-2.jpg" style="object-fit: cover;" alt="Frais de scolarité">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h3 class="mb-4">Frais de scolarité et droits universitaires</h3>
                                    <p class="mb-4">Payez vos frais de scolarité du secondaire et vos droits universitaires, notamment ceux de l’Université d’Ebolowa.</p>
                                    <p><i class="fa fa-check text-primary me-3"></i>Paiements sécurisés via Campost Money</p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="home-service-3">
                            <div class="row g-4">
                                <div class="col-md-6" style="min-height: 350px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute rounded w-100 h-100" src="img/service-3.jpg" style="object-fit: cover;" alt="Transport et logistique">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h3 class="mb-4">Transport et logistique</h3>
                                    <p class="mb-4">NOUTTA Sarl propose des services de transport et de logistique adaptés à vos besoins.</p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="home-service-4">
                            <div class="row g-4">
                                <div class="col-md-6" style="min-height: 350px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute rounded w-100 h-100" src="img/service-4.jpg" style="object-fit: cover;" alt="Secrétariat bureautique">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h3 class="mb-4">Secrétariat bureautique</h3>
                                    <p class="mb-4">Bénéficiez de prestations de secrétariat bureautique et de paiements sécurisés via Campost Money.</p>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="home-service-5">
                            <div class="row g-4">
                                <div class="col-md-6" style="min-height: 350px;">
                                    <div class="position-relative h-100">
                                        <img class="position-absolute rounded w-100 h-100" src="img/service-5.jpeg" style="object-fit: cover;" alt="Informatique">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h3 class="mb-4">Solutions digitales</h3>
                                    <p class="mb-4">NOUTTA Sarl vous aide à concevoir et mettre en œuvre des solutions digitales pour votre entreprise.</p>
                                    <p><i class="fa fa-check text-primary me-3"></i>Hébergement de données sécurisé</p>
                                    <p><i class="fa fa-check text-primary me-3"></i>Reférencement en ligne</p>
                                    <p><i class="fa fa-check text-primary me-3"></i>Applications web personnalisées</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Callback Start -->
    <div class="container-fluid callback my-5 pt-5">
        <div class="container pt-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="bg-white border rounded p-4 p-sm-5 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                            <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">Contactez-nous
                            </p>
                            <h1 class="display-5 mb-5">Demandez à être rappelé</h1>
                        </div>
                        <form method="POST" action="{{ route('contact.send') }}">
                            @csrf
                            @include('public.partials.form-feedback')
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="callback-name" name="name" value="{{ old('name') }}" placeholder="Votre nom" required>
                                    <label for="callback-name">Votre nom</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="mail" name="email" value="{{ old('email') }}" placeholder="Votre e-mail" required>
                                    <label for="mail">Votre e-mail</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="mobile" name="phone" value="{{ old('phone') }}" placeholder="Votre téléphone">
                                    <label for="mobile">Votre téléphone</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="callback-subject" name="subject" value="{{ old('subject') }}" placeholder="Objet" required>
                                    <label for="subject">Objet</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="callback-message" class="form-label">Message</label>
                                <textarea class="form-control" placeholder="Laissez votre message ici" id="callback-message" name="message"
                                    style="height: 100px" required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button class="btn btn-primary w-100 py-3" type="submit">Envoyer la demande</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Callback End -->


    <!-- Partners Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3"> Nos partenaires </p> <!--Our Projects</p>-->
                <h1 class="display-5 mb-5">Les établissements avec lesquels nous collaborons</h1>
            </div>
            <div class="owl-carousel project-carousel wow fadeInUp" data-wow-delay="0.3s">
                <div class="project-item pe-5 pb-5">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="img/campost.png" alt="">
                        <a href=""><i class="fa fa-link fa-3x text-primary"></i></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">Campost Money</h4>
                    </div>
                </div>
                <div class="project-item pe-5 pb-5">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="img/dgi.png" alt="">
                        <a href=""><i class="fa fa-link fa-3x text-primary"></i></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">Impôts</h4>
                    </div>
                </div>
                <div class="project-item pe-5 pb-5">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="img/douanes.jpeg" alt="">
                        <a href=""><i class="fa fa-link fa-3x text-primary"></i></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">Douanes camerounaises</h4>
                    </div>
                </div>
                <div class="project-item pe-5 pb-5">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="img/ueb.png" alt="">
                        <a href=""><i class="fa fa-link fa-3x text-primary"></i></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">Université d’Ebolowa</h4>
                    </div>
                </div>
                <div class="project-item pe-5 pb-5">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="img/ens.png" alt="">
                        <a href=""><i class="fa fa-link fa-3x text-primary"></i></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">MINESEC</h4>
                    </div>
                </div>
                <div class="project-item pe-5 pb-5">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="img/estlc.png" alt="">
                        <a href=""><i class="fa fa-link fa-3x text-primary"></i></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">ESTLC</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Partners End -->

    <!-- Témoignages Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">Témoignages</p>
                <h1 class="display-5 mb-5">Ce que nos clients disent</h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.3s">
                <div class="testimonial-item">
                    <div class="testimonial-text border rounded p-4 pt-5 mb-5">
                        <div class="btn-square bg-white border rounded-circle">
                            <i class="fa fa-quote-right fa-2x text-primary"></i>
                        </div>
                        NOUTTA Sarl simplifie les démarches administratives avec un accompagnement clair et fiable.
                    </div>
                    <img class="rounded-circle mb-3" src="img/testimonial-1.jpg" alt="">
                    <h4>Nos clients</h4>
                    <span>Particulier ou entreprise</span>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-text border rounded p-4 pt-5 mb-5">
                        <div class="btn-square bg-white border rounded-circle">
                            <i class="fa fa-quote-right fa-2x text-primary"></i>
                        </div>
                        NOUTTA Sarl simplifie les démarches administratives avec un accompagnement clair et fiable.
                    </div>
                    <img class="rounded-circle mb-3" src="img/testimonial-2.jpg" alt="">
                    <h4>Nos clients</h4>
                    <span>Particulier ou entreprise</span>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-text border rounded p-4 pt-5 mb-5">
                        <div class="btn-square bg-white border rounded-circle">
                            <i class="fa fa-quote-right fa-2x text-primary"></i>
                        </div>
                        NOUTTA Sarl simplifie les démarches administratives avec un accompagnement clair et fiable.
                    </div>
                    <img class="rounded-circle mb-3" src="img/testimonial-3.jpg" alt="">
                    <h4>Nos clients</h4>
                    <span>Particulier ou entreprise</span>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-text border rounded p-4 pt-5 mb-5">
                        <div class="btn-square bg-white border rounded-circle">
                            <i class="fa fa-quote-right fa-2x text-primary"></i>
                        </div>
                        NOUTTA Sarl simplifie les démarches administratives avec un accompagnement clair et fiable.
                    </div>
                    <img class="rounded-circle mb-3" src="img/testimonial-4.jpg" alt="">
                    <h4>Nos clients</h4>
                    <span>Particulier ou entreprise</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Témoignages End -->
@endsection
