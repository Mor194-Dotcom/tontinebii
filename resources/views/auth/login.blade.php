@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="text-center mb-4">Connexion</h4>
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Mot de passe"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Se connecter</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="{{ route('register') }}">Créer un compte</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
