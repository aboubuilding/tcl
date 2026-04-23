<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    /**
     * Le modèle associé
     */
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * =========================
     * RÔLES
     * =========================
     */

    public function getAdmins()
    {
        return $this->model->where('role', 'admin')->get();
    }

    public function getJuges()
    {
        return $this->model->where('role', 'juge')->get();
    }

    public function getGreffiers()
    {
        return $this->model->where('role', 'greffier')->get();
    }

    /**
     * =========================
     * RECHERCHE
     * =========================
     */

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function emailExists(string $email): bool
    {
        return $this->model->where('email', $email)->exists();
    }

    /**
     * =========================
     * METIER
     * =========================
     */

    public function changeRole(int $userId, string $role): bool
    {
        $user = $this->model->find($userId);

        if (!$user) {
            return false;
        }

        return $user->update([
            'role' => $role
        ]);
    }
}