<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function liste()
    {    $categories = Categorie::all();
        return view('categories.liste',compact('categories'));
    }

    public function create()
    {
       return view('categories.create');
    }

  public function store(Request $request)
    {
        // Validation
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        // Enregistrement
        Categorie::create([
            'nom' => $request->nom,
            'slug' => $request->slug,
        ]);

        // Redirection avec message
        return redirect()->route('categories.liste')->with('success', 'Catégorie enregistrée avec succès !');
    }
        public function editcat($id)
        {

            $categorie = Categorie::find($id);
                return view ('categories.edit',compact('categorie'));

        }
        public function updatecat(Request $request,$id)
        {
            // Validation
            $request->validate([
                'nom' => 'required|string|max:255',
            ]);

            $categorie = Categorie::find($id);

            // Enregistrement
            $categorie->nom = $request->nom;
            $categorie->update();

             // Redirection avec message
        return back()->with('success', 'Catégorie modifier avec succès !');
    }

         // Supprimer une catégorie
    public function destroy($id)
    {
        $categorie = Categorie::findOrFail($id);

        // Optionnel : vérifier s’il y a des produits liés avant suppression
        if ($categorie->produits()->count() > 0) {
            return redirect()->route('categories.liste')
                             ->with('error', 'Impossible de supprimer une catégorie contenant des produits.');
        }

        $categorie->delete();

        return redirect()->route('categories.liste')->with('success', 'Catégorie supprimée avec succès.');
    }

    public function show($id)
    {
        $categorie = Categorie::with('produits')->findOrFail($id);
        return view('categories.show', compact('categorie'));
    }


}

