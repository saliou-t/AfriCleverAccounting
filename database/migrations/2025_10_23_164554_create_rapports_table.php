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
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // 'quotidien', 'mensuel', 'annuel', 'personnalise'
            $table->string('titre');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->json('donnees'); // Données du rapport (revenus, dépenses, etc.)
            $table->string('format')->default('json'); // 'json', 'pdf', 'excel'
            $table->string('chemin_fichier')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};
