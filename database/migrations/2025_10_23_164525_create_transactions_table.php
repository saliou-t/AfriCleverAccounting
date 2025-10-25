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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('compte_id')->constrained()->onDelete('cascade');
            $table->string('type'); // 'recette', 'depense', 'transfert'
            $table->decimal('montant', 15, 2);
            $table->string('devise')->default('XOF');
            $table->string('categorie')->nullable();
            $table->text('description')->nullable();
            $table->date('date_transaction');
            $table->string('statut')->default('confirme'); // 'brouillon', 'confirme', 'annule'
            $table->json('metadata')->nullable(); // Données supplémentaires
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
