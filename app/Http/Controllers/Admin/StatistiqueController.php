<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\StatistiqueRepositoryInterface;

class StatistiqueController extends Controller
{
    protected StatistiqueRepositoryInterface $statistiqueRepository;

    public function __construct(StatistiqueRepositoryInterface $statistiqueRepository)
    {
        $this->statistiqueRepository = $statistiqueRepository;
    }

    /**
     * DASHBOARD GLOBAL (vue centrale du système judiciaire)
     */
    public function index()
    {
        return view('admin.statistiques.dashboard', [
            'kpi' => $this->statistiqueRepository->getDashboardKPI(),
            'affaires' => $this->statistiqueRepository->getAffairesStats(),
            'audiences' => $this->statistiqueRepository->getAudiencesStats(),
            'jugements' => $this->statistiqueRepository->getJugementsStats(),
            'acteurs' => $this->statistiqueRepository->getActeursStats(),
        ]);
    }

    /**
     * STATISTIQUES VALIDES (données actives uniquement)
     */
    public function valides()
    {
        $statistiques = $this->statistiqueRepository->getValides();

        return view('admin.statistiques.valides', compact('statistiques'));
    }

    /**
     * STATISTIQUES PAR TYPE (affaires, audiences, jugements, etc.)
     */
    public function parType($type)
    {
        $statistiques = $this->statistiqueRepository->getByType($type);

        return view('admin.statistiques.type', compact('statistiques', 'type'));
    }

    /**
     * STATISTIQUES PAR DATE (analyse journalière)
     */
    public function parDate(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $date = $request->date;

        return view('admin.statistiques.date', [
            'statistiques' => $this->statistiqueRepository->getByDate($date),
            'date' => $date,
            'evolution' => $this->statistiqueRepository->getEvolutionSurPeriode($date)
        ]);
    }

    /**
     * STATISTIQUES DES AFFAIRES (niveau judiciaire)
     */
    public function affaires()
    {
        return view('admin.statistiques.affaires', [
            'stats' => $this->statistiqueRepository->getAffairesStats(),
            'parType' => $this->statistiqueRepository->getAffairesParType(),
            'parStatut' => $this->statistiqueRepository->getAffairesParStatut(),
            'evolution' => $this->statistiqueRepository->getEvolutionAffaires()
        ]);
    }

    /**
     * STATISTIQUES DES AUDIENCES
     */
    public function audiences()
    {
        return view('admin.statistiques.audiences', [
            'stats' => $this->statistiqueRepository->getAudiencesStats(),
            'parMois' => $this->statistiqueRepository->getAudiencesParMois(),
            'retards' => $this->statistiqueRepository->getAudiencesEnRetard(),
        ]);
    }

    /**
     * STATISTIQUES DES JUGEMENTS
     */
    public function jugements()
    {
        return view('admin.statistiques.jugements', [
            'stats' => $this->statistiqueRepository->getJugementsStats(),
            'taux' => $this->statistiqueRepository->getTauxJugement(),
            'parType' => $this->statistiqueRepository->getJugementsParType(),
        ]);
    }

    /**
     * STATISTIQUES DES ACTEURS (juges, greffiers, experts)
     */
    public function acteurs()
    {
        return view('admin.statistiques.acteurs', [
            'juges' => $this->statistiqueRepository->getJugesStats(),
            'greffiers' => $this->statistiqueRepository->getGreffiersStats(),
            'experts' => $this->statistiqueRepository->getExpertsStats(),
        ]);
    }

    /**
     * ANALYSE AVANCÉE DU SYSTÈME (IA-ready / décisionnel)
     */
    public function analyse()
    {
        return view('admin.statistiques.analyse', [
            'performance' => $this->statistiqueRepository->getPerformanceSysteme(),
            'goulots' => $this->statistiqueRepository->getGoulotsEtranglement(),
            'predictions' => $this->statistiqueRepository->getPredictionsCharge(),
        ]);
    }
}