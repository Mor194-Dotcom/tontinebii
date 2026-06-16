@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Modifier la tontine</h1>

        <form method="POST" action="{{ route('tontines.update', $tontine->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" value="{{ $tontine->nom }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="montantMB">Montant individuel</label>
                <input type="number" name="montantMB" id="montantMB" class="form-control" value="{{ $tontine->montantMB }}"
                    required>
            </div>

            <div class="form-group mb-3">
                <label for="frequence">Fréquence</label>
                <select name="frequence" id="frequence" class="form-control" required>
                    <option value="JOURNALIER" @if ($tontine->frequence == 'JOURNALIER') selected @endif>Journalier</option>
                    <option value="HEBDOMADAIRE" @if ($tontine->frequence == 'HEBDOMADAIRE') selected @endif>Hebdomadaire</option>
                    <option value="MENSUEL" @if ($tontine->frequence == 'MENSUEL') selected @endif>Mensuel</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="date_debut">Date de début</label>
                <input type="date" name="date_debut" id="date_debut" class="form-control"
                    value="{{ $tontine->date_debut }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="gerant_id">Gérant</label>
                <select name="gerant_id" id="gerant_id" class="form-control" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @if ($tontine->gerant_id == $user->id) selected @endif>
                            {{ $user->prenom }} {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Mettre à jour</button>
            <a href="{{ route('tontines.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
