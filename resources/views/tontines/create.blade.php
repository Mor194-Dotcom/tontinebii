@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Créer une tontine</h1>

        <form method="POST" action="{{ route('tontines.store') }}">
            @csrf
            <div class="form-group mb-3">
                <label for="nom">Nom de la tontine</label>
                <input type="text" name="nom" id="nom" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label for="montantBase">Montant de base</label>
                <input type="number" name="montantBase" id="montantBase" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label for="nombre_participants">Nombre de participants</label>
                <input type="number" name="nombre_participants" id="nombre_participants" class="form-control" required>
            </div>


            <div class="form-group mb-3">
                <label for="frequence">Fréquence</label>
                <select name="frequence" id="frequence" class="form-control" required>
                    <option value="JOURNALIER">Journalier</option>
                    <option value="HEBDOMADAIRE">Hebdomadaire</option>
                    <option value="MENSUEL">Mensuel</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="date_debut">Date de début</label>
                <input type="date" name="date_debut" id="date_debut" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label for="gerant_id">Gérant</label>
                <select name="gerant_id" id="gerant_id" class="form-control" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->prenom }} {{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Créer</button>
            <a href="{{ route('tontines.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
