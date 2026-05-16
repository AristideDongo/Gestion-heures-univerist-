<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Service TeacherService – Gestion métier des enseignants.
 *
 * Principe SRP : centralise la logique CRUD pour les enseignants,
 * indépendamment du contrôleur qui l'appelle (Admin ou Secrétaire).
 */
class TeacherService
{
    /**
     * Retourne la liste paginée des enseignants avec recherche optionnelle.
     *
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedTeachers(
        ?string $search = null, 
        ?string $grade = null, 
        ?string $status = null, 
        ?string $department = null, 
        int $perPage = 15
    ): LengthAwarePaginator
    {
        $query = User::teachers()->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($grade) {
            $query->where('grade', $grade);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($department) {
            $query->where('department', $department);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Crée un nouvel enseignant avec un mot de passe par défaut généré.
     * Le compte est forcé à changer son mot de passe au premier login.
     *
     * @param array $data
     * @return array{user: User, password: string}
     */
    public function createTeacher(array $data): array
    {
        // Générer un mot de passe par défaut (ex: 8 caractères)
        $defaultPassword = Str::random(8);

        $teacher = User::create([
            'name'                 => $data['first_name'] . ' ' . $data['last_name'],
            'first_name'           => $data['first_name'],
            'last_name'            => $data['last_name'],
            'email'                => $data['email'],
            'phone'                => $data['phone'] ?? null,
            'grade'                => $data['grade'],
            'status'               => $data['status'],
            'department'           => $data['department'],
            'hourly_rate'          => $data['hourly_rate'],
            'role'                 => User::ROLE_TEACHER,
            'password'             => Hash::make($defaultPassword),
            'must_change_password' => true, // Force le changement au 1er login
        ]);

        return [
            'user'     => $teacher,
            'password' => $defaultPassword,
        ];
    }

    /**
     * Met à jour les informations d'un enseignant.
     *
     * @param User  $teacher
     * @param array $data
     * @return User
     */
    public function updateTeacher(User $teacher, array $data): User
    {
        $teacher->update([
            'name'        => $data['first_name'] . ' ' . $data['last_name'],
            'first_name'  => $data['first_name'],
            'last_name'   => $data['last_name'],
            'email'       => $data['email'],
            'phone'       => $data['phone'] ?? null,
            'grade'       => $data['grade'],
            'status'      => $data['status'],
            'department'  => $data['department'],
            'hourly_rate' => $data['hourly_rate'],
        ]);

        return $teacher;
    }

    /**
     * Supprime logiquement un enseignant (Soft Delete).
     *
     * @param User $teacher
     * @return bool|null
     * @throws \Exception
     */
    public function deleteTeacher(User $teacher): ?bool
    {
        // TODO: Plus tard, vérifier s'il est lié à des cours/activités
        // Si oui, on peut lever une exception pour bloquer la suppression
        // if ($teacher->courses()->exists()) { ... }

        return $teacher->delete();
    }
}
