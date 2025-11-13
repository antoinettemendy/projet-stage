<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\LigneCommande;
use Illuminate\Support\Facades\Auth;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CommandeController extends Controller
{
    public function index()
    {
        // Récupère toutes les commandes de l'utilisateur connecté
        // avec les lignes de commande et les produits associés
        $commandes = Commande::with(['lignes.produit'])
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc') // les plus récentes en premier
                    ->get();

        return view('commandes.commandes', compact('commandes'));
    }


    public function store(Request $request)
    {
        $panier = Cart::getContent();

        // Vérifie si le panier est vide
        if ($panier->isEmpty()) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }

        // Crée la commande
        $commande = Commande::create([
            'user_id' => Auth::id(),
            'total' => Cart::getTotal(),
            'client' => Auth::user()->name ?? $request->input('client'),
            'adresse' => $request->input('adresse'),
            'contact' => $request->input('contact'),
            'email' => Auth::user()->email ?? $request->input('email'),
            'status' => 'en_attente',
        ]);

        // Enregistre les lignes de commande
        foreach ($panier as $item) {
            LigneCommande::create([
                'commande_id' => $commande->id,
                'produit_id' => $item->id,
                'quantite' => $item->quantity,
                'prix_unitaire' => $item->price,
            ]);
        }

        // Vide le panier
        Cart::clear();

        return redirect()->route('commandes.show', $commande->id)
            ->with('success', 'Commande enregistrée avec succès !');
    }

    public function show($id)
    {
        $commande = Commande::with('lignes.produit')->findOrFail($id);

        // Vérifie que l'utilisateur connecté est le propriétaire (optionnel)
        if ($commande->user_id != Auth::id()) {
            abort(403);
        }

        return view('commandes.commande', compact('commande'));
    }



}