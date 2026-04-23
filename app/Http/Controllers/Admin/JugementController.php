<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JugementService;
use Illuminate\Support\Facades\Validator;

class JugementController extends Controller
{
    protected JugementService $jugementService;

    /**
     * Constructeur
     */
    public function __construct(JugementService $jugementService)
    {
        $this->jugementService = $jugementService;
    }

    /**
     * Liste des jugements (Web + Admin)
     */
    public function index(Request $request)
    {
        $jugements = $this->jugementService->getValides();

        return view('jugements.index', compact('jugements'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('jugements.create');
    }

    /**
     * Enregistrement d’un jugement
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'affaire_id' => 'required|integer',
            'decision'   => 'required|string|max:255',
            'date_jugement' => 'nullable|date',
            'commentaire' => 'nullable|string',
            'etat' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $this->jugementService->createJugement([
                'affaire_id' => $request->affaire_id,
                'decision' => $request->decision,
                'date_jugement' => $request->date_jugement,
                'commentaire' => $request->commentaire,
                'etat' => $request->etat ?? 1
            ]);

            return redirect()
                ->route('jugements.index')
                ->with('success', 'Jugement créé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Détails d’un jugement
     */
    public function show($id)
    {
        $jugement = $this->jugementService->getJugementDetail($id);

        if (!$jugement) {
            abort(404, 'Jugement introuvable');
        }

        return view('jugements.show', compact('jugement'));
    }

    /**
     * Formulaire édition
     */
    public function edit($id)
    {
        $jugement = $this->jugementService->getJugementDetail($id);

        if (!$jugement) {
            abort(404, 'Jugement introuvable');
        }

        return view('jugements.edit', compact('jugement'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'decision' => 'required|string|max:255',
            'date_jugement' => 'nullable|date',
            'commentaire' => 'nullable|string',
            'etat' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $updated = $this->jugementService->updateJugement($id, [
            'decision' => $request->decision,
            'date_jugement' => $request->date_jugement,
            'commentaire' => $request->commentaire,
            'etat' => $request->etat
        ]);

        if (!$updated) {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour.');
        }

        return redirect()
            ->route('jugements.index')
            ->with('success', 'Jugement mis à jour avec succès.');
    }

    /**
     * Suppression (admin)
     */
    public function destroy($id)
    {
        try {
            $deleted = $this->jugementService->deleteJugement($id);

            if (!$deleted) {
                return redirect()->back()->with('error', 'Suppression impossible.');
            }

            return redirect()
                ->route('jugements.index')
                ->with('success', 'Jugement supprimé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Filtrer les jugements par affaire
     */
    public function byAffaire($affaireId)
    {
        $jugements = $this->jugementService->getByAffaireId($affaireId);

        return view('jugements.index', compact('jugements'));
    }

    /**
     * Dashboard admin (statistiques simples)
     */
    public function dashboard()
    {
        $total = $this->jugementService->getValides()->count();
        $recent = $this->jugementService->getValides()->take(5);

        return view('jugements.dashboard', compact('total', 'recent'));
    }
}