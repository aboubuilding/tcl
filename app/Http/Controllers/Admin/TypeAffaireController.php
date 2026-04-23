<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\TypeRepositoryInterface;
use Illuminate\Support\Facades\Validator;

class TypeAffaireController extends Controller
{
    protected $typeRepository;

    public function __construct(TypeRepositoryInterface $typeRepository)
    {
        $this->typeRepository = $typeRepository;
    }

    /**
     * Affichage liste (admin + web)
     */
    public function index(Request $request)
    {
        $types = $this->typeRepository->all();

        return view('types.index', compact('types'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('types.create');
    }

    /**
     * Enregistrement d’un type
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:types,nom',
            'description' => 'nullable|string',
            'etat' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'nom' => $request->nom,
            'description' => $request->description,
            'etat' => $request->etat ?? 1
        ];

        $this->typeRepository->create($data);

        return redirect()
            ->route('types.index')
            ->with('success', 'Type créé avec succès.');
    }

    /**
     * Détail d’un type
     */
    public function show($id)
    {
        $type = $this->typeRepository->find($id);

        if (!$type) {
            abort(404, 'Type introuvable');
        }

        return view('types.show', compact('type'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit($id)
    {
        $type = $this->typeRepository->find($id);

        if (!$type) {
            abort(404, 'Type introuvable');
        }

        return view('types.edit', compact('type'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $type = $this->typeRepository->find($id);

        if (!$type) {
            abort(404, 'Type introuvable');
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:types,nom,' . $id,
            'description' => 'nullable|string',
            'etat' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'nom' => $request->nom,
            'description' => $request->description,
            'etat' => $request->etat ?? $type->etat
        ];

        $this->typeRepository->update($id, $data);

        return redirect()
            ->route('types.index')
            ->with('success', 'Type mis à jour avec succès.');
    }

    /**
     * Suppression (soft delete si supporté par repository)
     */
    public function destroy($id)
    {
        $type = $this->typeRepository->find($id);

        if (!$type) {
            abort(404, 'Type introuvable');
        }

        $this->typeRepository->delete($id);

        return redirect()
            ->route('types.index')
            ->with('success', 'Type supprimé avec succès.');
    }

    /**
     * Activation / Désactivation (gestion admin avancée)
     */
    public function toggleStatus($id)
    {
        $type = $this->typeRepository->find($id);

        if (!$type) {
            abort(404, 'Type introuvable');
        }

        $newState = $type->etat == 1 ? 0 : 1;

        $this->typeRepository->update($id, [
            'etat' => $newState
        ]);

        return redirect()
            ->route('types.index')
            ->with('success', 'Statut mis à jour.');
    }

    /**
     * Recherche avancée (admin)
     */
    public function search(Request $request)
    {
        $query = $request->input('query');

        $types = $this->typeRepository->search($query);

        return view('types.index', compact('types'));
    }

    /**
     * Export simple (optionnel admin)
     */
    public function export()
    {
        $types = $this->typeRepository->all();

        return response()->json($types);
    }
}