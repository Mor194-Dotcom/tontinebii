@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Détails du tour #{{ $tour->ordre }}</h2>

        <div class="card">
            <div class="card-body">
                <p><strong>Tontine :</strong> {{ $tour->tontine->nom }}</p>
                <p><strong>Bénéficiaire :</strong> {{ $tour->membre->name }}</p>
                <p><strong>Date de collecte :</strong> {{ \Carbon\Carbon::parse($tour->date_collecte)->format('d/m/Y') }}
                </p>
                <p><strong>Ordre :</strong> {{ $tour->ordre }}</p>
            </div>
        </div>

        {{-- Actions visibles uniquement pour ADMIN/GERANT --}}
        @auth
            @if (in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                <div class="mt-3">
                    <a href="{{ route('tours.index', $tour->tontine_id) }}" class="btn btn-secondary">Retour à la liste</a>
                    <a href="{{ route('tours.edit', $tour->id) }}" class="btn btn-warning">Modifier</a>
                </div>
            @else
                <div class="mt-3">
                    <a href="{{ route('tours.index', $tour->tontine_id) }}" class="btn btn-secondary">Retour à la liste</a>
                </div>
            @endif
        @endauth
    </div>
@endsection
