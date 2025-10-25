<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Compte;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(): JsonResponse
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with(['compte'])
            ->orderBy('date_transaction', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'compte_id' => 'required|exists:comptes,id',
                'type' => 'required|string|in:recette,depense,transfert',
                'montant' => 'required|numeric|min:0',
                'devise' => 'required|string|max:3',
                'categorie' => 'nullable|string',
                'description' => 'nullable|string',
                'date_transaction' => 'required|date',
                'statut' => 'nullable|string|in:brouillon,confirme,annule'
            ]);

            $validated['user_id'] = Auth::id();
            $validated['statut'] = $validated['statut'] ?? 'confirme';

            DB::beginTransaction();
            
            $transaction = Transaction::create($validated);
            
            // Mettre à jour le solde du compte
            $compte = Compte::find($validated['compte_id']);
            if ($validated['type'] === 'recette') {
                $compte->increment('solde', $validated['montant']);
            } elseif ($validated['type'] === 'depense') {
                $compte->decrement('solde', $validated['montant']);
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction créée avec succès',
                'data' => $transaction->load('compte')
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la transaction'
            ], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        $transaction = Transaction::where('user_id', Auth::id())
            ->where('id', $id)
            ->with(['compte'])
            ->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction non trouvée'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $transaction
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $transaction = Transaction::where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction non trouvée'
                ], 404);
            }

            $validated = $request->validate([
                'compte_id' => 'sometimes|exists:comptes,id',
                'type' => 'sometimes|string|in:recette,depense,transfert',
                'montant' => 'sometimes|numeric|min:0',
                'devise' => 'sometimes|string|max:3',
                'categorie' => 'nullable|string',
                'description' => 'nullable|string',
                'date_transaction' => 'sometimes|date',
                'statut' => 'sometimes|string|in:brouillon,confirme,annule'
            ]);

            $transaction->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Transaction mise à jour avec succès',
                'data' => $transaction->load('compte')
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
        $transaction = Transaction::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction non trouvée'
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction supprimée avec succès'
        ]);
    }
}
