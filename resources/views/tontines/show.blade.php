{{-- @extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <ul class="list-group mb-3">
        <li class="list-group-item">
            <strong>Nombre de participants prévu :</strong> {{ $tontine->nombre_participants }}
        </li>
        <li class="list-group-item">
            <strong>Nombre de participants inscrits :</strong> {{ $tontine->participants()->count() }}
        </li>
    </ul>

    <h4 class="mt-4">Liste des membres inscrits</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date d’inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tontine->participants as $index => $participant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->prenom }}</td>
                    <td>{{ $participant->pivot->date_inscription }}</td>
                    <td>
                        @if (now()->lt($tontine->date_debut) && auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                            <form method="POST"
                                action="{{ route('tontines.removeParticipant', [$tontine->id, $participant->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Retirer</button>
                            </form>
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucun membre inscrit</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Détails de la tontine</h1>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Nom :</strong> {{ $tontine->nom }}</li>
            <li class="list-group-item"><strong>Montant individuel :</strong> {{ $tontine->montantMB }}</li>
            <li class="list-group-item"><strong>Montant total :</strong> {{ $tontine->montantBase }}</li>
            <li class="list-group-item"><strong>Date début :</strong> {{ $tontine->date_debut }}</li>
            <li class="list-group-item"><strong>Participants :</strong> {{ $tontine->nombre_participants }}</li>
        </ul>

        <h4>Ajouter un membre</h4>
        @if (auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
            <form method="POST" action="{{ route('tontines.addParticipant', $tontine->id) }}">
                @csrf
                <select name="user_id" class="form-control">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary mt-2">Ajouter</button>
            </form>
        @endif

    </div>
@endsection
 --}}
@extends('layouts.app')

@section('content')
    {{-- Messages flash --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Infos sur les participants --}}
    <ul class="list-group mb-3">
        <li class="list-group-item">
            <strong>Nombre de participants prévu :</strong> {{ $tontine->nombre_participants }}
        </li>
        <li class="list-group-item">
            <strong>Nombre de participants inscrits :</strong> {{ $tontine->participants()->count() }}
        </li>
    </ul>

    {{-- Liste des membres inscrits --}}
    <h4 class="mt-4">Liste des membres inscrits</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date d’inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tontine->participants as $index => $participant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->prenom }}</td>
                    <td>{{ $participant->pivot->date_inscription }}</td>
                    <td>
                        @if (now()->lt($tontine->date_debut) && auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                            <form method="POST"
                                action="{{ route('tontines.removeParticipant', [$tontine->id, $participant->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Retirer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Aucun membre inscrit</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Infos générales de la tontine --}}
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Détails de la tontine</h1>
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Nom :</strong> {{ $tontine->nom }}</li>
            <li class="list-group-item"><strong>Montant individuel :</strong> {{ $tontine->montantMB }}</li>
            <li class="list-group-item"><strong>Montant total :</strong> {{ $tontine->montantBase }}</li>
            <li class="list-group-item"><strong>Date début :</strong> {{ $tontine->date_debut }}</li>
            <li class="list-group-item"><strong>Participants :</strong> {{ $tontine->nombre_participants }}</li>
        </ul>

        {{-- Formulaire d’ajout de membre --}}
        <h4>Ajouter un membre</h4>
        @if (auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
            <form method="POST" action="{{ route('tontines.addParticipant', $tontine->id) }}">
                @csrf
                <select name="user_id" class="form-control">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary mt-2">Ajouter</button>
            </form>
        @endif
    </div>

    {{-- Section Tours intégrée --}}
    <h4 class="mt-4">Tours de la tontine</h4>
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>Ordre</th>
                <th>Bénéficiaire</th>
                <th>Date de collecte</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tontine->tours as $tour)
                <tr>
                    <td>{{ $tour->ordre }}</td>
                    <td>{{ $tour->membre->prenom }} {{ $tour->membre->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($tour->date_collecte)->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Aucun tour généré pour cette tontine</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
        <a href="{{ route('tontines.generateTours', $tontine->id) }}" class="btn btn-primary">
            Générer les tours automatiquement
        </a>
    @endif
    <a href="{{ route('tontines.index') }}" class="btn btn-secondary">Retour</a>
@endsection
