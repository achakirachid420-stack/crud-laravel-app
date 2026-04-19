<?php

namespace App\Http\Controllers;

use App\Models\Logement;
use Illuminate\Http\Request;

class LogementController extends Controller
{
    public function index(Request $request)
    {
        $recherche = $request->input('recherche');

        $logements = $recherche
            ? Logement::where('ville', 'like', "%{$recherche}%")->get()
            : Logement::all();

        return view('affichage', compact('logements', 'recherche'));
    }

    public function ajouter()
    {
        return view('ajouter');
    }

    public function inserer(Request $request)
    {
        $request->validate([
            'ville'     => 'required|string|max:100',
            'categorie' => 'required|string|max:100',
            'prix'      => 'required|numeric|min:0',
        ]);

        Logement::create($request->only('ville', 'categorie', 'prix'));

        return redirect('/logements')->with('success', 'Logement ajouté avec succès.');
    }

    public function modifier($id)
    {
        $logement = Logement::findOrFail($id);
        return view('modifier', compact('logement'));
    }

    public function enregistrer(Request $request, $id)
    {
        $request->validate([
            'ville'     => 'required|string|max:100',
            'categorie' => 'required|string|max:100',
            'prix'      => 'required|numeric|min:0',
        ]);

        $logement = Logement::findOrFail($id);
        $logement->update($request->only('ville', 'categorie', 'prix'));

        return redirect('/logements')->with('success', 'Logement modifié avec succès.');
    }

    public function supprimer($id)
    {
        Logement::destroy($id);
        return redirect('/logements')->with('success', 'Logement supprimé.');
    }
}