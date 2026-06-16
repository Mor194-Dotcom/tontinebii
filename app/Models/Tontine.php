<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tontine extends Model
{
    protected $fillable = [
        'nom',
        'montantMB',
        'montantBase',
        'nombre_participants',
        'frequence',
        'gerant_id',
        'date_debut'
    ];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'tontine_participants')
            ->withPivot('date_inscription');
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }

    public function gerant()
    {
        return $this->belongsTo(User::class, 'gerant_id');
    }
    // montant par membre
    public function calculerMontantMB()
    {
        if ($this->nombre_participants > 0) {
            $this->montantMB = $this->montantBase / $this->nombre_participants;
            $this->save();
        }
    }


    public function genererTours()
    {
        $membres = $this->participants;
        $ordre = 1;
        $date = \Carbon\Carbon::parse($this->date_debut);

        foreach ($membres as $membre) {
            $this->tours()->create([
                'membre_id' => $membre->id,
                'ordre' => $ordre,
                'date_collecte' => $date,
            ]);

            // Incrémenter la date selon la fréquence
            if ($this->frequence === 'JOURNALIER') {
                $date->addDay();
            } elseif ($this->frequence === 'HEBDOMADAIRE') {
                $date->addWeek();
            } elseif ($this->frequence === 'MENSUEL') {
                $date->addMonth();
            }

            $ordre++;
        }
    }
}
