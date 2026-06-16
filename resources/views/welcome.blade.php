@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Bienvenue sur TontineBii </h1>
    </div>

    <p class="lead">Votre plateforme de gestion des tontines familiales et communautaires.</p>

    <div class="row">

        <!-- Card Tontine -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Créer une tontine
                            </div>
                            <p>Lancez une nouvelle tontine et invitez vos membres.</p>
                            <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm">Commencer</a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Tours -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Voir les tours
                            </div>
                            <p>Consultez le calendrier des tours et bénéficiaires.</p>
                            <a href="{{ route('tours.index') }}" class="btn btn-info btn-sm">Accéder</a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Cotisations -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Suivi des cotisations
                            </div>
                            <p>Vérifiez les paiements des membres en temps réel.</p>
                            <a href="{{ route('cotisations.index') }}" class="btn btn-success btn-sm">Suivre</a>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
