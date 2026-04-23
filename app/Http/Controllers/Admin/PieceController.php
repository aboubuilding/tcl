<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\PieceRepositoryInterface;

class PieceController extends Controller
{
    protected PieceRepositoryInterface $pieceRepository;

    public function __construct(PieceRepositoryInterface $pieceRepository)
    {
        $this->pieceRepository = $pieceRepository;
    }

    /**
     * Liste des pièces
     */
    public function index()
    {
        $pieces = $this->pieceRepository->all();

        return view('admin.pieces.index', compact('pieces'));
    }

    /**
     * Liste des pièces actives (etat = 1)
     */
    public function valides()
    {
        $pieces = $this->pieceRepository->getValides();

        return view('admin.pieces.valides', compact('pieces'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.pieces.create');
    }

    /**
     * Enregistrement d'une pièce
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier' => 'nullable|string',
            'type' => 'nullable|string',
            'etat' => 'nullable|integer'
        ]);

        $this->pieceRepository->create($data);

        return redirect()
            ->route('pieces.index')
            ->with('success', 'Pièce créée avec succès');
    }

    /**
     * Détail d'une pièce
     */
    public function show($id)
    {
        $piece = $this->pieceRepository->find($id);

        if (!$piece) {
            abort(404, 'Pièce introuvable');
        }

        return view('admin.pieces.show', compact('piece'));
    }

    /**
     * Formulaire édition
     */
    public function edit($id)
    {
        $piece = $this->pieceRepository->find($id);

        if (!$piece) {
            abort(404, 'Pièce introuvable');
        }

        return view('admin.pieces.edit', compact('piece'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'fichier' => 'nullable|string',
            'type' => 'nullable|string',
            'etat' => 'nullable|integer'
        ]);

        $this->pieceRepository->update($id, $data);

        return redirect()
            ->route('pieces.index')
            ->with('success', 'Pièce mise à jour avec succès');
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $this->pieceRepository->delete($id);

        return redirect()
            ->route('pieces.index')
            ->with('success', 'Pièce supprimée avec succès');
    }
}