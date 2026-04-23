<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\ExpertRepositoryInterface;

class ExpertController extends Controller
{
    protected $expertRepository;

    public function __construct(ExpertRepositoryInterface $expertRepository)
    {
        $this->expertRepository = $expertRepository;
    }

    /**
     * Liste paginée avec filtres
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'specialite', 'actif', 'etat']);

        $experts = $this->expertRepository->paginateWithFilters($filters, 15);

        return view('experts.index', compact('experts', 'filters'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('experts.create');
    }

    /**
     * Enregistrement
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'specialite' => 'nullable|string|max:255',
            'actif' => 'boolean',
            'etat' => 'integer'
        ]);

        $this->expertRepository->create($data);

        return redirect()->route('experts.index')
                         ->with('success', 'Expert créé avec succès');
    }

    /**
     * Détails complets (relations incluses)
     */
    public function show($id)
    {
        try {
            $expert = $this->expertRepository->getFullDetails($id);

            return view('experts.show', compact('expert'));
        } catch (\Exception $e) {
            return redirect()->route('experts.index')
                             ->with('error', 'Expert introuvable');
        }
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $expert = $this->expertRepository->find($id);

        if (!$expert) {
            return redirect()->route('experts.index')
                             ->with('error', 'Expert introuvable');
        }

        return view('experts.edit', compact('expert'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $expert = $this->expertRepository->find($id);

        if (!$expert) {
            return redirect()->route('experts.index')
                             ->with('error', 'Expert introuvable');
        }

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'specialite' => 'nullable|string|max:255',
            'actif' => 'boolean',
            'etat' => 'integer'
        ]);

        $this->expertRepository->update($id, $data);

        return redirect()->route('experts.index')
                         ->with('success', 'Expert mis à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $expert = $this->expertRepository->find($id);

        if (!$expert) {
            return redirect()->route('experts.index')
                             ->with('error', 'Expert introuvable');
        }

        $this->expertRepository->delete($id);

        return redirect()->route('experts.index')
                         ->with('success', 'Expert supprimé avec succès');
    }

    /**
     * Recherche
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $experts = $this->expertRepository->search($term);

        return view('experts.index', compact('experts'));
    }

    /**
     * Liste des experts actifs
     */
    public function actifs()
    {
        $experts = $this->expertRepository->getActifs();

        return view('experts.actifs', compact('experts'));
    }

    /**
     * Filtrer par spécialité
     */
    public function parSpecialite($specialite)
    {
        $experts = $this->expertRepository->findBySpecialite($specialite);

        return view('experts.specialite', compact('experts', 'specialite'));
    }

    /**
     * Disponibilité par date
     */
    public function disponibles(Request $request)
    {
        $date = $request->input('date');

        $experts = $this->expertRepository->getDisponiblesParDate($date);

        return view('experts.disponibles', compact('experts', 'date'));
    }

    /**
     * Statistiques
     */
    public function statistiques()
    {
        $stats = $this->expertRepository->getStatistiques();
        $totalActifs = $this->expertRepository->countActifs();

        return view('experts.statistiques', compact('stats', 'totalActifs'));
    }
}