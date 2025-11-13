<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    /**
     * Table associée au modèle.
     */
    protected $table = 'commandes';

    /**
     * Champs modifiables (fillable).
     */
    protected $fillable = [
        'user_id',
        'total',
        'client',
        'adresse',
        'contact',
        'email',
        'status',
    ];

    /**
     * ✅ Relation : une commande appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * ✅ Relation : une commande contient plusieurs produits (si tu as une table pivot commande_produit).
     */
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
                    ->withPivot('quantite', 'prix')
                    ->withTimestamps();
    }

    // Relation : une commande a plusieurs lignes
    public function lignes()
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }
}
