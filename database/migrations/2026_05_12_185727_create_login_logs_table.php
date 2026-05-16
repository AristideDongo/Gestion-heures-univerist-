<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration : création de la table login_logs.
 *
 * Enregistre chaque tentative de connexion (succès ou échec)
 * pour audit de sécurité conformément aux exigences du Feature 08.
 */
return new class extends Migration
{
    /**
     * Exécuter la migration.
     */
    public function up(): void
    {
        Schema::create('login_logs', function (Blueprint $table) {
            $table->id();

            // Référence à l'utilisateur (null si l'email n'existe pas)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Email saisi lors de la tentative
            $table->string('email')->index();

            // Informations réseau
            $table->string('ip_address', 45)->nullable();   // supporte IPv6
            $table->text('user_agent')->nullable();

            // Résultat de la tentative
            $table->boolean('success')->default(false);
            $table->string('failed_reason')->nullable();    // 'bad_credentials', 'throttle', etc.

            // Seul created_at est utile (pas de mise à jour sur un log)
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_logs');
    }
};
