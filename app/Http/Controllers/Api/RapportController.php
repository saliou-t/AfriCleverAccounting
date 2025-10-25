<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rapport;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RapportController extends Controller
{
    public function index(): JsonResponse
    {
        $rapports = Rapport::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rapports
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'type' => 'required|string|in:quotidien,mensuel,annuel,personnalise',
                'titre' => 'required|string|max:255',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'donnees' => 'required|array',
                'format' => 'nullable|string|in:json,pdf,excel',
                'chemin_fichier' => 'nullable|string'
            ]);

            $validated['user_id'] = Auth::id();
            $validated['format'] = $validated['format'] ?? 'json';

            $rapport = Rapport::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Rapport créé avec succès',
                'data' => $rapport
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
        $rapport = Rapport::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$rapport) {
            return response()->json([
                'success' => false,
                'message' => 'Rapport non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $rapport
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $rapport = Rapport::where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$rapport) {
                return response()->json([
                    'success' => false,
                    'message' => 'Rapport non trouvé'
                ], 404);
            }

            $validated = $request->validate([
                'type' => 'sometimes|string|in:quotidien,mensuel,annuel,personnalise',
                'titre' => 'sometimes|string|max:255',
                'date_debut' => 'sometimes|date',
                'date_fin' => 'sometimes|date|after_or_equal:date_debut',
                'donnees' => 'sometimes|array',
                'format' => 'nullable|string|in:json,pdf,excel',
                'chemin_fichier' => 'nullable|string'
            ]);

            $rapport->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Rapport mis à jour avec succès',
                'data' => $rapport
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
        $rapport = Rapport::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$rapport) {
            return response()->json([
                'success' => false,
                'message' => 'Rapport non trouvé'
            ], 404);
        }

        $rapport->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rapport supprimé avec succès'
        ]);
    }

    public function generer(string $type): JsonResponse
    {
        $user = Auth::user();
        
        // Générer les données du rapport selon le type
        $donnees = [];
        $titre = '';
        $dateDebut = now()->startOfDay();
        $dateFin = now()->endOfDay();

        switch ($type) {
            case 'quotidien':
                $titre = 'Rapport quotidien - ' . now()->format('d/m/Y');
                $donnees = $this->genererDonneesQuotidiennes($user, $dateDebut, $dateFin);
                break;
            case 'mensuel':
                $titre = 'Rapport mensuel - ' . now()->format('F Y');
                $dateDebut = now()->startOfMonth();
                $dateFin = now()->endOfMonth();
                $donnees = $this->genererDonneesMensuelles($user, $dateDebut, $dateFin);
                break;
            case 'annuel':
                $titre = 'Rapport annuel - ' . now()->format('Y');
                $dateDebut = now()->startOfYear();
                $dateFin = now()->endOfYear();
                $donnees = $this->genererDonneesAnnuelles($user, $dateDebut, $dateFin);
                break;
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Type de rapport non supporté'
                ], 400);
        }

        $rapport = Rapport::create([
            'user_id' => $user->id,
            'type' => $type,
            'titre' => $titre,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'donnees' => $donnees,
            'format' => 'json'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rapport généré avec succès',
            'data' => $rapport
        ]);
    }

    private function genererDonneesQuotidiennes($user, $dateDebut, $dateFin)
    {
        $transactions = $user->transactions()
            ->whereBetween('date_transaction', [$dateDebut, $dateFin])
            ->get();

        $recettes = $transactions->where('type', 'recette')->sum('montant');
        $depenses = $transactions->where('type', 'depense')->sum('montant');

        return [
            'recettes' => $recettes,
            'depenses' => $depenses,
            'solde_net' => $recettes - $depenses,
            'nombre_transactions' => $transactions->count(),
            'transactions' => $transactions
        ];
    }

    private function genererDonneesMensuelles($user, $dateDebut, $dateFin)
    {
        // Logique similaire pour les données mensuelles
        return $this->genererDonneesQuotidiennes($user, $dateDebut, $dateFin);
    }

    private function genererDonneesAnnuelles($user, $dateDebut, $dateFin)
    {
        // Logique similaire pour les données annuelles
        return $this->genererDonneesQuotidiennes($user, $dateDebut, $dateFin);
    }
}