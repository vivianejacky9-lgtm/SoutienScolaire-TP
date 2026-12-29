<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profil_repetiteurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('matieres'); // ex: ["Maths", "Physique"]
            $table->json('niveaux'); // ex: ["6e", "3e", "Terminale"]
            $table->json('diplomes'); // liste des diplômes
            $table->boolean('diplome_verifie')->default(false);
            $table->decimal('tarif_horaire', 8, 2);
            $table->json('disponibilites'); // ex: {"lundi": ["14h-16h"]}
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('adresse')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_repetiteurs');
    }
};
