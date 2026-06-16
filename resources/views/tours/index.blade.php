@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Liste des tours de la tontine : {{ $tontine->nom }}</h2>

        {{-- Bouton Générer les tours (ADMIN/GERANT uniquement) --}}
        @auth
            @if (in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                <form action="{{ route('tontines.generateTours', $tontine->id) }}" method="GET" class="mb-3">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Générer les tours
                    </button>
                </form>
            @endif
        @endauth

        {{-- Tableau des tours --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Ordre</th>
                    <th>Bénéficiaire</th>
                    <th>Date de collecte</th>
                    @if (in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                        <th>Actions</th>
                    @endif
                    <th>Cotisations</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours as $tour)
                    <tr>
                        <td>{{ $tour->ordre }}</td>
                        <td>{{ $tour->membre->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($tour->date_collecte)->format('d/m/Y') }}</td>

                        @if (in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                            <td>
                                {{-- Formulaire de modification --}}
                                <form action="{{ route('tours.update', $tour->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="d-flex">
                                        <select name="membre_id" class="form-select me-2">
                                            @foreach ($tontine->participants as $participant)
                                                <option value="{{ $participant->id }}"
                                                    {{ $participant->id == $tour->membre_id ? 'selected' : '' }}>
                                                    {{ $participant->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="date" name="date_collecte" value="{{ $tour->date_collecte }}"
                                            class="form-control me-2">
                                        <button type="submit" class="btn btn-success">Modifier</button>
                                    </div>
                                </form>
                            </td>
                        @endif

                        {{-- Bouton vers cotisations --}}
                        <td>
                            <a href="{{ route('cotisations.tour', $tour->id) }}" class="btn btn-info btn-sm">
                                Voir les cotisations
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Aucun tour généré pour cette tontine.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection
