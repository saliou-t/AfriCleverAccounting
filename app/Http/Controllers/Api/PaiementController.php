<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PaiementController extends Controller
{
    public function index(): JsonResponse
    {
        $paiements = Paiement::where('user_id', Auth::id())
            ->with(['facture', 'compte'])
            ->orderBy('date_paiement', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $paiements
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'facture_id' => 'nullable|exists:factures,id',
                'compte_id' => 'required|exists:comptes,id',
                'montant' => 'required|numeric|min:0',
                'devise' => 'required|string|max:3',
                'methode_paiement' => 'required|string|in:orange_money,wave,virement,cheque,especes',
                'reference_paiement' => 'nullable|string',
                'date_paiement' => 'required|date',
                'statut' => 'nullable|string|in:en_attente,confirme,echec,annule',
                'notes' => 'nullable|string',
                'metadata' => 'nullable|array'
            ]);

            $validated['user_id'] = Auth::id();
            $validated['statut'] = $validated['statut'] ?? 'confirme';

            $paiement = Paiement::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Paiement créé avec succès',
                'data' => $paiement->load(['facture', 'compte'])
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function show(string $id): JsonResponse
    {
        $paiement = Paiement::where('user_id', Auth::id())
            ->where('id', $id)
            ->with(['facture', 'compte'])
            ->first();

        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $paiement
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $paiement = Paiement::where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$paiement) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paiement non trouvé'
                ], 404);
            }

            $validated = $request->validate([
                'facture_id' => 'nullable|exists:factures,id',
                'compte_id' => 'sometimes|exists:comptes,id',
                'montant' => 'sometimes|numeric|min:0',
                'devise' => 'sometimes|string|max:3',
                'methode_paiement' => 'sometimes|string|in:orange_money,wave,virement,cheque,especes',
                'reference_paiement' => 'nullable|string',
                'date_paiement' => 'sometimes|date',
                'statut' => 'sometimes|string|in:en_attente,confirme,echec,annule',
                'notes' => 'nullable|string',
                'metadata' => 'nullable|array'
            ]);

            $paiement->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Paiement mis à jour avec succès',
                'data' => $paiement->load(['facture', 'compte'])
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        $paiement = Paiement::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement non trouvé'
            ], 404);
        }

        $paiement->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paiement supprimé avec succès'
        ]);
    }
}