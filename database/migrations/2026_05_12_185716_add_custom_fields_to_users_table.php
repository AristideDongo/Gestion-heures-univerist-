<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration : ajout des champs métier à la table users.
 *
 * Ajoute les colonnes nécessaires au domaine PCT-BD :
 * rôle, identité, grade, statut, département, taux horaire et
 * indicateur de changement de mot de passe obligatoire.
 */
return new class extends Migration {
    /**
     * Exécuter la migration.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rôle fonctionnel de l'utilisateur
            $table->enum('role', ['admin', 'secretary', 'teacher'])
                ->default('teacher')
                ->after('email');

            // Identité (Breeze ne génère que 'name', on ajoute prénom/nom)
            $table->string('first_name', 100)->nullable()->after('role');
            $table->string('last_name', 100)->nullable()->after('first_name');

            // Données spécifiques aux enseignants (nullable pour admin/secrétaire)
            $table->enum('grade', ['Assistant', 'Maître-Assistant', 'Professeur'])
                ->nullable()
                ->after('last_name');

            $table->enum('status', ['Permanent', 'Vacataire'])
                ->nullable()
                ->after('grade');

            $table->string('department', 150)->nullable()->after('status');

            $table->decimal('hourly_rate', 8, 2)->nullable()->after('department');

            // Sécurité : forcer le changement de mot de passe à la première connexion
            $table->boolean('must_change_password')->default(true)->after('hourly_rate');
            $table->timestamp('password_changed_at')->nullable()->after('must_change_password');
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'first_name',
                'last_name',
                'grade',
                'status',
                'department',
                'hourly_rate',
                'must_change_password',
                'password_changed_at',
            ]);
        });
    }
};
