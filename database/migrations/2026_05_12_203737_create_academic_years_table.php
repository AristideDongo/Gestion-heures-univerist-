<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration : table academic_years (années académiques).
 *
 * Une seule année peut être active à la fois (is_active = true).
 * Les années archivées conservent leur historique de taux horaires.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();

            // Ex: "2025-2026"
            $table->string('label', 20)->unique();

            $table->date('start_date');
            $table->date('end_date');

            // Une seule année active à la fois (gérée par AcademicYearService)
            $table->boolean('is_active')->default(false)->index();

            // Statut archivage manuel
            $table->boolean('is_archived')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};
