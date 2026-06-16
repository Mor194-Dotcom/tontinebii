<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

//namespace App\Models;

//use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['prenom', 'name', 'email', 'password', 'profil'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    // Relation avec les tontines
    public function tontines()
    {
        return $this->belongsToMany(Tontine::class, 'tontine_participants');
    }

    // Relation avec les cotisations
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class, 'membre_id');
    }
    // gestion des roles
    public function isAdmin()
    {
        return $this->profil === 'ADMIN';
    }
    public function isGerant()
    {
        return $this->profil === 'GERANT';
    }
    public function isMembre()
    {
        return $this->profil === 'MEMBRE';
    }
}
