<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\TexteJuridiqueRepositoryInterface;

class TexteJuridiqueController extends Controller
{
    protected $texteRepository;

    public function __construct(TexteJuridiqueRepositoryInterface $texteRepository)
    {
        $this->texteRepository = $texteRepository;
    }

    /**
     * Liste paginée avec filtres
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'type', 'categorie', 'actif']);

        $textes = $this->texteRepository->paginateWithFilters($filters, 15);

        return view('textes_juridiques.index', compact('textes', 'filters'));
    }

    /**
     * Vue publique (consultation des textes actifs)
     */
    public function public()
    {
        $textes = $this->texteRepository->getActifs();

        return view('textes_juridiques.public', compact('textes'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('textes_juridiques.create');
    }

    /**
     * Enregistrement
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'nullable|string|max:255',
            'categorie' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255',
            'actif' => 'boolean'
        ]);

        $this->texteRepository->create($data);

        return redirect()->route('textes.index')
                         ->with('success', 'Texte juridique créé avec succès');
    }

    /**
     * Détails d’un texte
     */
    public function show($id)
    {
        $texte = $this->texteRepository->find($id);

        if (!$texte) {
            return redirect()->route('textes.index')
                             ->with('error', 'Texte juridique introuvable');
        }

        return view('textes_juridiques.show', compact('texte'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $texte = $this->texteRepository->find($id);

        if (!$texte) {
            return redirect()->route('textes.index')
                             ->with('error', 'Texte juridique introuvable');
        }

        return view('textes_juridiques.edit', compact('texte'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $texte = $this->texteRepository->find($id);

        if (!$texte) {
            return redirect()->route('textes.index')
                             ->with('error', 'Texte juridique introuvable');
        }

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'nullable|string|max:255',
            'categorie' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255',
            'actif' => 'boolean'
        ]);

        $this->texteRepository->update($id, $data);

        return redirect()->route('textes.index')
                         ->with('success', 'Texte juridique mis à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $texte = $this->texteRepository->find($id);

        if (!$texte) {
            return redirect()->route('textes.index')
                             ->with('error', 'Texte juridique introuvable');
        }

        $this->texteRepository->delete($id);

        return redirect()->route('textes.index')
                         ->with('success', 'Texte juridique supprimé avec succès');
    }

    /**
     * Recherche avancée
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $textes = $this->texteRepository->search($term);

        return view('textes_juridiques.index', compact('textes'));
    }

    /**
     * Filtrer par type
     */
    public function parType($type)
    {
        $textes = $this->texteRepository->findByType($type);

        return view('textes_juridiques.type', compact('textes', 'type'));
    }

    /**
     * Filtrer par catégorie
     */
    public function parCategorie($categorie)
    {
        $textes = $this->texteRepository->findByCategorie($categorie);

        return view('textes_juridiques.categorie', compact('textes', 'categorie'));
    }

    /**
     * Recherche full-text juridique (option avancée)
     */
    public function rechercheAvancee(Request $request)
    {
        $filters = $request->only(['mot_cle', 'type', 'categorie']);

        $textes = $this->texteRepository->advancedSearch($filters);

        return view('textes_juridiques.resultats', compact('textes', 'filters'));
    }
}