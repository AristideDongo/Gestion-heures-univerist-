<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder UserSeeder – Comptes de démonstration et d'administration.
 *
 * Crée les 3 comptes de base :
 *   - 1 Admin (must_change_password = false pour faciliter les tests)
 *   - 1 Secrétaire
 *   - 1 Enseignant
 *
 * ⚠️  À NE PAS utiliser en production avec ces mots de passe.
 */
class UserSeeder extends Seeder
{
    /**
     * Exécuter le seeder.
     */
    public function run(): void
    {
        // ── Administrateur ─────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@uvci.edu'],
            [
                'name'                 => 'Admin UVCI',
                'first_name'           => 'Administrateur',
                'last_name'            => 'UVCI',
                'email'                => 'admin@uvci.edu',
                'password'             => Hash::make('Admin@1234'),
                'role'                 => User::ROLE_ADMIN,
                'must_change_password' => false,   // prêt à utiliser directement
                'email_verified_at'    => now(),
            ]
        );

        // ── Secrétaire principal ───────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'secretaire@uvci.edu'],
            [
                'name'                 => 'Secrétaire Principal',
                'first_name'           => 'Marie',
                'last_name'            => 'Koné',
                'email'                => 'secretaire@uvci.edu',
                'password'             => Hash::make('Secret@1234'),
                'role'                 => User::ROLE_SECRETARY,
                'department'           => 'Scolarité',
                'must_change_password' => true,    // devra changer au premier login
                'email_verified_at'    => now(),
            ]
        );

        // ── Enseignant ─────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'enseignant@uvci.edu'],
            [
                'name'                 => 'Enseignant Demo',
                'first_name'           => 'Aristide',
                'last_name'            => 'N\'Guessan',
                'email'                => 'enseignant@uvci.edu',
                'password'             => Hash::make('Teach@1234'),
                'role'                 => User::ROLE_TEACHER,
                'grade'                => 'Maître-Assistant',
                'status'               => 'Permanent',
                'department'           => 'Informatique',
                'hourly_rate'          => 5000.00,
                'must_change_password' => true,    // devra changer au premier login
                'email_verified_at'    => now(),
            ]
        );

        $this->command->info('✅ Comptes de démonstration créés :');
        $this->command->table(
            ['Rôle', 'Email', 'Mot de passe', 'Doit changer mdp'],
            [
                [User::ROLE_ADMIN,     'admin@uvci.edu',      'Admin@1234',  'Non'],
                [User::ROLE_SECRETARY, 'secretaire@uvci.edu', 'Secret@1234', 'Oui'],
                [User::ROLE_TEACHER,   'enseignant@uvci.edu', 'Teach@1234',  'Oui'],
            ]
        );
    }
}
