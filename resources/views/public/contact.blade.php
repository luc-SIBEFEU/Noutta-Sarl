@extends('layout.app')
@section('title', 'Noutta sarl - Contact')
@section('meta_description', 'Contactez NOUTTA Sarl pour toute demande ou information.')
@section('contenu')
    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="display-3 mb-4 animated slideInDown">Contact</h1>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="#">Rubriques</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">Contact</p>
                    <h1 class="display-5 mb-4">Contactez NOUTTA Sarl</h1>
                    <p class="mb-4">Pour toute demande, utilisez le formulaire ou contactez-nous directement grâce aux coordonnées ci-dessous.</p>
                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        @include('public.partials.form-feedback')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Votre nom" required>
                                    <label for="name">Votre nom</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Votre e-mail" required>
                                    <label for="email">Votre e-mail</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Objet" required>
                                    <label for="subject">Objet</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Laissez votre message ici" id="message" name="message"
                                        style="height: 100px" required>{{ old('message') }}</textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary py-3 px-5" type="submit">Envoyer le message</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="min-height: 450px;">
                    <!-- <div class="position-relative rounded overflow-hidden h-100">
                        <iframe class="position-relative w-100 h-100"
                            src="https://www.google.com/maps?q=Ambam,Cameroun&output=embed"
                            frameborder="0" style="min-height: 450px; border:0;" allowfullscreen="" aria-hidden="false"
                            tabindex="0"></iframe>
                    </div> -->
                    <div class="position-relative rounded overflow-hidden h-100">
                        <nav>
                            <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
                                <button class="nav-link fw-semi-bold active" id="nav-story-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-story" type="button" role="tab" aria-controls="nav-story"
                                    aria-selected="true">AMBAM</button>
                                <button class="nav-link fw-semi-bold" id="nav-mission-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-mission" type="button" role="tab" aria-controls="nav-mission"
                                    aria-selected="false">KRIBI</button>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-story" role="tabpanel"
                                aria-labelledby="nav-story-tab">
                                <iframe class="position-relative w-100 h-100"
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3986.3648585091455!2d11.26844!3d2.384074!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1087d5c9b3ce2285%3A0xc1aca667d0bfa5bc!2sH%C3%94TEL%20DES%20FINANCES!5e0!3m2!1sfr!2sus!4v1798655170827!5m2!1sfr!2sus"
                            frameborder="0" style="min-height: 450px; border:0;" allowfullscreen="" loading="lazy" aria-hidden="false"
                            tabindex="0"></iframe>
                            </div>
                            <div class="tab-pane fade" id="nav-mission" role="tabpanel"
                                aria-labelledby="nav-mission-tab">
                                <iframe class="position-relative w-100 h-100"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d249.03543207881418!2d9.9065994294344!3d2.9399947802414195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1062fd87713a08cb%3A0x4f3bc0c00e2e951b!2sMEAO!5e0!3m2!1sfr!2scm!4v1798655851274!5m2!1sfr!2scm"
                            frameborder="0" style="min-height: 450px; border:0;" allowfullscreen="" loading="lazy" aria-hidden="false"
                            tabindex="0"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection