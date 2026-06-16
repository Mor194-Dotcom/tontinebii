@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Créer un tour pour la tontine : {{ $tontine->nom }}</h2>

        <form action="{{ route('tours.store', $tontine->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="membre_id" class="form-label">Bénéficiaire</label>
                <select name="membre_id" id="membre_id" class="form-select">
                    @foreach ($tontine->participants as $participant)
                        <option value="{{ $participant->id }}">{{ $participant->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="ordre" class="form-label">Ordre</label>
                <input type="number" name="ordre" id="ordre" class="form-control">
            </div>

            <div class="mb-3">
                <label for="date_collecte" class="form-label">Date de collecte</label>
                <input type="date" name="date_collecte" id="date_collecte" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Créer</button>
        </form>
    </div>
@endsection
