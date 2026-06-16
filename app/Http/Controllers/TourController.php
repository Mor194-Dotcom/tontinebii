<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Tontine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TourController extends Controller
{
    // Afficher les tours d'une tontine
    public function index($tontine_id)
    {
        $tontine = Tontine::findOrFail($tontine_id);
        $tours = $tontine->tours()->orderBy('ordre')->get();

        return view('tours.index', compact('tontine', 'tours'));
    }

    // Créer un tour (ADMIN/GERANT uniquement)
    public function store(Request $request, $tontine_id)
    {
        $user = auth()->user();

        if (!$user || !in_array($user->profil, ['ADMIN', 'GERANT'])) {
            return redirect()->route('tontines.show', $tontine_id)
                ->with('error', 'Seul l’admin ou le gérant peut créer un tour');
        }

        $request->validate([
            'membre_id' => 'required|exists:users,id',
            'ordre' => 'required|integer',
            'date_collecte' => 'required|date',
        ]);

        Tour::create([
            'tontine_id' => $tontine_id,
            'membre_id' => $request->membre_id,
            'ordre' => $request->ordre,
            'date_collecte' => $request->date_collecte,
        ]);

        return redirect()->route('tontines.show', $tontine_id)
            ->with('success', 'Tour créé avec succès');
    }

    // Modifier un tour (ADMIN/GERANT uniquement)
    public function update(Request $request, $id)
    {
        $tour = Tour::findOrFail($id);
        $user = auth()->user();

        if (!$user || !in_array($user->profil, ['ADMIN', 'GERANT'])) {
            return redirect()->route('tontines.show', $tour->tontine_id)
                ->with('error', 'Seul l’admin ou le gérant peut modifier un tour');
        }

        $request->validate([
            'membre_id' => 'required|exists:users,id',
            'date_collecte' => 'required|date',
        ]);

        // Mise à jour du bénéficiaire et/ou de la date
        $tour->update([
            'membre_id' => $request->membre_id,
            'date_collecte' => $request->date_collecte,
        ]);

        // Recalcul des dates des tours suivants
        $this->recalculerToursSuivants($tour);

        return redirect()->route('tontines.show', $tour->tontine_id)
            ->with('success', 'Tour modifié et calendrier ajusté avec succès');
    }

    // Méthode privée pour recalculer les dates des tours suivants
    private function recalculerToursSuivants(Tour $tour)
    {
        $tontine = $tour->tontine;
        $frequence = $tontine->frequence; // ex: 'weekly', 'monthly'

        $toursSuivants = Tour::where('tontine_id', $tontine->id)
            ->where('ordre', '>', $tour->ordre)
            ->orderBy('ordre')
            ->get();

        $dateBase = Carbon::parse($tour->date_collecte);

        foreach ($toursSuivants as $t) {
            if ($frequence === 'weekly') {
                $dateBase = $dateBase->addWeek();
            } elseif ($frequence === 'monthly') {
                $dateBase = $dateBase->addMonth();
            }
            $t->update(['date_collecte' => $dateBase]);
        }
    }
    public function generateTours($id)
    {
        $tontine = Tontine::findOrFail($id);

        // Récupérer uniquement les users dont le profil = 'MEMBRE'
        $participants = $tontine->participants()->where('profil', 'MEMBRE')->get();

        $frequence = $tontine->frequence; // 'weekly' ou 'monthly'
        $dateBase = Carbon::parse($tontine->date_debut);
        $ordre = 1;

        foreach ($participants as $participant) {
            Tour::create([
                'tontine_id' => $tontine->id,
                'membre_id' => $participant->id, // correspond au user_id
                'ordre' => $ordre,
                'date_collecte' => $dateBase,
            ]);

            // Incrémenter la date selon la fréquence
            if ($frequence === 'weekly') {
                $dateBase = $dateBase->addWeek();
            } elseif ($frequence === 'monthly') {
                $dateBase = $dateBase->addMonth();
            }

            $ordre++;
        }

        return redirect()->route('tours.index')
            ->with('success', 'Tours générés automatiquement avec succès');
    }

    public function nextTours()
    {
        $user = auth()->user();

        // Base query : tous les tours futurs
        $query = Tour::with(['tontine', 'membre'])
            ->where('date_collecte', '>=', Carbon::today());

        if ($user->isAdmin()) {
            // Admin : toutes les tontines
            $tours = $query->get();
        } elseif ($user->isGerant()) {
            // Gérant : uniquement ses tontines
            $tours = $query->whereHas('tontine', function ($q) use ($user) {
                $q->where('gerant_id', $user->id);
            })->get();
        } elseif ($user->isMembre()) {
            // Membre : uniquement ses tontines où il est inscrit
            $tours = $query->whereHas('tontine.participants', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->get();
        }

        // Pour chaque tontine, on garde seulement le prochain tour
        $nextTours = $tours->groupBy('tontine_id')->map(function ($group) {
            return $group->sortBy('date_collecte')->first();
        });

        return view('tours.next', compact('nextTours'));
    }
}
