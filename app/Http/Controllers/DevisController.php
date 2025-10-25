<?php

namespace App\Http\Controllers;

use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevisController extends Controller
{
    public function index()
    {
        $devis = Devis::where('user_id', Auth::id())
            ->orderBy('date_devis', 'desc')
            ->paginate(20);

        return view('devis.index', compact('devis'));
    }

    public function create()
    {
        return view('devis.create');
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
            'date_devis' => 'required|date',
            'date_validite' => 'nullable|date',
            'statut' => 'nullable|in:brouillon,envoye,accepte,refuse,expire',
            'notes' => 'nullable|string',
            'articles' => 'nullable|array'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['numero_devis'] = 'DEV-' . date('Y') . '-' . str_pad(Devis::count() + 1, 6, '0', STR_PAD_LEFT);
        $validated['statut'] = $validated['statut'] ?? 'brouillon';
        $validated['taux_tva'] = $validated['taux_tva'] ?? 0;

        $devis = Devis::create($validated);

        return redirect()->route('devis.index')
            ->with('success', 'Devis créé avec succès.');
    }

    public function show(Devis $devis)
    {
        if ($devis->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('devis.show', compact('devis'));
    }

    public function edit(Devis $devis)
    {
        if ($devis->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('devis.edit', compact('devis'));
    }

    public function update(Request $request, Devis $devis)
    {
        if ($devis->user_id !== Auth::id()) {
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
            'date_devis' => 'required|date',
            'date_validite' => 'nullable|date',
            'statut' => 'nullable|in:brouillon,envoye,accepte,refuse,expire',
            'notes' => 'nullable|string',
            'articles' => 'nullable|array'
        ]);

        $devis->update($validated);

        return redirect()->route('devis.index')
            ->with('success', 'Devis mis à jour avec succès.');
    }

    public function destroy(Devis $devis)
    {
        if ($devis->user_id !== Auth::id()) {
            abort(403);
        }

        $devis->delete();

        return redirect()->route('devis.index')
            ->with('success', 'Devis supprimé avec succès.');
    }
}