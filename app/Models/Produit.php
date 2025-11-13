<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    // Table associée (facultatif si le nom suit la convention 'produits')
    protected $table = 'produits';

    // Champs autorisés pour l’insertion et la mise à jour
    protected $fillable = [
        'nom',
        'description',
        'image',
        'quantite',
        'prix',
        'categorie_id'
    ];
    // Un produit appartient à une catégorie
    public function categorie()
    {
    return $this->belongsTo(Categorie::class ,'categorie_id');
    }

 // Un produit appartient à une marque
    public function brand()
    {
    return $this->belongsTo(Brand::class);
    }

    public function lignes()
    {
        return $this->hasMany(LigneCommande::class);
    }


}



