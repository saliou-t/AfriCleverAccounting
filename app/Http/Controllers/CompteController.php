<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CompteController extends Controller
{
    public function index()
    {
        $comptes = Compte::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('comptes.index', compact('comptes'));
    }

    public function create()
    {
        return view('comptes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => ['required', Rule::in(['compte_courant', 'epargne', 'orange_money', 'wave', 'cash'])],
            'devise' => 'required|string|max:3',
            'solde' => 'nullable|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['solde'] = $validated['solde'] ?? 0;

        Compte::create($validated);

        return redirect()->route('comptes.index')
            ->with('success', 'Compte créé avec succès.');
    }

    public function show(Compte $compte)
    {
        $this->authorize('view', $compte);
        
        $compte->load(['transactions' => function($query) {
            $query->orderBy('date_transaction', 'desc');
        }]);

        return view('comptes.show', compact('compte'));
    }

    public function edit(Compte $compte)
    {
        $this->authorize('update', $compte);
        
        return view('comptes.edit', compact('compte'));
    }

    public function update(Request $request, Compte $compte)
    {
        $this->authorize('update', $compte);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'type' => ['required', Rule::in(['compte_courant', 'epargne', 'orange_money', 'wave', 'cash'])],
            'devise' => 'required|string|max:3',
            'solde' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'actif' => 'boolean'
        ]);

        $compte->update($validated);

        return redirect()->route('comptes.index')
            ->with('success', 'Compte mis à jour avec succès.');
    }

    public function destroy(Compte $compte)
    {
        $this->authorize('delete', $compte);

        if ($compte->transactions()->count() > 0) {
            return redirect()->route('comptes.index')
                ->with('error', 'Impossible de supprimer un compte avec des transactions.');
        }

        $compte->delete();

        return redirect()->route('comptes.index')
            ->with('success', 'Compte supprimé avec succès.');
    }
}