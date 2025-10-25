<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails de la Facture') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Facture {{ $facture->numero_facture }}</h3>
                            <p class="text-gray-600">Créée le {{ $facture->date_facture->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('factures.edit', $facture) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Modifier
                            </a>
                            <a href="{{ route('factures.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Retour
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Informations client -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Informations client</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="font-medium">{{ $facture->client_nom }}</p>
                                @if($facture->client_email)
                                    <p class="text-gray-600">{{ $facture->client_email }}</p>
                                @endif
                                @if($facture->client_telephone)
                                    <p class="text-gray-600">{{ $facture->client_telephone }}</p>
                                @endif
                                @if($facture->client_adresse)
                                    <p class="text-gray-600">{{ $facture->client_adresse }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Informations financières -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Informations financières</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex justify-between mb-2">
                                    <span>Montant HT:</span>
                                    <span>{{ number_format($facture->montant_ht, 2) }} {{ $facture->devise }}</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span>TVA ({{ $facture->taux_tva }}%):</span>
                                    <span>{{ number_format($facture->montant_ht * $facture->taux_tva / 100, 2) }} {{ $facture->devise }}</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg border-t pt-2">
                                    <span>Total TTC:</span>
                                    <span>{{ number_format($facture->montant_ttc, 2) }} {{ $facture->devise }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($facture->notes)
                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Notes</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p>{{ $facture->notes }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Statut et dates -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-gray-900">Statut</h5>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($facture->statut == 'payee') bg-green-100 text-green-800
                                @elseif($facture->statut == 'envoyee') bg-yellow-100 text-yellow-800
                                @elseif($facture->statut == 'annulee') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($facture->statut) }}
                            </span>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-gray-900">Date de facturation</h5>
                            <p>{{ $facture->date_facture->format('d/m/Y') }}</p>
                        </div>
                        
                        @if($facture->date_echeance)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-gray-900">Date d'échéance</h5>
                            <p>{{ $facture->date_echeance->format('d/m/Y') }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Paiements associés -->
                    @if($facture->paiements->count() > 0)
                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Paiements</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                @foreach($facture->paiements as $paiement)
                                    <div class="flex justify-between items-center py-2 border-b last:border-b-0">
                                        <div>
                                            <span class="font-medium">{{ number_format($paiement->montant, 2) }} {{ $paiement->devise }}</span>
                                            <span class="text-gray-600 ml-2">- {{ ucfirst($paiement->methode_paiement) }}</span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ $paiement->date_paiement->format('d/m/Y') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

