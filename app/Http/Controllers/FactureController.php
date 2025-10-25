<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::where('user_id', Auth::id())
            ->orderBy('date_facture', 'desc')
            ->paginate(20);

        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        return view('factures.create');
    }

    public function store(Request $request)
    {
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
            'statut' => 'nullable|in:brouillon,envoyee,payee,annulee',
            'notes' => 'nullable|string',
            'articles' => 'nullable|array'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['numero_facture'] = 'FAC-' . date('Y') . '-' . str_pad(Facture::count() + 1, 6, '0', STR_PAD_LEFT);
        $validated['statut'] = $validated['statut'] ?? 'brouillon';
        $validated['taux_tva'] = $validated['taux_tva'] ?? 0;

        $facture = Facture::create($validated);

        return redirect()->route('factures.index')
            ->with('success', 'Facture créée avec succès.');
    }

    public function show(Facture $facture)
    {
        if ($facture->user_id !== Auth::id()) {
            abort(403);
        }
        
        $facture->load('paiements');
        return view('factures.show', compact('facture'));
    }

    public function edit(Facture $facture)
    {
        if ($facture->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('factures.edit', compact('facture'));
    }

    public function update(Request $request, Facture $facture)
    {
        if ($facture->user_id !== Auth::id()) {
            abort(403);
        }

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
            'statut' => 'nullable|in:brouillon,envoyee,payee,annulee',
            'notes' => 'nullable|string',
            'articles' => 'nullable|array'
        ]);

        $facture->update($validated);

        return redirect()->route('factures.index')
            ->with('success', 'Facture mise à jour avec succès.');
    }

    public function destroy(Facture $facture)
    {
        if ($facture->user_id !== Auth::id()) {
            abort(403);
        }

        $facture->delete();

        return redirect()->route('factures.index')
            ->with('success', 'Facture supprimée avec succès.');
    }
}