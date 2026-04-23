<?php

namespace App\Http\Controllers\Admin;

use App\Models\Affaire;
use App\Models\TypeAffaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AffaireController extends Controller
{
    /**
     * Liste des affaires
     */
    public function index(Request $request)
    {
        $query = Affaire::with('typeAffaire');

        // Filtre statut
        if ($request->statut) {
            $query->where('statut', $request->statut);
        }

        // Recherche simple
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('num_dossier', 'like', '%' . $request->search . '%')
                  ->orWhere('demandeur', 'like', '%' . $request->search . '%')
                  ->orWhere('defendeur', 'like', '%' . $request->search . '%');
            });
        }

        $affaires = $query->latest()->paginate(10);;

        return view('admin.affaires.index', compact('affaires'));
    }

    /**
     * Formulaire création
     */
    public function create()
    {
        $types = TypeAffaire::all();

        return view('admin.affaires.create', compact('types'));
    }

    /**
     * Enregistrement
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'num_dossier' => 'required|string|max:100|unique:affaires',
            'type_affaires_id' => 'required|exists:type_affaires,id',
            'demandeur' => 'required|string|max:255',
            'defendeur' => 'required|string|max:255',
            'date_depot' => 'required|date',
            'statut' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            Affaire::create($request->all());

            return redirect()
                ->route('affaires.index')
                ->with('success', 'Affaire créée avec succès.');

        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Détails
     */
    public function show($id)
    {
        $affaire = Affaire::with(['typeAffaire', 'jugements', 'pieces', 'audiences'])
            ->find($id);

        if (!$affaire) {
            abort(404, 'Affaire introuvable');
        }

        return view('admin.affaires.show', compact('affaire'));
    }

    /**
     * Formulaire édition
     */
    public function edit($id)
    {
        $affaire = Affaire::find($id);
        $types = TypeAffaire::all();

        if (!$affaire) {
            abort(404, 'Affaire introuvable');
        }

        return view('admin.affaires.edit', compact('affaire', 'types'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, $id)
    {
        $affaire = Affaire::find($id);

        if (!$affaire) {
            abort(404, 'Affaire introuvable');
        }

        $validator = Validator::make($request->all(), [
            'num_dossier' => 'required|string|max:100|unique:affaires,num_dossier,' . $id,
            'type_affaires_id' => 'required|exists:type_affaires,id',
            'demandeur' => 'required|string|max:255',
            'defendeur' => 'required|string|max:255',
            'date_depot' => 'required|date',
            'statut' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $affaire->update($request->all());

            return redirect()
                ->route('affaires.index')
                ->with('success', 'Affaire mise à jour.');

        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Suppression
     */
    public function destroy($id)
    {
        $affaire = Affaire::find($id);

        if (!$affaire) {
            return back()->with('error', 'Affaire introuvable.');
        }

        try {
            $affaire->delete();

            return redirect()
                ->route('affaires.index')
                ->with('success', 'Affaire supprimée.');

        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }
}
