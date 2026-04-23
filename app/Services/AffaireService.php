<?php

namespace App\Services;

use App\Models\Affaire;
use App\Repositories\AffaireRepositoryInterface;
use App\Repositories\AudienceRepositoryInterface;
use App\Repositories\JugementRepositoryInterface;
use App\Repositories\PieceRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AffaireService
{
    protected AffaireRepositoryInterface $affaireRepository;
    protected AudienceRepositoryInterface $audienceRepository;
    protected JugementRepositoryInterface $jugementRepository;
    protected PieceRepositoryInterface $pieceRepository;

    /**
     * Constructeur : injection des repositories
     */
    public function __construct(
        AffaireRepositoryInterface $affaireRepository,
        AudienceRepositoryInterface $audienceRepository,
        JugementRepositoryInterface $jugementRepository,
        PieceRepositoryInterface $pieceRepository
    ) {
        $this->affaireRepository = $affaireRepository;
        $this->audienceRepository = $audienceRepository;
        $this->jugementRepository = $jugementRepository;
        $this->pieceRepository = $pieceRepository;
    }

    /**
     * Créer une nouvelle affaire avec validation simple
     */
    public function createAffaire(array $data): Affaire
    {
        // Exemple : génération d'un numéro de dossier si non fourni
        if (empty($data['num_dossier'])) {
            $data['num_dossier'] = $this->generateNumDossier();
        }

        return $this->affaireRepository->create($data);
    }

    /**
     * Récupère une affaire avec toutes ses relations importantes
     */
    public function getAffaireDetail(int $id): ?Affaire
    {
        return $this->affaireRepository->with(['typeAffaire', 'jugements', 'pieces', 'audiences'])
                                       ->find($id);
    }

    /**
     * Met à jour le statut d'une affaire
     */
    public function updateStatut(int $id, string $statut): bool
    {
        return $this->affaireRepository->update($id, ['statut' => $statut]);
    }

    /**
     * Supprime une affaire (transaction sécurisée)
     */
    public function deleteAffaire(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            // Supprimer les pièces associées
            $pieces = $this->pieceRepository->getByAffaireId($id);
            foreach ($pieces as $piece) {
                $this->pieceRepository->delete($piece->id);
            }

            // Supprimer les jugements associés
            $jugements = $this->jugementRepository->getByAffaireId($id);
            foreach ($jugements as $jugement) {
                $this->jugementRepository->delete($jugement->id);
            }

            // Détacher les audiences
            $this->audienceRepository->detachAffaire($id);

            // Supprimer l'affaire
            return $this->affaireRepository->delete($id);
        });
    }

    /**
     * Générer un numéro de dossier unique
     */
    protected function generateNumDossier(): string
    {
        return 'AFR-' . strtoupper(uniqid());
    }

    /**
     * Liste des affaires actives
     */
    public function getActives(): Collection
    {
        return $this->affaireRepository->getActives();
    }
}