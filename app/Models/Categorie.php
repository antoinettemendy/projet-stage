<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['nom','parent_id'];

    // Relation parent
    public function parent()
    {
        return $this->belongsTo(Categorie::class, 'parent_id');
    }

    // Relation enfants
    public function enfants()
    {
        return $this->hasMany(Categorie::class, 'parent_id');
    }


    // Une catégorie peut avoir plusieurs produits
    public function produits()
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }

}

