<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class DevisController extends Controller
{
    public function index(): JsonResponse
    {
        $devis = Devis::where('user_id', Auth::id())
            ->orderBy('date_devis', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $devis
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
                'date_devis' => 'required|date',
                'date_validite' => 'nullable|date',
                'statut' => 'nullable|string|in:brouillon,envoye,accepte,refuse,expire',
                'notes' => 'nullable|string',
                'articles' => 'nullable|array'
            ]);

            $validated['user_id'] = Auth::id();
            $validated['numero_devis'] = 'DEV-' . date('Y') . '-' . str_pad(Devis::count() + 1, 6, '0', STR_PAD_LEFT);
            $validated['statut'] = $validated['statut'] ?? 'brouillon';
            $validated['taux_tva'] = $validated['taux_tva'] ?? 0;

            $devis = Devis::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Devis créé avec succès',
                'data' => $devis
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
        $devis = Devis::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$devis) {
            return response()->json([
                'success' => false,
                'message' => 'Devis non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $devis
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $devis = Devis::where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$devis) {
                return response()->json([
                    'success' => false,
                    'message' => 'Devis non trouvé'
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
                'date_devis' => 'sometimes|date',
                'date_validite' => 'nullable|date',
                'statut' => 'sometimes|string|in:brouillon,envoye,accepte,refuse,expire',
                'notes' => 'nullable|string',
                'articles' => 'nullable|array'
            ]);

            $devis->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Devis mis à jour avec succès',
                'data' => $devis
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
        $devis = Devis::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$devis) {
            return response()->json([
                'success' => false,
                'message' => 'Devis non trouvé'
            ], 404);
        }

        $devis->delete();

        return response()->json([
            'success' => true,
            'message' => 'Devis supprimé avec succès'
        ]);
    }
}