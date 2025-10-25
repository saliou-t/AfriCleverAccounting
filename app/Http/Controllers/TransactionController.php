<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Compte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('compte')
            ->orderBy('date_transaction', 'desc')
            ->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request)
    {
        $comptes = Compte::where('user_id', Auth::id())
            ->where('actif', true)
            ->get();
            
        $type = $request->get('type', 'recette');
        
        return view('transactions.create', compact('comptes', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'compte_id' => 'required|exists:comptes,id',
            'type' => 'required|in:recette,depense,transfert',
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|max:3',
            'categorie' => 'nullable|string',
            'description' => 'nullable|string',
            'date_transaction' => 'required|date',
            'statut' => 'nullable|in:brouillon,confirme,annule'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['statut'] = $validated['statut'] ?? 'confirme';

        DB::beginTransaction();
        
        try {
            $transaction = Transaction::create($validated);
            
            // Mettre à jour le solde du compte
            $compte = Compte::find($validated['compte_id']);
            if ($validated['type'] === 'recette') {
                $compte->increment('solde', $validated['montant']);
            } elseif ($validated['type'] === 'depense') {
                $compte->decrement('solde', $validated['montant']);
            }
            
            DB::commit();

            return redirect()->route('transactions.index')
                ->with('success', 'Transaction créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la transaction.');
        }
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
        
        $transaction->load('compte');
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }
        
        $comptes = Compte::where('user_id', Auth::id())
            ->where('actif', true)
            ->get();
            
        return view('transactions.edit', compact('transaction', 'comptes'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'compte_id' => 'required|exists:comptes,id',
            'type' => 'required|in:recette,depense,transfert',
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|max:3',
            'categorie' => 'nullable|string',
            'description' => 'nullable|string',
            'date_transaction' => 'required|date',
            'statut' => 'nullable|in:brouillon,confirme,annule'
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction mise à jour avec succès.');
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction supprimée avec succès.');
    }
}