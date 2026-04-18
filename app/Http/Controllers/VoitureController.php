<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\voiture;

class VoitureController extends Controller
{
    public function afficher()
    {
        $listeV = voiture::all();
        return view('voiture.index', ['data' => $listeV]);
    }

    public function ajouter(Request $request)
    {
        $a = $request->input('matricule');
        $b = $request->input('marque');
        $c = $request->input('couleur');
        $d = $request->input('dateMiseEnCirculation');

        $voiture = new voiture([
            'matricule' => $a,
            'marque' => $b,
            'couleur' => $c,
            'dateMiseEnCirculation' => $d
        ]);
        $voiture->save();
        return redirect()->route('voiture.afficher');
    }

    public function créer()
    {
        return view('voiture.créer');
    }

    public function supprimer($code)
    {
        $v = voiture::find($code);
        $v->delete();
        return redirect()->route('voiture.afficher');
    }
}
