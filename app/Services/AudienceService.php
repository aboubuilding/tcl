<?php

namespace App\Services;

use App\Models\Audience;
use App\Repositories\AudienceRepositoryInterface;
use App\Repositories\AffaireRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AudienceService
{
    protected AudienceRepositoryInterface $audienceRepository;
    protected AffaireRepositoryInterface $affaireRepository;

    /**
     * Constructeur : injection des repositories
     */
    public function __construct(
        AudienceRepositoryInterface $audienceRepository,
        AffaireRepositoryInterface $affaireRepository
    ) {
        $this->audienceRepository = $audienceRepository;
        $this->affaireRepository = $affaireRepository;
    }

    /**
     * Crée une audience et lie les affaires
     */
    public function createAudience(array $data, array $affaireIds = []): Audience
    {
        return DB::transaction(function () use ($data, $affaireIds) {
            // Création de l'audience
            $audience = $this->audienceRepository->create($data);

            // Attacher les affaires si fournies
            if (!empty($affaireIds)) {
                foreach ($affaireIds as $affaireId) {
                    $affaire = $this->affaireRepository->find($affaireId);
                    if ($affaire) {
                        $audience->affaires()->attach($affaireId);
                    }
                }
            }

            return $audience;
        });
    }

    /**
     * Récupère une audience avec ses relations (affaires, juge, greffier)
     */
    public function getAudienceDetail(int $id): ?Audience
    {
        return $this->audienceRepository
                    ->with(['affaires', 'juge', 'greffier'])
                    ->find($id);
    }

    /**
     * Met à jour une audience et ses affaires
     */
    public function updateAudience(int $id, array $data, array $affaireIds = []): bool
    {
        return DB::transaction(function () use ($id, $data, $affaireIds) {
            $audience = $this->audienceRepository->find($id);
            if (!$audience) {
                throw new \Exception("Audience non trouvée pour l'ID : {$id}");
            }

            $this->audienceRepository->update($id, $data);

            // Synchroniser les affaires liées
            if (!empty($affaireIds)) {
                $audience->affaires()->sync($affaireIds);
            }

            return true;
        });
    }

    /**
     * Supprime une audience et détache ses affaires
     */
    public function deleteAudience(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $audience = $this->audienceRepository->find($id);
            if (!$audience) {
                throw new \Exception("Audience non trouvée pour l'ID : {$id}");
            }

            $audience->affaires()->detach();
            return $this->audienceRepository->delete($id);
        });
    }

    /**
     * Liste toutes les audiences actives
     */
    public function getActives(): Collection
    {
        return $this->audienceRepository->getActives();
    }

    /**
     * Liste les audiences à venir
     */
    public function getAVenir(): Collection
    {
        return $this->audienceRepository->getAVenir();
    }

    /**
     * Liste les audiences passées
     */
    public function getPassees(): Collection
    {
        return $this->audienceRepository->getPasse();
    }
}