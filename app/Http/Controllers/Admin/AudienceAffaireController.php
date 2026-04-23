<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AudienceAffaireService;
use Illuminate\Support\Facades\Validator;

class AudienceAffaireController extends Controller
{
    protected AudienceAffaireService $audienceAffaireService;

    /**
     * Constructeur
     */
    public function __construct(AudienceAffaireService $audienceAffaireService)
    {
        $this->audienceAffaireService = $audienceAffaireService;
    }

    /**
     * Lister les liens (admin)
     */
    public function index(Request $request)
    {
        $audienceId = $request->get('audience_id');
        $affaireId = $request->get('affaire_id');

        $liens = [];

        if ($audienceId) {
            $liens = $this->audienceAffaireService->getAffairesByAudience($audienceId);
        }

        if ($affaireId) {
            $liens = $this->audienceAffaireService->getAudiencesByAffaire($affaireId);
        }

        return view('audience_affaires.index', compact('liens', 'audienceId', 'affaireId'));
    }

    /**
     * Formulaire création lien
     */
    public function create()
    {
        return view('audience_affaires.create');
    }

    /**
     * Créer un lien Audience <-> Affaire
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'audience_id' => 'required|integer',
            'affaire_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->audienceAffaireService->attach(
                $request->audience_id,
                $request->affaire_id
            );

            return redirect()
                ->route('audience_affaires.index')
                ->with('success', 'Lien créé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Détail d’un lien
     */
    public function show($id)
    {
        abort(404, "Affichage direct non supporté pour cette ressource pivot.");
    }

    /**
     * Formulaire édition (optionnel admin)
     */
    public function edit($id)
    {
        abort(404, "Modification directe non supportée. Utilisez attach/detach.");
    }

    /**
     * Suppression du lien
     */
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'audience_id' => 'required|integer',
            'affaire_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $this->audienceAffaireService->detach(
                $request->audience_id,
                $request->affaire_id
            );

            return redirect()
                ->route('audience_affaires.index')
                ->with('success', 'Lien supprimé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Activer / désactiver un lien
     */
    public function toggleEtat(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'etat' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $updated = $this->audienceAffaireService->toggleEtat(
            $id,
            $request->etat
        );

        if (!$updated) {
            return redirect()->back()->with('error', 'Mise à jour impossible.');
        }

        return redirect()
            ->back()
            ->with('success', 'Statut mis à jour.');
    }

    /**
     * Vue admin rapide des relations
     */
    public function dashboard()
    {
        return view('audience_affaires.dashboard');
    }

    /**
     * Lier rapidement une audience à une affaire (action admin rapide)
     */
    public function quickAttach(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'audience_id' => 'required|integer',
            'affaire_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $this->audienceAffaireService->attach(
                $request->audience_id,
                $request->affaire_id
            );

            return redirect()
                ->back()
                ->with('success', 'Lien ajouté rapidement.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}