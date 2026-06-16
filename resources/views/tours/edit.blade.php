@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Modifier le tour #{{ $tour->ordre }}</h2>

        <form action="{{ route('tours.update', $tour->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="membre_id" class="form-label">Bénéficiaire</label>
                <select name="membre_id" id="membre_id" class="form-select">
                    @foreach ($tontine->participants as $participant)
                        <option value="{{ $participant->id }}" {{ $participant->id == $tour->membre_id ? 'selected' : '' }}>
                            {{ $participant->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="date_collecte" class="form-label">Date de collecte</label>
                <input type="date" name="date_collecte" id="date_collecte" value="{{ $tour->date_collecte }}"
                    class="form-control">
            </div>

            <button type="submit" class="btn btn-success">Enregistrer les modifications</button>
            <a href="{{ route('tours.index', $tontine->id) }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection
