<?php

namespace App\Services\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserService
{
    public function getAdministrators()
    {
        return User::whereIn('role', [
            User::ROLE_ADMIN, 
            User::ROLE_SECRETARY,
            User::ROLE_DIRECTOR,
            User::ROLE_ACCOUNTANT
        ])->latest()->paginate(10)->withQueryString();
    }

    public function createUser(array $data)
    {
        $defaultPassword = Str::random(8);

        $user = User::create([
            'name'                 => $data['first_name'] . ' ' . $data['last_name'],
            'first_name'           => $data['first_name'],
            'last_name'            => $data['last_name'],
            'email'                => $data['email'],
            'role'                 => $data['role'],
            'password'             => Hash::make($defaultPassword),
            'must_change_password' => true,
        ]);

        return [
            'user'     => $user,
            'password' => $defaultPassword,
        ];
    }

    public function updateUser(User $user, array $data)
    {
        $user->update([
            'name'       => $data['first_name'] . ' ' . $data['last_name'],
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'role'       => $data['role'],
        ]);

        return $user;
    }

    public function deleteUser(User $user)
    {
        if (auth()->id() === $user->id) {
            throw new \RuntimeException("Vous ne pouvez pas supprimer votre propre compte.");
        }

        return $user->delete();
    }
}
