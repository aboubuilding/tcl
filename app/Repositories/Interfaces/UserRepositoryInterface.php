<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer tous les utilisateurs ayant un rôle admin
     */
    public function getAdmins();

    /**
     * Récupérer tous les utilisateurs ayant un rôle juge
     */
    public function getJuges();

    /**
     * Récupérer tous les utilisateurs ayant un rôle greffier
     */
    public function getGreffiers();

    /**
     * Trouver un utilisateur par email
     */
    public function findByEmail(string $email): ?User;

    /**
     * Vérifier si un email existe déjà
     */
    public function emailExists(string $email): bool;

    /**
     * Changer le rôle d'un utilisateur
     */
    public function changeRole(int $userId, string $role): bool;
}