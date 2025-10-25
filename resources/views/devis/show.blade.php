<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Détails du Devis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">Devis {{ $devis->numero_devis }}</h3>
                            <p class="text-gray-600">Créé le {{ $devis->date_devis->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('devis.edit', $devis) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Modifier
                            </a>
                            <a href="{{ route('devis.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Retour
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Informations client -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Informations client</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="font-medium">{{ $devis->client_nom }}</p>
                                @if($devis->client_email)
                                    <p class="text-gray-600">{{ $devis->client_email }}</p>
                                @endif
                                @if($devis->client_telephone)
                                    <p class="text-gray-600">{{ $devis->client_telephone }}</p>
                                @endif
                                @if($devis->client_adresse)
                                    <p class="text-gray-600">{{ $devis->client_adresse }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Informations financières -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Informations financières</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex justify-between mb-2">
                                    <span>Montant HT:</span>
                                    <span>{{ number_format($devis->montant_ht, 2) }} {{ $devis->devise }}</span>
                                </div>
                                <div class="flex justify-between mb-2">
                                    <span>TVA ({{ $devis->taux_tva }}%):</span>
                                    <span>{{ number_format($devis->montant_ht * $devis->taux_tva / 100, 2) }} {{ $devis->devise }}</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg border-t pt-2">
                                    <span>Total TTC:</span>
                                    <span>{{ number_format($devis->montant_ttc, 2) }} {{ $devis->devise }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($devis->notes)
                        <div class="mt-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Notes</h4>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p>{{ $devis->notes }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Statut et dates -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-gray-900">Statut</h5>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($devis->statut == 'accepte') bg-green-100 text-green-800
                                @elseif($devis->statut == 'envoye') bg-yellow-100 text-yellow-800
                                @elseif($devis->statut == 'refuse') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($devis->statut) }}
                            </span>
                        </div>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-gray-900">Date de création</h5>
                            <p>{{ $devis->date_devis->format('d/m/Y') }}</p>
                        </div>
                        
                        @if($devis->date_validite)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-gray-900">Date de validité</h5>
                            <p>{{ $devis->date_validite->format('d/m/Y') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

