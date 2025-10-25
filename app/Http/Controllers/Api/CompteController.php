<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compte;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CompteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $comptes = Compte::where('user_id', Auth::id())
            ->with(['transactions', 'paiements'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $comptes
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'type' => 'required|string|in:compte_courant,epargne,orange_money,wave,cash',
                'devise' => 'required|string|max:3',
                'solde' => 'nullable|numeric|min:0',
                'description' => 'nullable|string'
            ]);

            $validated['user_id'] = Auth::id();
            $validated['solde'] = $validated['solde'] ?? 0;

            $compte = Compte::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Compte créé avec succès',
                'data' => $compte
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $compte = Compte::where('user_id', Auth::id())
            ->where('id', $id)
            ->with(['transactions', 'paiements'])
            ->first();

        if (!$compte) {
            return response()->json([
                'success' => false,
                'message' => 'Compte non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $compte
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $compte = Compte::where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$compte) {
                return response()->json([
                    'success' => false,
                    'message' => 'Compte non trouvé'
                ], 404);
            }

            $validated = $request->validate([
                'nom' => 'sometimes|string|max:255',
                'type' => 'sometimes|string|in:compte_courant,epargne,orange_money,wave,cash',
                'devise' => 'sometimes|string|max:3',
                'solde' => 'sometimes|numeric|min:0',
                'description' => 'nullable|string',
                'actif' => 'sometimes|boolean'
            ]);

            $compte->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Compte mis à jour avec succès',
                'data' => $compte
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $compte = Compte::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$compte) {
            return response()->json([
                'success' => false,
                'message' => 'Compte non trouvé'
            ], 404);
        }

        // Vérifier s'il y a des transactions associées
        if ($compte->transactions()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer un compte avec des transactions'
            ], 400);
        }

        $compte->delete();

        return response()->json([
            'success' => true,
            'message' => 'Compte supprimé avec succès'
        ]);
    }
}
