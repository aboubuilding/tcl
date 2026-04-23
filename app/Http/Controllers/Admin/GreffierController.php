<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\GreffierRepositoryInterface;

class GreffierController extends Controller
{
    protected $greffierRepository;

    public function __construct(GreffierRepositoryInterface $greffierRepository)
    {
        $this->greffierRepository = $greffierRepository;
    }

    /**
     * Liste paginée avec filtres
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'actif', 'etat']);

        $greffiers = $this->greffierRepository->paginateWithFilters($filters, 15);

        return view('greffiers.index', compact('greffiers', 'filters'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('greffiers.create');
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
            'actif' => 'boolean',
            'etat' => 'integer'
        ]);

        $this->greffierRepository->create($data);

        return redirect()->route('greffiers.index')
                         ->with('success', 'Greffier créé avec succès');
    }

    /**
     * Détails avec audiences et affaires
     */
    public function show($id)
    {
        try {
            $greffier = $this->greffierRepository->getWithAudiences($id);
            $affaires = $this->greffierRepository->getWithAffaires($id);

            return view('greffiers.show', compact('greffier', 'affaires'));
        } catch (\Exception $e) {
            return redirect()->route('greffiers.index')
                             ->with('error', 'Greffier introuvable');
        }
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $greffier = $this->greffierRepository->find($id);

        if (!$greffier) {
            return redirect()->route('greffiers.index')
                             ->with('error', 'Greffier introuvable');
        }

        return view('greffiers.edit', compact('greffier'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $greffier = $this->greffierRepository->find($id);

        if (!$greffier) {
            return redirect()->route('greffiers.index')
                             ->with('error', 'Greffier introuvable');
        }

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'actif' => 'boolean',
            'etat' => 'integer'
        ]);

        $this->greffierRepository->update($id, $data);

        return redirect()->route('greffiers.index')
                         ->with('success', 'Greffier mis à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $greffier = $this->greffierRepository->find($id);

        if (!$greffier) {
            return redirect()->route('greffiers.index')
                             ->with('error', 'Greffier introuvable');
        }

        $this->greffierRepository->delete($id);

        return redirect()->route('greffiers.index')
                         ->with('success', 'Greffier supprimé avec succès');
    }

    /**
     * Recherche
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $greffiers = $this->greffierRepository->search($term);

        return view('greffiers.index', compact('greffiers'));
    }

    /**
     * Liste des greffiers actifs
     */
    public function actifs()
    {
        $greffiers = $this->greffierRepository->getActifs();

        return view('greffiers.actifs', compact('greffiers'));
    }

    /**
     * Disponibilité par date
     */
    public function disponibles(Request $request)
    {
        $date = $request->input('date');

        $greffiers = $this->greffierRepository->getDisponiblesParDate($date);

        return view('greffiers.disponibles', compact('greffiers', 'date'));
    }

    /**
     * Statistiques
     */
    public function statistiques()
    {
        $stats = $this->greffierRepository->getStatistiques();
        $totalActifs = $this->greffierRepository->countActifs();

        return view('greffiers.statistiques', compact('stats', 'totalActifs'));
    }
}