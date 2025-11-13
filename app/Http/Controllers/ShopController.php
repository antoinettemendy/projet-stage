<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use App\Models\Produit;

class ShopController extends Controller
{
    public function achat()

    {
        $produits = produit::with(['categorie', 'brand'])->paginate(4); // récupère tous les produits + catégorie
        return view('produits.shop', compact('produits'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function detail($id)
    {
        $produit = Produit::with('categorie', 'brand')->findOrFail($id);
        return view('produits.detailProd',compact('produit'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $produits = Produit::query();

        if ($category !== 'All Category') {
            $produits->where('categorie_id', $category);
        }

        if (!empty($search)) {
            $produits->where('nom', 'like', "%{$search}%");
        }

        $produits = $produits->get();

        return view('produits.shop', compact('produits'));
    }

}
