<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produit;

class AccueilController extends Controller
{

    public function welcome()
    {
        $produits = Produit::all(); // récupère tous les produits
        return view('accueil', compact('produits'));
    }


}


