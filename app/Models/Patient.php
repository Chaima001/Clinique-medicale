<?php

namespace App\Models;
use App\Models\Rendezvous;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'date_naissance',
        'sexe',
        'telephone',
        'email',
        'adresse',
        'user_id',
    ];

    public function rendezvous()
    {
        return $this->hasMany(Rendezvous::class);
    }

    public function userAccount()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
