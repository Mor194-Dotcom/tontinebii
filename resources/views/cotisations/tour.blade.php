@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Cotisations du Tour #{{ $tour->ordre }} - Tontine : {{ $tour->tontine->nom }}</h2>

        {{-- Messages flash --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Membre</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date d’enregistrement</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tour->cotisations as $cotisation)
                    <tr>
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
                        <td colspan="4" class="text-center">Aucune cotisation enregistrée pour ce tour</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Formulaire pour enregistrer une cotisation (Admin/Gérant) --}}
        @if (auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isGerant()))
            <h4 class="mt-4">Enregistrer un paiement</h4>
            <form action="{{ route('cotisations.store', $tour->id) }}" method="POST">
                @csrf
                <select name="membre_id" class="form-select">
                    @foreach ($tour->tontine->participants as $participant)
                        <option value="{{ $participant->id }}">{{ $participant->prenom }} {{ $participant->name }}
                        </option>
                    @endforeach
                </select>
                <input type="number" name="montant" value="{{ $tour->tontine->montantMB }}" readonly
                    class="form-control mt-2">
                <button type="submit" class="btn btn-primary mt-2">Enregistrer le paiement</button>
            </form>
        @endif
    </div>
@endsection
