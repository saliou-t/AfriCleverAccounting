<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Compte;
use App\Models\Transaction;
use App\Models\Facture;
use App\Models\Devis;
use App\Models\Paiement;
use App\Models\Notification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Statistiques des comptes
        $comptes = $user->comptes()->where('actif', true)->get();
        $totalSolde = $comptes->sum('solde');
        $nombreComptes = $comptes->count();
        
        // Statistiques des transactions (30 derniers jours)
        $dateDebut = Carbon::now()->subDays(30);
        $transactions = $user->transactions()
            ->where('date_transaction', '>=', $dateDebut)
            ->get();
            
        $recettes = $transactions->where('type', 'recette')->sum('montant');
        $depenses = $transactions->where('type', 'depense')->sum('montant');
        $soldeNet = $recettes - $depenses;
        
        // Transactions récentes
        $transactionsRecentes = $user->transactions()
            ->with('compte')
            ->orderBy('date_transaction', 'desc')
            ->limit(5)
            ->get();
            
        // Factures et devis
        $facturesEnAttente = $user->factures()
            ->where('statut', 'envoyee')
            ->count();
            
        $devisEnAttente = $user->devis()
            ->where('statut', 'envoye')
            ->count();
            
        $facturesImpayees = $user->factures()
            ->where('statut', 'envoyee')
            ->where('date_echeance', '<', Carbon::now())
            ->count();
        
        // Notifications non lues
        $notificationsNonLues = $user->notifications()
            ->where('lu', false)
            ->count();
            
        // Paiements récents
        $paiementsRecents = $user->paiements()
            ->with(['facture', 'compte'])
            ->orderBy('date_paiement', 'desc')
            ->limit(5)
            ->get();
        
        // Graphique des revenus/dépenses (7 derniers jours)
        $donneesGraphique = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $recettesJour = $user->transactions()
                ->where('type', 'recette')
                ->whereDate('date_transaction', $date)
                ->sum('montant');
            $depensesJour = $user->transactions()
                ->where('type', 'depense')
                ->whereDate('date_transaction', $date)
                ->sum('montant');
                
            $donneesGraphique[] = [
                'date' => $date->format('d/m'),
                'recettes' => $recettesJour,
                'depenses' => $depensesJour
            ];
        }
        
        return view('dashboard', compact(
            'totalSolde',
            'nombreComptes',
            'recettes',
            'depenses',
            'soldeNet',
            'transactionsRecentes',
            'facturesEnAttente',
            'devisEnAttente',
            'facturesImpayees',
            'notificationsNonLues',
            'paiementsRecents',
            'donneesGraphique',
            'comptes'
        ));
    }
}