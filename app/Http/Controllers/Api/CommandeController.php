<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommandeRequest;
use App\Http\Requests\AssignEmployeeRequest;
use App\Http\Requests\UpdateStatutRequest;
use App\Models\Commande;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    /**
     * Lister toutes les commandes.
     * GET /api/commandes
     */
    public function index(): JsonResponse
    {
        // Charger les relations : client, employé, service
        $commandes = Commande::with(['client', 'employee', 'service'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Liste des commandes récupérée avec succès.',
            'total'   => $commandes->count(),
            'data'    => $commandes,
        ], 200);
    }

    /**
     * Créer une nouvelle commande (par le client).
     * POST /api/commandes
     */
    public function store(StoreCommandeRequest $request): JsonResponse
    {
        // La commande est créée avec le statut "en_attente" par défaut
        $commande = Commande::create([
            'client_id'  => $request->client_id,
            'service_id' => $request->service_id,
            'adresse'    => $request->adresse,
            'date_heure' => $request->date_heure,
            'statut'     => 'en_attente', // statut par défaut
            'notes'      => $request->notes ?? null,
        ]);

        // Charger les relations pour la réponse
        $commande->load(['client', 'service']);

        return response()->json([
            'success' => true,
            'message' => 'Commande créée avec succès. En attente d\'assignation.',
            'data'    => $commande,
        ], 201);
    }

    /**
     * Afficher une commande spécifique.
     * GET /api/commandes/{id}
     */
    public function show(Commande $commande): JsonResponse
    {
        $commande->load(['client', 'employee', 'service', 'paiement']);

        return response()->json([
            'success' => true,
            'message' => 'Détails de la commande.',
            'data'    => $commande,
        ], 200);
    }

    /**
     * Assigner un employé à une commande (par le gérant).
     * PUT /api/commandes/{id}/assigner
     */
    public function assignerEmployee(AssignEmployeeRequest $request, Commande $commande): JsonResponse
    {
        // Vérifier que l'employé existe et a le rôle "employee"
        $employee = User::where('id', $request->employee_id)
            ->where('role', 'employee')
            ->first();

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employé introuvable ou l\'utilisateur n\'est pas un employé.',
            ], 404);
        }

        // Vérifier que la commande est encore en attente
        if ($commande->statut !== 'en_attente') {
            return response()->json([
                'success' => false,
                'message' => 'Impossible d\'assigner un employé. La commande n\'est plus en attente.',
                'statut_actuel' => $commande->statut,
            ], 422);
        }

        // Assigner l'employé et passer le statut à "en_cours"
        $commande->update([
            'employee_id' => $employee->id,
            'statut'      => 'en_cours',
        ]);

        $commande->load(['client', 'employee', 'service']);

        return response()->json([
            'success' => true,
            'message' => "Employé '{$employee->name}' assigné avec succès. Statut mis à jour : en_cours.",
            'data'    => $commande,
        ], 200);
    }

    /**
     * Mettre à jour le statut d'une commande.
     * PUT /api/commandes/{id}/statut
     *
     * Statuts valides : en_attente | en_cours | terminee
     */
    public function updateStatut(UpdateStatutRequest $request, Commande $commande): JsonResponse
    {
        $ancienStatut  = $commande->statut;
        $nouveauStatut = $request->statut;

        // Empêcher de revenir en arrière dans le flux
        $ordre = ['en_attente' => 1, 'en_cours' => 2, 'terminee' => 3];

        if ($ordre[$nouveauStatut] < $ordre[$ancienStatut]) {
            return response()->json([
                'success' => false,
                'message' => "Impossible de revenir au statut '{$nouveauStatut}'. Statut actuel : '{$ancienStatut}'.",
            ], 422);
        }

        $commande->update(['statut' => $nouveauStatut]);

        return response()->json([
            'success'       => true,
            'message'       => "Statut mis à jour : '{$ancienStatut}' → '{$nouveauStatut}'.",
            'data'          => [
                'commande_id'   => $commande->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut'=> $nouveauStatut,
            ],
        ], 200);
    }

    /**
     * Supprimer une commande.
     * DELETE /api/commandes/{id}
     */
    public function destroy(Commande $commande): JsonResponse
    {
        // Interdire la suppression si la commande est en cours
        if ($commande->statut === 'en_cours') {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer une commande en cours.',
            ], 422);
        }

        $commande->delete();

        return response()->json([
            'success' => true,
            'message' => 'Commande supprimée avec succès.',
        ], 200);
    }
}
