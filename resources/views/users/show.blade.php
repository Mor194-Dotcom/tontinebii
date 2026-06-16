@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- Titre -->
        <h1 class="h3 mb-4 text-gray-800">Détails de l’utilisateur</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item">
                        <strong>ID :</strong> {{ $user->id }}
                    </li>
                    <li class="list-group-item">
                        <strong>Prénom :</strong> {{ $user->prenom }}
                    </li>
                    <li class="list-group-item">
                        <strong>Nom :</strong> {{ $user->name }}
                    </li>
                    <li class="list-group-item">
                        <strong>Email :</strong> {{ $user->email }}
                    </li>
                    <li class="list-group-item">
                        <strong>Profil :</strong>
                        @if ($user->profil === 'ADMIN')
                            <span class="badge badge-danger">Admin</span>
                        @elseif($user->profil === 'GERANT')
                            <span class="badge badge-warning">Gérant</span>
                        @else
                            <span class="badge badge-success">Membre</span>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Date de création :</strong> {{ $user->created_at->format('d/m/Y H:i') }}
                    </li>
                </ul>

                <div class="mt-3">
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-info">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
