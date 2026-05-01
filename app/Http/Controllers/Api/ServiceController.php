<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Retourner la liste de tous les services.
     * GET /api/services
     */
    public function index(): JsonResponse
    {
        $services = Service::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Liste des services récupérée avec succès.',
            'data'    => $services,
        ], 200);
    }

    /**
     * Rechercher et filtrer les services par nom.
     * GET /api/services/search?nom=menage
     */
    public function search(Request $request): JsonResponse
    {
        $query = Service::query();

        // Filtrer par nom si le paramètre est fourni
        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%' . $request->nom . '%');
        }

        // Filtrer par catégorie si le paramètre est fourni
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        $services = $query->latest()->get();

        if ($services->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun service trouvé pour cette recherche.',
                'data'    => [],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Résultats de la recherche.',
            'total'   => $services->count(),
            'data'    => $services,
        ], 200);
    }

    /**
     * Créer un nouveau service.
     * POST /api/services
     */
    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Service créé avec succès.',
            'data'    => $service,
        ], 201);
    }

    /**
     * Afficher un service spécifique.
     * GET /api/services/{id}
     */
    public function show(Service $service): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Détails du service.',
            'data'    => $service,
        ], 200);
    }

    /**
     * Mettre à jour un service existant.
     * PUT /api/services/{id}
     */
    public function update(UpdateServiceRequest $request, Service $service): JsonResponse
    {
        $service->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Service mis à jour avec succès.',
            'data'    => $service,
        ], 200);
    }

    /**
     * Supprimer un service.
     * DELETE /api/services/{id}
     */
    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json([
            'success' => true,
            'message' => 'Service supprimé avec succès.',
        ], 200);
    }
}
