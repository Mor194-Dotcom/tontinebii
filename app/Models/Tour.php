<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = ['tontine_id', 'membre_id', 'ordre', 'date_collecte'];

    public function membre()
    {
        return $this->belongsTo(User::class, 'membre_id');
    }

    public function tontine()
    {
        return $this->belongsTo(Tontine::class);
    }

    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }
}
