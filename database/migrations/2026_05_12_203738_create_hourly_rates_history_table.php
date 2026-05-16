<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration : table hourly_rates_history (historique des taux horaires par grade).
 *
 * Chaque année académique peut avoir des taux différents par grade.
 * Contrainte unique : (academic_year_id, grade) → un seul taux par grade/année.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hourly_rates_history', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_year_id')
                  ->constrained('academic_years')
                  ->cascadeOnDelete();

            $table->enum('grade', ['Assistant', 'Maître-Assistant', 'Professeur', 'Vacataire']);

            // Taux en FCFA (ou toute devise configurée)
            $table->decimal('rate', 10, 2);

            // Un seul taux par grade par année
            $table->unique(['academic_year_id', 'grade']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hourly_rates_history');
    }
};
