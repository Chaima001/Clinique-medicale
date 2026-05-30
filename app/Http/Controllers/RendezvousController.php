<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use App\Models\Rendezvous;
use App\Models\User;
use Illuminate\Http\Request;

class RendezvousController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        // Check roles right before rendering the view
        if ($user ) {
            return redirect('/admin/rendezvouses')->with('error', 'Vous n\'êtes pas autorisé à prendre rendez-vous en tant que médecin ou administrateur.');
        }
        $medecins = User::where('role', 'medecin')->get();
        return view('rendezvous.create', compact('medecins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'telephone' => 'required',
            'date' => 'required|date',
            'heure' => 'required',
            'motif' => 'required',
            'medecin_id'=>'required',
        ]);
        $patientId = null;
    if (auth()->check()) {
        $patient = \App\Models\Patient::where('user_id', auth()->id())->first();
        if ($patient) {
            $patientId = $patient->id;
        }
    }else {
        Patient::create([
            'user_id' => null,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
        ]);
        $patientId = Patient::latest()->first()->id;
    }

        Rendezvous::create([
            'patient_id' => $patientId,
            'medecin_id' => $request->medecin_id,
            'date' => $request->date,
            'heure' => $request->heure,
            'motif' => $request->motif,
            'statut' => 'en_attente',
        ]);

        return redirect('/')->with('success', 'Votre demande de rendez-vous a été envoyée !');
    }
}