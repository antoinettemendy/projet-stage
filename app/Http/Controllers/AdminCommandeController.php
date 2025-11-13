<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Commande;

class AdminCommandeController extends Controller
{
    // Liste toutes les commandes
    public function index()
    {
        $commandes = Commande::with('lignes.produit')->get();
        return view('commandeAdmin.index', compact('commandes'));
    }

    // Voir détail d'une commande
    public function show($id)
    {
        $commande = Commande::with('lignes.produit')->findOrFail($id);
        return view('commandeAdmin.show', compact('commande'));
    }

    // Modifier le statut d'une commande
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:en_attente,traitement,livrée,annulée',
        ]);

        $commande = Commande::findOrFail($id);
        $commande->status = $request->status;
        $commande->save();

        return redirect()->back()->with('success', 'Statut mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        $commande->delete(); // supprime aussi les lignes de commande grâce au cascade

        return redirect()->route('admin.commandes.index')->with('success', 'Commande supprimée avec succès !');
    }

}
