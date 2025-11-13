<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneCommande extends Model
{
    use HasFactory;

    protected $table = 'lignes_commandes';

    protected $fillable = [
        'commande_id',
        'produit_id',
        'quantite',
        'prix_unitaire',
    ];

    // 🔗 Relation avec Commande
    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    // 🔗 Relation avec Produit
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }
}
