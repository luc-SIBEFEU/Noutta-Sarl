@extends('layout.app')
@section('title', 'Noutta sarl - Stages')
@section('meta_description', 'Découvrez les stages chez NOUTTA Sarl et envoyez votre candidature.')
@section('contenu')
    <div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <h1 class="display-3 mb-4 animated slideInDown">Stages</h1>
            <nav aria-label="Fil d’Ariane">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Stages</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 justify-content-center">
                <div class="col-lg-7">
                    <p class="d-inline-block border rounded text-primary fw-semi-bold py-1 px-3">Rejoignez-nous</p>
                    <h2 class="display-6 mb-4">Nos domaines de compétences</h2>
                    <div class="row g-3 mb-5">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 h-100">
                                <i class="fa fa-truck text-primary me-2" aria-hidden="true"></i>
                                Transport &amp; logistique
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 h-100">
                                <i class="fa fa-file-invoice text-primary me-2" aria-hidden="true"></i>
                                Prestations en douanes et impôts
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 h-100">
                                <i class="fa fa-keyboard text-primary me-2" aria-hidden="true"></i>
                                Secrétariat bureautique
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 h-100">
                                <i class="fa fa-laptop text-primary me-2" aria-hidden="true"></i>
                                Informatique
                            </div>
                        </div>
                    </div>
                    <h2 class="display-5 mb-4">Postuler pour un stage</h2>
                    <p class="mb-4">Vous souhaitez acquérir une expérience professionnelle avec NOUTTA Sarl ? Envoyez-nous votre candidature et joignez votre CV au format PDF, DOC ou DOCX (2 Mo maximum).</p>

                    @include('public.partials.form-feedback')

                    <form method="POST" action="{{ route('stages.apply') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="applicant-name" name="name" value="{{ old('name') }}" placeholder="Nom complet" required maxlength="150">
                                    <label for="applicant-name">Nom complet</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" type="email" id="applicant-email" name="email" value="{{ old('email') }}" placeholder="E-mail" required maxlength="255">
                                    <label for="applicant-email">E-mail</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" type="tel" id="applicant-phone" name="phone" value="{{ old('phone') }}" placeholder="Téléphone" required maxlength="30">
                                    <label for="applicant-phone">Téléphone</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="study-program" name="study_program" value="{{ old('study_program') }}" placeholder="Formation suivie" required maxlength="150">
                                    <label for="study-program">Formation suivie</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="internship-domain" name="internship_domain" value="{{ old('internship_domain') }}" placeholder="Domaine de stage souhaité" required maxlength="150">
                                    <label for="internship-domain">Domaine de stage souhaité</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="availability" name="availability" value="{{ old('availability') }}" required maxlength="100" placeholder="Ex. à partir de juin">
                                    <label for="availability">Période de disponibilité</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Votre motivation" id="motivation" name="motivation" style="height: 120px" required maxlength="5000">{{ old('motivation') }}</textarea>
                                    <label for="motivation">Votre motivation</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="cv">CV (PDF, DOC ou DOCX, 2 Mo max.)</label>
                                <input class="form-control" type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary py-3 px-5" type="submit">Envoyer ma candidature</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
