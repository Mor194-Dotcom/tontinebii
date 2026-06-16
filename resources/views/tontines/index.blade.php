@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Liste des tontines</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('tontines.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Créer une tontine
        </a>

        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Montant individuel</th>
                    <th>Montant total</th>
                    <th>Date début</th>
                    <th>Participants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tontines as $tontine)
                    <tr>
                        <td>{{ $tontine->id }}</td>
                        <td>{{ $tontine->nom }}</td>
                        <td>{{ $tontine->montantMB }}</td>
                        <td>{{ $tontine->montantBase }}</td>
                        <td>{{ $tontine->date_debut }}</td>
                        <td>{{ $tontine->nombre_participants }}</td>
                        <td>
                            <a href="{{ route('tontines.show', $tontine->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            @if (auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                                <a href="{{ route('tontines.edit', $tontine->id) }}" class="btn btn-warning btn-sm">
                                    Modifier
                                </a>
                            @endif

                            @if (auth()->check() && in_array(auth()->user()->profil, ['ADMIN', 'GERANT']))
                                <form method="POST" action="{{ route('tontines.destroy', $tontine->id) }}"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette tontine ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucune tontine trouvée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
