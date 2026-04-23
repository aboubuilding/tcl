<?php

namespace App\Services;

use App\Models\Jugement;
use App\Repositories\JugementRepositoryInterface;
use App\Repositories\AffaireRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class JugementService
{
    protected JugementRepositoryInterface $jugementRepository;
    protected AffaireRepositoryInterface $affaireRepository;

    /**
     * Constructeur : injection des repositories
     */
    public function __construct(
        JugementRepositoryInterface $jugementRepository,
        AffaireRepositoryInterface $affaireRepository
    ) {
        $this->jugementRepository = $jugementRepository;
        $this->affaireRepository = $affaireRepository;
    }

    /**
     * Créer un jugement pour une affaire
     */
    public function createJugement(array $data): Jugement
    {
        // Vérifie que l'affaire existe
        $affaire = $this->affaireRepository->find($data['affaire_id']);
        if (!$affaire) {
            throw new \Exception("Affaire non trouvée pour l'ID : {$data['affaire_id']}");
        }

        // Crée le jugement
        return $this->jugementRepository->create($data);
    }

    /**
     * Récupère un jugement avec ses relations
     */
    public function getJugementDetail(int $id): ?Jugement
    {
        return $this->jugementRepository
                    ->with(['affaire', 'juge', 'audiences'])
                    ->find($id);
    }

    /**
     * Met à jour un jugement
     */
    public function updateJugement(int $id, array $data): bool
    {
        return $this->jugementRepository->update($id, $data);
    }

    /**
     * Supprime un jugement en transaction
     */
    public function deleteJugement(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return $this->jugementRepository->delete($id);
        });
    }

    /**
     * Liste tous les jugements valides
     */
    public function getValides(): Collection
    {
        return $this->jugementRepository->getValides();
    }

    /**
     * Liste des jugements d'une affaire donnée
     */
    public function getByAffaireId(int $affaireId): Collection
    {
        return $this->jugementRepository->getByAffaireId($affaireId);
    }
}