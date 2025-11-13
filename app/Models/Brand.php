<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Brand extends Model

{

    protected $fillable = ['nom', 'slug', 'description', 'logo'];


    public function produits()
    {

        return $this->hasMany(Produit::class);
    }
}
