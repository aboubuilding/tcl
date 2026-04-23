<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\AnnonceRepositoryInterface;
use Illuminate\Support\Facades\Log;

class AnnonceController extends Controller
{
    protected AnnonceRepositoryInterface $annonceRepository;

    public function __construct(AnnonceRepositoryInterface $annonceRepository)
    {
        $this->middleware('auth');

        $this->annonceRepository = $annonceRepository;
    }

    /* =========================================================
     * SECTION WEB (UTILISATEUR / PUBLIC)
     * ========================================================= */

    /**
     * Liste des annonces publiées et actives
     */
    public function index()
    {
        $annonces = $this->annonceRepository->getPublieesActives();

        return view('annonces.index', compact('annonces'));
    }

    /**
     * Détail d'une annonce
     */
    public function show($id)
    {
        $annonce = $this->annonceRepository->find($id);

        abort_if(!$annonce, 404);

        return view('annonces/admin.show', compact('annonce'));
    }

    /**
     * Recherche annonces côté web
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $annonces = $this->annonceRepository->search($term);

        return view('annonces.search', compact('annonces', 'term'));
    }

    /**
     * Filtrage avancé web (optionnel)
     */
    public function filter(Request $request)
    {
        $filters = $request->only([
            'date_debut',
            'date_fin',
            'statut',
            'type'
        ]);

        $annonces = $this->annonceRepository->paginateWithFilters($filters);

        return view('annonces.index', compact('annonces', 'filters'));
    }

    /* =========================================================
     * SECTION ADMIN
     * ========================================================= */

    /**
     * Dashboard annonces admin
     */
    public function adminIndex()
    {
        $annonces = $this->annonceRepository->paginateWithFilters([], 20);
        $totalPubliees = $this->annonceRepository->countPubliees();
        $statistiques = $this->annonceRepository->getStatistiquesParMois();

        return view('admin.annonces.index', compact(
            'annonces',
            'totalPubliees',
            'statistiques'
        ));
    }

    /**
     * Formulaire création
     */
    public function create()
    {
        return view('admin.annonces.create');
    }

    /**
     * Enregistrer une annonce
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'date_publication' => 'nullable|date',
            'statut' => 'nullable|string',
        ]);

        try {
            $this->annonceRepository->create($validated);

            return redirect()
                ->route('admin.annonces.index')
                ->with('success', 'Annonce créée avec succès');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur lors de la création');
        }
    }

    /**
     * Formulaire édition
     */
    public function edit($id)
    {
        $annonce = $this->annonceRepository->find($id);

        abort_if(!$annonce, 404);

        return view('admin.annonces.edit', compact('annonce'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'date_publication' => 'nullable|date',
            'statut' => 'nullable|string',
        ]);

        try {
            $this->annonceRepository->update($id, $validated);

            return redirect()
                ->route('admin.annonces.index')
                ->with('success', 'Annonce mise à jour');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        try {
            $this->annonceRepository->delete($id);

            return redirect()
                ->route('admin.annonces.index')
                ->with('success', 'Annonce supprimée');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur lors de la suppression');
        }
    }

    /* =========================================================
     * ACTIONS MÉTIER AVANCÉES
     * ========================================================= */

    /**
     * Publier une annonce
     */
    public function publier($id)
    {
        try {
            $this->annonceRepository->publier($id);

            return back()->with('success', 'Annonce publiée');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur publication');
        }
    }

    /**
     * Dépublier une annonce
     */
    public function depublier($id)
    {
        try {
            $this->annonceRepository->depublier($id);

            return back()->with('success', 'Annonce dépubliée');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur dépublication');
        }
    }

    /**
     * Programmer publication
     */
    public function programmer(Request $request, $id)
    {
        $request->validate([
            'date_publication' => 'required|date|after:now'
        ]);

        try {
            $this->annonceRepository->programmerPublication(
                $id,
                $request->date_publication
            );

            return back()->with('success', 'Publication programmée');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur programmation');
        }
    }

    /* =========================================================
     * STATISTIQUES ADMIN
     * ========================================================= */

    /**
     * Statistiques globales
     */
    public function statistiques()
    {
        $totalPubliees = $this->annonceRepository->countPubliees();
        $parMois = $this->annonceRepository->getStatistiquesParMois();
        $recentes = $this->annonceRepository->getLatest(10);

        return view('admin.annonces.statistiques', compact(
            'totalPubliees',
            'parMois',
            'recentes'
        ));
    }
}