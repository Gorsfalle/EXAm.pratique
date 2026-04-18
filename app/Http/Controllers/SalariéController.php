<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\salarie;

class SalariéController extends Controller
{
    public function afficher()
    {
        $listes = salarie::with(['service'])->withCount(['voitures'])->get();
        return view('salarié.index', ['data' => $listes]);
    }

    public function rechercher($code)
    {
        $sal = salarie::find($code);
        if ($sal) {
            return view('salarié.show', ['data' => $sal]);
        }
        return redirect()->route('salarie.afficher')->with('error', 'Salarié non trouvé');
    }

    public function créer()
    {
        return view('salarié.créer');
    }

    public function ajouter(Request $request)
    {
        $salarie = new salarie([
            'codeSal' => $request->input('codeSal'),
            'nomSal' => $request->input('nomSal'),
            'prenomSal' => $request->input('prenomSal'),
            'dateEmbauche' => $request->input('dateEmbauche'),
            'dateNaissance' => $request->input('dateNaissance'),
            'fonction' => $request->input('fonction'),
            'codeSer' => $request->input('codeSer')
        ]);
        $salarie->save();
        return redirect()->route('salarie.afficher');
    }

    public function supprimer($code)
    {
        $s = salarie::find($code);
        if ($s) {
            $s->delete();
        }
        return redirect()->route('salarie.afficher');
    }
}
