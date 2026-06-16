@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Liste des cotisations</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Tontine</th>
                    <th>Tour</th>
                    <th>Membre</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date d’enregistrement</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cotisations as $cotisation)
                    <tr>
                        <td>{{ $cotisation->tour->tontine->nom }}</td>
                        <td>Tour #{{ $cotisation->tour->ordre }}</td>
                        <td>{{ $cotisation->membre->prenom }} {{ $cotisation->membre->name }}</td>
                        <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                        <td>
                            @if ($cotisation->verse)
                                <span class="badge bg-success">Payé</span>
                            @else
                                <span class="badge bg-danger">Non payé</span>
                            @endif
                        </td>
                        <td>{{ $cotisation->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Aucune cotisation enregistrée</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
