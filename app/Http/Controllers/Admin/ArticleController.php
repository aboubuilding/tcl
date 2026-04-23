<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ArticleController extends Controller
{
    protected ArticleRepositoryInterface $articleRepository;

    public function __construct(ArticleRepositoryInterface $articleRepository)
    {
        $this->middleware('auth')->except(['index', 'show', 'showBySlug', 'search']);

        $this->articleRepository = $articleRepository;
    }

    /* =========================================================
     * SECTION WEB (PUBLIC)
     * ========================================================= */

    /**
     * Liste des articles publiés et actifs
     */
    public function index()
    {
        $articles = $this->articleRepository->getPubliesActifs();

        return view('articles.index', compact('articles'));
    }

    /**
     * Détail article par ID
     */
    public function show($id)
    {
        $article = $this->articleRepository->find($id);

        abort_if(!$article, 404);

        return view('articles.show', compact('article'));
    }

    /**
     * Détail article par slug (SEO)
     */
    public function showBySlug(string $slug)
    {
        $article = $this->articleRepository->findBySlug($slug);

        abort_if(!$article, 404);

        return view('articles.show', compact('article'));
    }

    /**
     * Recherche publique
     */
    public function search(Request $request)
    {
        $term = $request->input('q');

        $articles = $this->articleRepository->search($term);

        return view('articles.search', compact('articles', 'term'));
    }

    /**
     * Filtrage public avancé
     */
    public function filter(Request $request)
    {
        $filters = $request->only([
            'date_debut',
            'date_fin',
            'statut',
            'categorie'
        ]);

        $articles = $this->articleRepository->paginateWithFilters($filters);

        return view('articles.index', compact('articles', 'filters'));
    }

    /* =========================================================
     * SECTION ADMIN
     * ========================================================= */

    /**
     * Dashboard articles admin
     */
    public function adminIndex()
    {
        $articles = $this->articleRepository->paginateWithFilters([], 20);
        $totalPublies = $this->articleRepository->countPublies();
        $statistiques = $this->articleRepository->getStatistiquesParMois();
        $recentes = $this->articleRepository->getLatest(10);

        return view('admin.articles.index', compact(
            'articles',
            'totalPublies',
            'statistiques',
            'recentes'
        ));
    }

    /**
     * Formulaire création
     */
    public function create()
    {
        return view('admin.articles.create');
    }

    /**
     * Enregistrer article
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'slug' => 'nullable|string|unique:articles,slug',
            'date_publication' => 'nullable|date',
            'statut' => 'nullable|string',
        ]);

        try {
            $this->articleRepository->create($validated);

            return redirect()
                ->route('admin.articles.index')
                ->with('success', 'Article créé avec succès');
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
        $article = $this->articleRepository->find($id);

        abort_if(!$article, 404);

        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Mise à jour article
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'slug' => 'nullable|string',
            'date_publication' => 'nullable|date',
            'statut' => 'nullable|string',
        ]);

        try {
            $this->articleRepository->update($id, $validated);

            return redirect()
                ->route('admin.articles.index')
                ->with('success', 'Article mis à jour');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur lors de la mise à jour');
        }
    }

    /**
     * Suppression article
     */
    public function destroy($id)
    {
        try {
            $this->articleRepository->delete($id);

            return redirect()
                ->route('admin.articles.index')
                ->with('success', 'Article supprimé');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur lors de la suppression');
        }
    }

    /* =========================================================
     * ACTIONS MÉTIER AVANCÉES
     * ========================================================= */

    /**
     * Publier un article
     */
    public function publier($id)
    {
        try {
            $this->articleRepository->publier($id);

            return back()->with('success', 'Article publié');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur publication');
        }
    }

    /**
     * Dépublier un article
     */
    public function depublier($id)
    {
        try {
            $this->articleRepository->depublier($id);

            return back()->with('success', 'Article dépublié');
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return back()->with('error', 'Erreur dépublication');
        }
    }

    /**
     * Programmer publication article
     */
    public function programmer(Request $request, $id)
    {
        $request->validate([
            'date_publication' => 'required|date|after:now'
        ]);

        try {
            $this->articleRepository->programmerPublication(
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
     * Statistiques globales articles
     */
    public function statistiques()
    {
        $totalPublies = $this->articleRepository->countPublies();
        $parMois = $this->articleRepository->getStatistiquesParMois();
        $recentes = $this->articleRepository->getLatest(10);
        $entreDeuxDates = $this->articleRepository->getBetweenDates(
            now()->subMonth()->toDateString(),
            now()->toDateString()
        );

        return view('admin.articles.statistiques', compact(
            'totalPublies',
            'parMois',
            'recentes',
            'entreDeuxDates'
        ));
    }
}