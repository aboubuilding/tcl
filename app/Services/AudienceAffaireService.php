<?php

namespace App\Services;

use App\Models\AudienceAffaire;
use App\Repositories\AudienceAffaireRepositoryInterface;
use App\Repositories\AudienceRepositoryInterface;
use App\Repositories\AffaireRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class AudienceAffaireService
{
    protected AudienceAffaireRepositoryInterface $audienceAffaireRepository;
    protected AudienceRepositoryInterface $audienceRepository;
    protected AffaireRepositoryInterface $affaireRepository;

    /**
     * Constructeur : injection des repositories
     */
    public function __construct(
        AudienceAffaireRepositoryInterface $audienceAffaireRepository,
        AudienceRepositoryInterface $audienceRepository,
        AffaireRepositoryInterface $affaireRepository
    ) {
        $this->audienceAffaireRepository = $audienceAffaireRepository;
        $this->audienceRepository = $audienceRepository;
        $this->affaireRepository = $affaireRepository;
    }

    /**
     * Crée un lien Audience <-> Affaire
     */
    public function attach(int $audienceId, int $affaireId): AudienceAffaire
    {
        return DB::transaction(function () use ($audienceId, $affaireId) {
            $audience = $this->audienceRepository->find($audienceId);
            $affaire = $this->affaireRepository->find($affaireId);

            if (!$audience || !$affaire) {
                throw new \Exception("Audience ou Affaire non trouvée.");
            }

            // Vérifie si le lien existe déjà
            $existing = $this->audienceAffaireRepository->findByAudienceAndAffaire($audienceId, $affaireId);
            if ($existing) {
                return $existing;
            }

            return $this->audienceAffaireRepository->create([
                'audience_id' => $audienceId,
                'affaire_id' => $affaireId,
                'etat' => 1,
            ]);
        });
    }

    /**
     * Supprime un lien Audience <-> Affaire
     */
    public function detach(int $audienceId, int $affaireId): bool
    {
        return DB::transaction(function () use ($audienceId, $affaireId) {
            $relation = $this->audienceAffaireRepository->findByAudienceAndAffaire($audienceId, $affaireId);

            if (!$relation) {
                throw new \Exception("Lien Audience-Affaire non trouvé.");
            }

            return $this->audienceAffaireRepository->delete($relation->id);
        });
    }

    /**
     * Récupère tous les liens pour une audience donnée
     */
    public function getAffairesByAudience(int $audienceId): Collection
    {
        return $this->audienceAffaireRepository->getByAudience($audienceId);
    }

    /**
     * Récupère tous les liens pour une affaire donnée
     */
    public function getAudiencesByAffaire(int $affaireId): Collection
    {
        return $this->audienceAffaireRepository->getByAffaire($affaireId);
    }

    /**
     * Active ou désactive un lien Audience-Affaire
     */
    public function toggleEtat(int $audienceAffaireId, int $etat): bool
    {
        return $this->audienceAffaireRepository->update($audienceAffaireId, ['etat' => $etat]);
    }
}