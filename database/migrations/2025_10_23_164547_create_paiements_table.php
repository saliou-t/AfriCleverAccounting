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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('facture_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('compte_id')->constrained()->onDelete('cascade');
            $table->decimal('montant', 15, 2);
            $table->string('devise')->default('XOF');
            $table->string('methode_paiement'); // 'orange_money', 'wave', 'virement', 'cheque', 'especes'
            $table->string('reference_paiement')->nullable();
            $table->date('date_paiement');
            $table->string('statut')->default('confirme'); // 'en_attente', 'confirme', 'echec', 'annule'
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Données de paiement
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
