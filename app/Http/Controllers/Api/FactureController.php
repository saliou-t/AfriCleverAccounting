<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class FactureController extends Controller
{
    public function index(): JsonResponse
    {
        $factures = Facture::where('user_id', Auth::id())
            ->with(['paiements'])
            ->orderBy('date_facture', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $factures
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'client_nom' => 'required|string|max:255',
                'client_email' => 'nullable|email',
                'client_telephone' => 'nullable|string',
                'client_adresse' => 'nullable|string',
                'montant_ht' => 'required|numeric|min:0',
                'taux_tva' => 'nullable|numeric|min:0|max:100',
                'montant_ttc' => 'required|numeric|min:0',
                'devise' => 'required|string|max:3',
                'date_facture' => 'required|date',
                'date_echeance' => 'nullable|date',
                'statut' => 'nullable|string|in:brouillon,envoyee,payee,annulee',
                'notes' => 'nullable|string',
                'articles' => 'nullable|array'
            ]);

            $validated['user_id'] = Auth::id();
            $validated['numero_facture'] = 'FAC-' . date('Y') . '-' . str_pad(Facture::count() + 1, 6, '0', STR_PAD_LEFT);
            $validated['statut'] = $validated['statut'] ?? 'brouillon';
            $validated['taux_tva'] = $validated['taux_tva'] ?? 0;

            $facture = Facture::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Facture créée avec succès',
                'data' => $facture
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
        $facture = Facture::where('user_id', Auth::id())
            ->where('id', $id)
            ->with(['paiements'])
            ->first();

        if (!$facture) {
            return response()->json([
                'success' => false,
                'message' => 'Facture non trouvée'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $facture
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $facture = Facture::where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$facture) {
                return response()->json([
                    'success' => false,
                    'message' => 'Facture non trouvée'
                ], 404);
            }

            $validated = $request->validate([
                'client_nom' => 'sometimes|string|max:255',
                'client_email' => 'nullable|email',
                'client_telephone' => 'nullable|string',
                'client_adresse' => 'nullable|string',
                'montant_ht' => 'sometimes|numeric|min:0',
                'taux_tva' => 'nullable|numeric|min:0|max:100',
                'montant_ttc' => 'sometimes|numeric|min:0',
                'devise' => 'sometimes|string|max:3',
                'date_facture' => 'sometimes|date',
                'date_echeance' => 'nullable|date',
                'statut' => 'sometimes|string|in:brouillon,envoyee,payee,annulee',
                'notes' => 'nullable|string',
                'articles' => 'nullable|array'
            ]);

            $facture->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Facture mise à jour avec succès',
                'data' => $facture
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
        $facture = Facture::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$facture) {
            return response()->json([
                'success' => false,
                'message' => 'Facture non trouvée'
            ], 404);
        }

        $facture->delete();

        return response()->json([
            'success' => true,
            'message' => 'Facture supprimée avec succès'
        ]);
    }
}
