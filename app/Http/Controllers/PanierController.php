<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class PanierController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $cartItems = Cart::getContent(); // récupérer tous les items
        $total = Cart::getTotal();       // total du panier

        return view('card.card', compact('cartItems', 'total'));
    }

    // Ajouter un produit au panier
    public function ajouter($id)
    {
        $produit = Produit::findOrFail($id);

        Cart::add([
            'id'       => $produit->id,
            'name'     => $produit->nom,
            'price'    => $produit->prix,
            'quantity' => 1,
            'attributes' => [
                'image' => $produit->image ?? 'default.png'
            ]
        ]);

        return redirect()->route('panier.index')->with('success', 'Produit ajouté au panier');
    }
        // Incrémenter la quantité
        public function incrementer($id)
        {
            Cart::update($id, [
                'quantity' => +1,
            ]);

            return redirect()->route('panier.index');
        }

        // Décrémenter la quantité
        public function decrementer($id)
        {
            Cart::update($id, [
                'quantity' => -1,
            ]);

            return redirect()->route('panier.index');
        }
        public function checkout()
        {
            $cartItems = Cart::getContent();
            $total = Cart::getTotal();

            return view('card.checkout', compact('cartItems', 'total'));
        }

    // Supprimer un produit du panier
    public function supprimer($id)
    {
        Cart::remove($id);

        return redirect()->route('panier.index')->with('success', 'Produit retiré du panier');
    }

    // Vider le panier
    public function vider()
    {
        Cart::clear();

        return redirect()->route('panier.index')->with('success', 'Panier vidé');
    }



}
