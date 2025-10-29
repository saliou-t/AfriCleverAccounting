<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mes factures') }}
            </h2>
            
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($factures->count() > 0)
                <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N° Facture</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant TTC</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($factures as $facture)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $facture->numero_facture }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div>
                                            <div class="font-medium">{{ $facture->client_nom }}</div>
                                            @if($facture->client_email)
                                                <div class="text-gray-500 text-xs">{{ $facture->client_email }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $facture->date_facture->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ number_format($facture->montant_ttc, 0, ',', ' ') }} {{ $facture->devise }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $facture->statut === 'payee' ? 'bg-green-100 text-green-800' : 
                                               ($facture->statut === 'envoyee' ? 'bg-yellow-100 text-yellow-800' : 
                                               ($facture->statut === 'brouillon' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800')) }}">
                                            {{ ucfirst($facture->statut) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-3">
                                            <a href="{{ route('factures.show', $facture) }}" class="text-blue-600 hover:text-blue-500 text-sm font-medium">Voir</a>
                                            <a href="{{ route('factures.edit', $facture) }}" class="text-indigo-600 hover:text-indigo-500 text-sm font-medium">Modifier</a>
                                            <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-500 text-sm font-medium">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="px-6 py-3 border-t border-gray-200">
                        {{ $factures->links() }}
                    </div>
                </div>
            @else
                <div class="text-center ">
                    
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Aucune facture</h3>
                    <p class="mt-1 text-sm text-gray-500">Commencez par créer votre première facture.</p>
                    <div class="mt-6 text-center ">
                        <a href="{{ route('factures.create') }}" class="inline-flex items-center px-4 py-2 rounded-md text-white font-medium" style="background-color:#D7901F;">Nouvelle facture</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

