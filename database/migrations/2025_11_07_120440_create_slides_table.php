<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('img')->nullable();      // Image du slide
            $table->string('title1')->nullable();   // Premier titre
            $table->string('title2')->nullable();   // Deuxième titre
            $table->string('title3')->nullable();   // Troisième titre
            $table->string('text_lien')->nullable();     // Lien du bouton
            $table->string('lien')->nullable();     // Lien du bouton
            $table->boolean('status')->default(true);     // Lien du bouton
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
