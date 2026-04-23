<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\JugeRepositoryInterface;

class JugeController extends Controller
{
    protected $jugeRepository;

    public function __construct(JugeRepositoryInterface $jugeRepository)
    {
        $this->jugeRepository = $jugeRepository;
    }

    /**
     * Liste paginée avec filtres
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'specialite', 'actif', 'etat']);

        $juges = $this->jugeRepository->paginateWithFilters($filters, 15);

        return view('juges.index', compact('juges', 'filters'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('juges.create');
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

        $this->jugeRepository->create($data);

        return redirect()->route('juges.index')
                         ->with('success', 'Juge créé avec succès');
    }

    /**
     * Détails avec audiences et jugements
     */
    public function show($id)
    {
        try {
            $juge = $this->jugeRepository->getWithAudiences($id);
            $jugements = $this->jugeRepository->getWithJugements($id);

            return view('juges.show', compact('juge', 'jugements'));
        } catch (\Exception $e) {
            return redirect()->route('juges.index')
                             ->with('error', 'Juge introuvable');
        }
    }

    /**
     * Formulaire d'édition
     */
    public function edit($id)
    {
        $juge = $this->jugeRepository->find($id);

        if (!$juge) {
            return redirect()->route('juges.index')
                             ->with('error', 'Juge introuvable');
        }

        return view('juges.edit', compact('juge'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $juge = $this->jugeRepository->find($id);

        if (!$juge) {
            return redirect()->route('juges.index')
                             ->with('error', 'Juge introuvable');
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

        $this->jugeRepository->update($id, $data);

        return redirect()->route('juges.index')
                         ->with('success', 'Juge mis à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $juge = $this->jugeRepository->find($id);

        if (!$juge) {
            return redirect()->route('juges.index')
                             ->with('error', 'Juge introuvable');
        }

        $this->jugeRepository->delete($id);

        return redirect()->route('juges.index')
                         ->with('success', 'Juge supprimé avec succès');
    }

    /**
     * Recherche simple
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $juges = $this->jugeRepository->search($term);

        return view('juges.index', compact('juges'));
    }

    /**
     * Liste des juges actifs
     */
    public function actifs()
    {
        $juges = $this->jugeRepository->getActifs();

        return view('juges.actifs', compact('juges'));
    }

    /**
     * Juges disponibles à une date
     */
    public function disponibles(Request $request)
    {
        $date = $request->input('date');

        $juges = $this->jugeRepository->getDisponiblesParDate($date);

        return view('juges.disponibles', compact('juges', 'date'));
    }

    /**
     * Statistiques
     */
    public function statistiques()
    {
        $stats = $this->jugeRepository->getStatistiquesJugements();
        $totalActifs = $this->jugeRepository->countActifs();

        return view('juges.statistiques', compact('stats', 'totalActifs'));
    }
}