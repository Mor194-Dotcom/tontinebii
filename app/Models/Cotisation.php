<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    protected $fillable = ['tour_id', 'membre_id', 'montant', 'verse'];

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function membre()
    {
        return $this->belongsTo(User::class, 'membre_id');
    }
}
