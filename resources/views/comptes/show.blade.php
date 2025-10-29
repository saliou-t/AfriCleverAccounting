<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails du compte') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('comptes.edit', $compte) }}" class="inline-flex items-center px-4 py-2 rounded-md text-white font-medium" style="background-color:#11325C;">
                    Modifier
                </a>
                <a href="{{ route('comptes.index') }}" class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50">
                    Retour
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Informations</h3>
                            <div class="space-y-2 text-gray-700">
                                <div><span class="text-gray-500">Nom:</span> <span class="font-medium">{{ $compte->nom }}</span></div>
                                <div><span class="text-gray-500">Type:</span> <span class="font-medium">{{ ucfirst(str_replace('_',' ',$compte->type)) }}</span></div>
                                <div><span class="text-gray-500">Devise:</span> <span class="font-medium">{{ $compte->devise }}</span></div>
                                <div><span class="text-gray-500">Statut:</span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $compte->actif ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $compte->actif ? 'Actif' : 'Inactif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Solde</h3>
                            <div class="flex items-baseline space-x-2">
                                <div class="text-3xl font-bold text-gray-900">{{ number_format($compte->solde, 0, ',', ' ') }}</div>
                                <div class="text-gray-500">{{ $compte->devise }}</div>
                            </div>
                            @if($compte->description)
                                <div class="mt-4">
                                    <h4 class="text-sm font-semibold text-gray-700">Description</h4>
                                    <p class="text-gray-600">{{ $compte->description }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Dernières transactions</h3>
                        @if($compte->transactions->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($compte->transactions as $transaction)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->date_transaction->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $transaction->type === 'recette' ? 'bg-green-100 text-green-800' : ($transaction->type === 'depense' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }}">
                                                    {{ ucfirst($transaction->type) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ $transaction->description ?: '—' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $transaction->type === 'recette' ? 'text-green-600' : ($transaction->type === 'depense' ? 'text-red-600' : 'text-blue-600') }}">
                                                {{ $transaction->type === 'depense' ? '-' : '+' }}{{ number_format($transaction->montant, 0, ',', ' ') }} {{ $transaction->devise }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-sm text-gray-600">Aucune transaction pour ce compte.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>



