<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\FaqRepositoryInterface;

class FaqController extends Controller
{
    protected $faqRepository;

    public function __construct(FaqRepositoryInterface $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }

    /**
     * Liste paginée avec filtres
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'categorie', 'actif']);

        $faqs = $this->faqRepository->paginateWithFilters($filters, 15);

        return view('faqs.index', compact('faqs', 'filters'));
    }

    /**
     * Affichage public (FAQ visible côté utilisateur)
     */
    public function public()
    {
        $faqs = $this->faqRepository->getActifs();

        return view('faqs.public', compact('faqs'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('faqs.create');
    }

    /**
     * Enregistrement
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'reponse' => 'required|string',
            'categorie' => 'nullable|string|max:255',
            'actif' => 'boolean'
        ]);

        $this->faqRepository->create($data);

        return redirect()->route('faqs.index')
                         ->with('success', 'FAQ créée avec succès');
    }

    /**
     * Détails
     */
    public function show($id)
    {
        $faq = $this->faqRepository->find($id);

        if (!$faq) {
            return redirect()->route('faqs.index')
                             ->with('error', 'FAQ introuvable');
        }

        return view('faqs.show', compact('faq'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $faq = $this->faqRepository->find($id);

        if (!$faq) {
            return redirect()->route('faqs.index')
                             ->with('error', 'FAQ introuvable');
        }

        return view('faqs.edit', compact('faq'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $faq = $this->faqRepository->find($id);

        if (!$faq) {
            return redirect()->route('faqs.index')
                             ->with('error', 'FAQ introuvable');
        }

        $data = $request->validate([
            'question' => 'required|string|max:500',
            'reponse' => 'required|string',
            'categorie' => 'nullable|string|max:255',
            'actif' => 'boolean'
        ]);

        $this->faqRepository->update($id, $data);

        return redirect()->route('faqs.index')
                         ->with('success', 'FAQ mise à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $faq = $this->faqRepository->find($id);

        if (!$faq) {
            return redirect()->route('faqs.index')
                             ->with('error', 'FAQ introuvable');
        }

        $this->faqRepository->delete($id);

        return redirect()->route('faqs.index')
                         ->with('success', 'FAQ supprimée avec succès');
    }

    /**
     * Recherche
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $faqs = $this->faqRepository->search($term);

        return view('faqs.index', compact('faqs'));
    }

    /**
     * Filtrer par catégorie
     */
    public function parCategorie($categorie)
    {
        $faqs = $this->faqRepository->findByCategorie($categorie);

        return view('faqs.categorie', compact('faqs', 'categorie'));
    }
}