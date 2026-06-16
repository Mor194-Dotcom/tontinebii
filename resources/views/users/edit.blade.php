@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- Titre -->
        <h1 class="h3 mb-4 text-gray-800">Modifier un utilisateur</h1>

        <!-- Message d'erreur -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulaire -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" id="prenom" class="form-control"
                            value="{{ old('prenom', $user->prenom) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="name">Nom</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Mot de passe (laisser vide si inchangé)</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>

                    <div class="form-group mb-3">
                        <label for="profil">Profil</label>
                        <select name="profil" id="profil" class="form-control" required>
                            <option value="ADMIN" {{ $user->profil === 'ADMIN' ? 'selected' : '' }}>Admin</option>
                            <option value="GERANT" {{ $user->profil === 'GERANT' ? 'selected' : '' }}>Gérant</option>
                            <option value="MEMBRE" {{ $user->profil === 'MEMBRE' ? 'selected' : '' }}>Membre</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        Annuler
                    </a>
                </form>
            </div>
        </div>

    </div>
@endsection
