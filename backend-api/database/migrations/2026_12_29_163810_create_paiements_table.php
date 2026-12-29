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
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // parent payeur
            $table->foreignId('profil_repetiteur_id')->constrained()->onDelete('cascade');
            $table->decimal('montant', 10, 2);
            $table->string('mois'); // ex: "2026-12"
            $table->enum('methode', ['mtn_momo', 'orange_money'])->nullable();
            $table->enum('statut', ['en_attente', 'paye', 'echoue'])->default('en_attente');
            $table->string('reference')->nullable(); // numéro de transaction
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
