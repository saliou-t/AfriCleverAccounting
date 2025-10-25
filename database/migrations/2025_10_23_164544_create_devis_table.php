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
        Schema::create('devis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('numero_devis')->unique();
            $table->string('client_nom');
            $table->string('client_email')->nullable();
            $table->string('client_telephone')->nullable();
            $table->text('client_adresse')->nullable();
            $table->decimal('montant_ht', 15, 2);
            $table->decimal('taux_tva', 5, 2)->default(0);
            $table->decimal('montant_ttc', 15, 2);
            $table->string('devise')->default('XOF');
            $table->date('date_devis');
            $table->date('date_validite')->nullable();
            $table->string('statut')->default('brouillon'); // 'brouillon', 'envoye', 'accepte', 'refuse', 'expire'
            $table->text('notes')->nullable();
            $table->json('articles')->nullable(); // Articles/services proposés
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devis');
    }
};
