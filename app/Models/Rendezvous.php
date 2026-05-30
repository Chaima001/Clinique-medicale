<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rendezvous extends Model
{
    protected $table ='rendezvous';
    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date',
        'heure',
        'statut',
        'motif',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }
}
