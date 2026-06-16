@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="text-center mb-4">Inscription</h4>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Nom" required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Mot de passe"
                                    required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Confirmer mot de passe" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">S’inscrire</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}">Déjà inscrit ? Se connecter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
