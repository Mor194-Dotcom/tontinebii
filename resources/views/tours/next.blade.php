@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Prochains tours</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tontine</th>
                    <th>Bénéficiaire</th>
                    <th>Date de collecte</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nextTours as $tour)
                    <tr>
                        <td>{{ $tour->tontine->nom }}</td>
                        <td>{{ $tour->membre->prenom }} {{ $tour->membre->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($tour->date_collecte)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Aucun tour à venir</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
