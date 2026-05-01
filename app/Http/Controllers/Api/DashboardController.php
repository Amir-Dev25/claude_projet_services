<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Paiement;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Retourner les statistiques globales du tableau de bord.
     * GET /api/dashboard
     */
    public function index(): JsonResponse
    {
        // ── Compteurs généraux ────────────────────────────────────────────────
        $totalUtilisateurs = User::count();
        $totalClients      = User::where('role', 'client')->count();
        $totalGerants      = User::where('role', 'gerant')->count();
        $totalEmployees    = User::where('role', 'employee')->count();

        $totalCommandes = Commande::count();
        $totalServices  = Service::count();
        $totalPaiements = Paiement::count();

        // ── Commandes groupées par statut ─────────────────────────────────────
        $commandesParStatut = Commande::selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->get()
            ->keyBy('statut')
            ->map(fn($item) => $item->total);

        // S'assurer que tous les statuts sont présents même si = 0
        $statutsDisponibles = ['en_attente', 'en_cours', 'terminee'];
        foreach ($statutsDisponibles as $statut) {
            if (!isset($commandesParStatut[$statut])) {
                $commandesParStatut[$statut] = 0;
            }
        }

        // ── Paiements : total des montants ────────────────────────────────────
        $montantTotalPaiements = Paiement::sum('montant');

        // ── 5 dernières commandes ─────────────────────────────────────────────
        $dernieresCommandes = Commande::with(['client', 'service'])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($commande) => [
                'id'      => $commande->id,
                'client'  => $commande->client?->name,
                'service' => $commande->service?->nom,
                'statut'  => $commande->statut,
                'date'    => $commande->created_at->format('d/m/Y H:i'),
            ]);

        // ── Réponse finale ────────────────────────────────────────────────────
        return response()->json([
            'success' => true,
            'message' => 'Statistiques du tableau de bord.',
            'data'    => [
                'utilisateurs' => [
                    'total'     => $totalUtilisateurs,
                    'clients'   => $totalClients,
                    'gerants'   => $totalGerants,
                    'employees' => $totalEmployees,
                ],
                'commandes' => [
                    'total'      => $totalCommandes,
                    'par_statut' => $commandesParStatut,
                ],
                'services'  => [
                    'total' => $totalServices,
                ],
                'paiements' => [
                    'total'         => $totalPaiements,
                    'montant_total' => number_format($montantTotalPaiements, 2) . ' MAD',
                ],
                'dernieres_commandes' => $dernieresCommandes,
            ],
        ], 200);
    }

    /**
     * Statistiques spécifiques à un gérant.
     * GET /api/dashboard/gerant/{gerantId}
     */
    public function gerant(int $gerantId): JsonResponse
    {
        // Vérifier que le gérant existe
        $gerant = User::where('id', $gerantId)
            ->where('role', 'gerant')
            ->first();

        if (!$gerant) {
            return response()->json([
                'success' => false,
                'message' => 'Gérant introuvable.',
            ], 404);
        }

        // Employees sous ce gérant
        $employeesIds = User::where('gerant_id', $gerantId)->pluck('id');

        // Commandes assignées aux employees de ce gérant
        $commandes = Commande::whereIn('employee_id', $employeesIds)->get();

        $commandesParStatut = $commandes->groupBy('statut')
            ->map(fn($group) => $group->count());

        return response()->json([
            'success' => true,
            'message' => "Statistiques du gérant : {$gerant->name}",
            'data'    => [
                'gerant'            => $gerant->name,
                'total_employees'   => $employeesIds->count(),
                'total_commandes'   => $commandes->count(),
                'commandes_par_statut' => $commandesParStatut,
            ],
        ], 200);
    }
}
