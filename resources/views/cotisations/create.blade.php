@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Payer ma cotisation pour la tontine : {{ $tour->tontine->nom }}</h2>

        <form action="{{ route('cotisations.store', $tour->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="montant" class="form-label">Montant à cotiser</label>
                <input type="number" name="montant" id="montant" class="form-control" value="{{ $tour->tontine->montantMB }}"
                    readonly>
            </div>

            <button type="submit" class="btn btn-success">Payer</button>
        </form>
    </div>
@endsection
