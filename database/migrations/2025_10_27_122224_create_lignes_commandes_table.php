<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lignes_commandes', function (Blueprint $table) {
            $table->id(); // Clé primaire

            // ✅ Convention Laravel : clé étrangère = nom_table_singulier + _id
            $table->unsignedBigInteger('commande_id');
            $table->unsignedBigInteger('produit_id');

            $table->integer('quantite');
            $table->decimal('prix_unitaire', 10, 2);
            $table->timestamps();

            // 🔗 Clés étrangères corrigées
            $table->foreign('commande_id')
                ->references('id')
                ->on('commandes')
                ->onDelete('cascade');

            $table->foreign('produit_id')
                ->references('id')
                ->on('produits')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_commandes');
    }
};
