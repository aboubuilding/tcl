<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AudienceService;
use Illuminate\Support\Facades\Validator;

class AudienceController extends Controller
{
    protected AudienceService $audienceService;

    /**
     * Constructeur
     */
    public function __construct(AudienceService $audienceService)
    {
        $this->audienceService = $audienceService;
    }

    /**
     * Liste générale des audiences (admin + web)
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'actives');

        $audiences = match ($filter) {
            'avenir' => $this->audienceService->getAVenir(),
            'passees' => $this->audienceService->getPassees(),
            default => $this->audienceService->getActives(),
        };

        return view('audiences.index', compact('audiences', 'filter'));
    }

    /**
     * Formulaire création
     */
    public function create()
    {
        return view('audiences.create');
    }

    /**
     * Enregistrement audience + affaires liées
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'date_audience' => 'required|date',
            'heure' => 'nullable',
            'juge_id' => 'nullable|integer',
            'greffier_id' => 'nullable|integer',
            'salle' => 'nullable|string|max:255',
            'etat' => 'nullable|integer',
            'affaire_ids' => 'nullable|array',
            'affaire_ids.*' => 'integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->audienceService->createAudience(
                [
                    'titre' => $request->titre,
                    'date_audience' => $request->date_audience,
                    'heure' => $request->heure,
                    'juge_id' => $request->juge_id,
                    'greffier_id' => $request->greffier_id,
                    'salle' => $request->salle,
                    'etat' => $request->etat ?? 1
                ],
                $request->affaire_ids ?? []
            );

            return redirect()
                ->route('audiences.index')
                ->with('success', 'Audience créée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Détails audience
     */
    public function show($id)
    {
        $audience = $this->audienceService->getAudienceDetail($id);

        if (!$audience) {
            abort(404, 'Audience introuvable');
        }

        return view('audiences.show', compact('audience'));
    }

    /**
     * Formulaire édition
     */
    public function edit($id)
    {
        $audience = $this->audienceService->getAudienceDetail($id);

        if (!$audience) {
            abort(404, 'Audience introuvable');
        }

        return view('audiences.edit', compact('audience'));
    }

    /**
     * Mise à jour audience + sync affaires
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'date_audience' => 'required|date',
            'heure' => 'nullable',
            'juge_id' => 'nullable|integer',
            'greffier_id' => 'nullable|integer',
            'salle' => 'nullable|string|max:255',
            'etat' => 'nullable|integer',
            'affaire_ids' => 'nullable|array',
            'affaire_ids.*' => 'integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $updated = $this->audienceService->updateAudience(
                $id,
                [
                    'titre' => $request->titre,
                    'date_audience' => $request->date_audience,
                    'heure' => $request->heure,
                    'juge_id' => $request->juge_id,
                    'greffier_id' => $request->greffier_id,
                    'salle' => $request->salle,
                    'etat' => $request->etat
                ],
                $request->affaire_ids ?? []
            );

            if (!$updated) {
                return redirect()->back()->with('error', 'Mise à jour impossible.');
            }

            return redirect()
                ->route('audiences.index')
                ->with('success', 'Audience mise à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Suppression audience
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->audienceService->deleteAudience($id);

            if (!$deleted) {
                return redirect()->back()->with('error', 'Suppression impossible.');
            }

            return redirect()
                ->route('audiences.index')
                ->with('success', 'Audience supprimée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Dashboard admin des audiences
     */
    public function dashboard()
    {
        $actives = $this->audienceService->getActives()->count();
        $avenir = $this->audienceService->getAVenir()->count();
        $passees = $this->audienceService->getPassees()->count();

        $recent = $this->audienceService->getActives()->take(5);

        return view('audiences.dashboard', compact(
            'actives',
            'avenir',
            'passees',
            'recent'
        ));
    }

    /**
     * Filtre par statut avancé
     */
    public function filter(Request $request)
    {
        $type = $request->get('type');

        return redirect()->route('audiences.index', [
            'filter' => $type
        ]);
    }
}