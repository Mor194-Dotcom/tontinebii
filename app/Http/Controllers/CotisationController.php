<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Tour;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CotisationController extends Controller
{
    // Liste des cotisations (Admin/Gérant)
    public function index()
    {
        $cotisations = Cotisation::with(['tour.tontine', 'membre'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cotisations.index', compact('cotisations'));
    }

    // Formulaire de paiement pour un tour
    public function create($tour_id)
    {
        $tour = Tour::with('tontine.participants')->findOrFail($tour_id);
        return view('cotisations.create', compact('tour'));
    }

    // Enregistrer une cotisation
    public function store(Request $request, $tour_id)
    {
        $tour = Tour::with('tontine')->findOrFail($tour_id);
        $user = auth()->user();

        if ($user->isMembre()) {
            // Le membre paie pour lui-même
            Cotisation::create([
                'tour_id'   => $tour_id,
                'membre_id' => $user->id,
                'montant'   => $tour->tontine->montantMB,
                'verse'     => true,
            ]);
        } else {
            // Admin/Gérant enregistre le paiement d’un membre
            $request->validate([
                'membre_id' => 'required|exists:users,id',
            ]);

            Cotisation::create([
                'tour_id'   => $tour_id,
                'membre_id' => $request->membre_id,
                'montant'   => $tour->tontine->montantMB,
                'verse'     => true,
            ]);
        }

        return redirect()->back()->with('success', 'Cotisation enregistrée avec succès.');
    }
    public function showByTour($tour_id)
    {
        $tour = \App\Models\Tour::with(['tontine.participants', 'cotisations.membre'])
            ->findOrFail($tour_id);

        return view('cotisations.tour', compact('tour'));
    }
    public function mesCotisations()
    {
        $user = auth()->user();

        $cotisations = Cotisation::with(['tour.tontine'])
            ->where('membre_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cotisations.mes', compact('cotisations'));
    }
}
