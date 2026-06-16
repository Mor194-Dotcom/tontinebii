<?php

namespace App\Http\Controllers;

use App\Models\Tontine;
use App\Models\User;
use Illuminate\Http\Request;

class TontineController extends Controller
{
    // Liste des tontines
    public function index()
    {
        $tontines = Tontine::all();
        return view('tontines.index', compact('tontines'));
    }

    // Formulaire de création
    public function create()
    {
        $users = User::all(); // pour choisir le gérant
        return view('tontines.create', compact('users'));
    }

    // Enregistrer une nouvelle tontine
    public function store(Request $request)
    {
        $request->validate([
            'nom'                => 'required|string|max:255',
            'montantBase'        => 'required|numeric|min:1',
            'nombre_participants' => 'required|integer|min:1',
            'frequence'          => 'required|in:JOURNALIER,HEBDOMADAIRE,MENSUEL',
            'date_debut'         => 'required|date',
            'gerant_id'          => 'required|exists:users,id',
        ]);

        $tontine = Tontine::create($request->all());
        $tontine->calculerMontantMB();

        return redirect()->route('tontines.index')->with('success', 'Tontine créée avec succès');
    }

    // Afficher une tontine
    public function show(Tontine $tontine)
    {
        $users = User::all(); // pour afficher ou ajouter des membres
        return view('tontines.show', compact('tontine', 'users'));
    }

    // Formulaire d’édition
    public function edit(Tontine $tontine)
    {
        $users = User::all();
        return view('tontines.edit', compact('tontine', 'users'));
    }

    // Mettre à jour une tontine
    public function update(Request $request, Tontine $tontine)
    {
        $request->validate([
            'nom'                => 'required|string|max:255',
            'montantBase'        => 'required|numeric|min:1',
            'nombre_participants' => 'required|integer|min:1',
            'frequence'          => 'required|in:JOURNALIER,HEBDOMADAIRE,MENSUEL',
            'date_debut'         => 'required|date',
            'gerant_id'          => 'required|exists:users,id',
        ]);

        $tontine = Tontine::create($request->all());
        $tontine->calculerMontantMB();


        return redirect()->route('tontines.index')->with('success', 'Tontine mise à jour');
    }

    // Supprimer une tontine
    public function destroy(Tontine $tontine)
    {
        $user = auth()->user();

        if (!$user || !in_array($user->profil, ['ADMIN', 'GERANT'])) {
            return redirect()->route('tontines.show', $tontine->id)
                ->with('error', 'Vous n’avez pas l’autorisation pour cette action');
        }
        $tontine->delete();
        return redirect()->route('tontines.index')->with('success', 'Tontine supprimée');
    }

    // Ajouter un membre à la tontine
    /*  public function addParticipant(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $tontine = Tontine::findOrFail($id);
        $tontine->participants()->attach($request->user_id, [
            'date_inscription' => now()
        ]);

        // recalcul automatique
        $tontine->nombre_participants = $tontine->participants()->count();
        $tontine->calculerMontantMB();

        return redirect()->route('tontines.show', $tontine->id)
            ->with('success', 'Membre ajouté à la tontine');
    } */
    public function addParticipant(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $tontine = Tontine::findOrFail($id);
        $user = auth()->user();

        if (!$user || !in_array($user->profil, ['ADMIN', 'GERANT'])) {
            return redirect()->route('tontines.show', $tontine->id)
                ->with('error', 'Vous n’avez pas l’autorisation pour cette action');
        }

        // Vérifier si la tontine est pleine
        if ($tontine->participants()->count() >= $tontine->nombre_participants) {
            return redirect()->route('tontines.show', $tontine->id)
                ->with('error', 'Nombre maximum de participants atteint');
        }

        // Vérifier si le membre est déjà inscrit
        if ($tontine->participants()->where('users.id', $request->user_id)->exists()) {
            return redirect()->route('tontines.show', $tontine->id)
                ->with('error', 'Ce membre est déjà inscrit dans la tontine');
        }


        // Ajouter le membre
        $tontine->participants()->attach($request->user_id, [
            'date_inscription' => now()
        ]);

        $tontine->calculerMontantMB();

        return redirect()->route('tontines.show', $tontine->id)
            ->with('success', 'Membre ajouté à la tontine');
    }

    public function removeParticipant($tontine_id, $user_id)
    {
        $tontine = Tontine::findOrFail($tontine_id);

        // Vérifier si l'utilisateur connecté est ADMIN ou GERANT
        /** @var \App\Models\User|null $user */
        $user = auth()->user();


        if (!$user || !in_array($user->profil, ['ADMIN', 'GERANT'])) {
            return redirect()->route('tontines.show', $tontine->id)
                ->with('error', 'Vous n’avez pas l’autorisation de retirer un membre');
        }


        // Vérifier si la tontine a déjà démarré
        if (now()->gte($tontine->date_debut)) {
            return redirect()->route('tontines.show', $tontine->id)
                ->with('error', 'Impossible de retirer un membre après le début de la tontine');
        }

        // Retirer le membre
        $tontine->participants()->detach($user_id);

        $tontine->calculerMontantMB();

        return redirect()->route('tontines.show', $tontine->id)
            ->with('success', 'Membre retiré de la tontine');
    }





    public function generateTours($id)
    {
        $tontine = Tontine::findOrFail($id);
        $tontine->genererTours();

        return redirect()->route('tontines.show', $tontine->id)
            ->with('success', 'Tours générés automatiquement');
    }
}
