<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserService
{
    protected UserRepositoryInterface $userRepository;

    /**
     * Constructeur : injection du repository
     */
    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function create(array $data): User
    {
        // Hash du mot de passe
        $data['password'] = Hash::make($data['password']);

        return $this->userRepository->create($data);
    }

    /**
     * Met à jour un utilisateur existant
     */
    public function update(int $userId, array $data): User
    {
        if (isset($data['password']) && $data['password']) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']); // ne pas écraser le mot de passe si vide
        }

        return $this->userRepository->update($userId, $data);
    }

    /**
     * Supprime un utilisateur
     */
    public function delete(int $userId): bool
    {
        return $this->userRepository->delete($userId);
    }

    /**
     * Récupère un utilisateur par son ID
     */
    public function find(int $userId): ?User
    {
        return $this->userRepository->find($userId);
    }

    /**
     * Récupère tous les utilisateurs
     */
    public function all(): Collection
    {
        return $this->userRepository->all();
    }

    /**
     * Recherche un utilisateur par email
     */
    public function findByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    /**
     * Vérifie les identifiants d'un utilisateur
     */
    public function authenticate(string $email, string $password): ?User
    {
        $user = $this->findByEmail($email);

        if ($user && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }

    /**
     * Active ou désactive un utilisateur
     */
    public function toggleActive(int $userId, bool $active): bool
    {
        return $this->userRepository->update($userId, ['active' => $active]);
    }
}