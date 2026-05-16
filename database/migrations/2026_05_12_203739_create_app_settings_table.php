<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Migration : table app_settings (paramètres globaux de l'application).
 *
 * Pattern clé/valeur pour flexibilité maximale.
 * Les paramètres sont insérés avec des valeurs par défaut.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string'); // string, integer, boolean, file
            $table->string('label', 150)->nullable();       // libellé pour l'UI
            $table->string('group', 50)->default('general'); // groupement : general, threshold
            $table->timestamps();
        });

        // Valeurs par défaut
        DB::table('app_settings')->insert([
            [
                'key'   => 'university_name',
                'value' => 'Université Virtuelle de Côte d\'Ivoire',
                'type'  => 'string',
                'label' => 'Nom de l\'université',
                'group' => 'general',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'key'   => 'university_email',
                'value' => 'contact@uvci.edu',
                'type'  => 'string',
                'label' => 'Email de contact',
                'group' => 'general',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'key'   => 'university_logo',
                'value' => null,
                'type'  => 'file',
                'label' => 'Logo de l\'université',
                'group' => 'general',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'key'   => 'complementary_hours_threshold',
                'value' => '192',
                'type'  => 'integer',
                'label' => 'Seuil heures complémentaires (h/an)',
                'group' => 'threshold',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'key'   => 'teacher_grades',
                'value' => "Assistant\nMaitre-Assistant\nProfesseur",
                'type'  => 'string',
                'label' => 'Grades enseignants',
                'group' => 'teacher',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'key'   => 'teacher_statuses',
                'value' => "Permanent\nVacataire",
                'type'  => 'string',
                'label' => 'Statuts enseignants',
                'group' => 'teacher',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'key'   => 'teacher_departments',
                'value' => "Informatique\nSciences et technologies\nPedagogie numerique",
                'type'  => 'string',
                'label' => 'Departements',
                'group' => 'teacher',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
