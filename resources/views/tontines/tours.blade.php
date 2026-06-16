@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Tours de la tontine : {{ $tontine->nom }}</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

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
                        <td>{{ $tour->date_collecte }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Aucun tour généré pour cette tontine</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('tontines.generateTours', $tontine->id) }}" class="btn btn-primary">
            Générer les tours automatiquement
        </a>
        <a href="{{ route('tontines.show', $tontine->id) }}" class="btn btn-secondary">Retour</a>
    </div>
@endsection
