<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Brand;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    // Méthode pour afficher le formulaire

    public function listeProd ()
    {
        $produits = produit::with('categorie')->get();// récupère les produits avec leur categorie
        return view('produits.produits', compact('produits'));

    }

    // Méthode pour ajouter (sauvegarder) un produit
    public function createProd(Request $request)
    {

        $categories = Categorie::select('id','nom')->orderBy('nom')->get();
        $brands = Brand::select('id','nom')->orderBy('nom')->get();
        return view('produits.ajout',compact('categories', 'brands'));

    }

    // 🟢 AJOUT PRODUIT
    public function addProd(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'quantite' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
            'categorie_id' => 'required|exists:categories,id', // Vérifie que la catégorie existe
        ]);

        // ✅ Gestion de l’image
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('img', 'public')
            : null;

        // ✅ Création du produit
        Produit::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'image' => $imagePath,
            'quantite' => $request->quantite,
            'prix' => $request->prix,
            'categorie_id' => $request->categorie_id,
        ]);

        // ✅ Redirection
        return redirect()->route('produits')
            ->with('success', '✅ Produit ajouté avec succès.');
    }

    // 🟠 MISE À JOUR PRODUIT
    public function update_prod(Request $request, $id)
    {
        // ✅ Validation
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'quantite' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        // ✅ Récupération du produit
        $produit = Produit::findOrFail($id);

        // ✅ Mise à jour des données
        $produit->fill([
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $request->prix,
            'quantite' => $request->quantite,
            'categorie_id' => $request->categorie_id,
        ]);

        // ✅ Gestion de l’image si modifiée
        if ($request->hasFile('image')) {
            // Supprime l’ancienne image si elle existe
            if ($produit->image && Storage::disk('public')->exists($produit->image)) {
                Storage::disk('public')->delete($produit->image);
            }

            $imagePath = $request->file('image')->store('img', 'public');
            $produit->image = $imagePath;
        }

        // ✅ Sauvegarde
        $produit->save();

        // ✅ Redirection
        return redirect()->route('produits')
            ->with('success', '✅ Le produit a bien été mis à jour !');
    }
        // Afficher le formulaire d'édition

        public function edit ($id)
        {
            $produits = produit::find($id);
            return view('produits.updateProd', compact('produits'));
        }




        public function deleteProd($id)

        {
            // Récupérer le produit
            $produits = produit::findOrFail($id);

            // Supprimer l'image si elle existe
            if ($produits->image && file_exists(public_path('images/' . $produits->image))) {
                unlink(public_path('images/' . $produits->image));
            }

            // Supprimer le produit
            $produits->delete();

            // Redirection avec message
            return redirect()->route('produits')->with('success', 'Produit supprimé avec succès !');
        }

        public function filtrer(Request $request)
            {
                $maxPrice = $request->input('max_price', 500);

                $produits = Produit::where('prix', '<=', $maxPrice)->get();

                $categories = Categorie::withCount('produits')->get(); // pour la sidebar

                return view('produits.shop', compact('produits', 'categories', 'maxPrice'));
            }

            public function show($id)
            {
                $produit = Produit::with('categorie')->findOrFail($id);

                // Récupère les produits liés : même catégorie, sauf le produit actuel
                $relatedProduits = Produit::where('categorie_id', $produit->categorie_id)
                                          ->where('id', '!=', $produit->id)
                                          ->take(6)
                                          ->get();

                return view('produits.detailProd', compact(['produit', 'relatedProduits']));
            }





        }









