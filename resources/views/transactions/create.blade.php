<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nouvelle transaction') }} - {{ ucfirst($type) }}
            </h2>
            <a href="{{ route('transactions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('transactions.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Type de transaction -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Type de transaction</label>
                                <select name="type" id="type" 
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('type') border-red-300 @enderror" required>
                                    <option value="recette" {{ $type === 'recette' ? 'selected' : '' }}>Recette</option>
                                    <option value="depense" {{ $type === 'depense' ? 'selected' : '' }}>Dépense</option>
                                    <option value="transfert" {{ $type === 'transfert' ? 'selected' : '' }}>Transfert</option>
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Compte -->
                            <div>
                                <label for="compte_id" class="block text-sm font-medium text-gray-700">Compte</label>
                                <select name="compte_id" id="compte_id" 
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('compte_id') border-red-300 @enderror" required>
                                    <option value="">Sélectionnez un compte</option>
                                    @foreach($comptes as $compte)
                                        <option value="{{ $compte->id }}" {{ old('compte_id') == $compte->id ? 'selected' : '' }}>
                                            {{ $compte->nom }} ({{ number_format($compte->solde, 0, ',', ' ') }} {{ $compte->devise }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('compte_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Montant -->
                            <div>
                                <label for="montant" class="block text-sm font-medium text-gray-700">Montant</label>
                                <input type="number" name="montant" id="montant" value="{{ old('montant') }}" 
                                       step="0.01" min="0"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('montant') border-red-300 @enderror" 
                                       placeholder="0.00" required>
                                @error('montant')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Devise -->
                            <div>
                                <label for="devise" class="block text-sm font-medium text-gray-700">Devise</label>
                                <select name="devise" id="devise" 
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('devise') border-red-300 @enderror" required>
                                    <option value="XOF" {{ old('devise', 'XOF') == 'XOF' ? 'selected' : '' }}>XOF (Franc CFA)</option>
                                    <option value="EUR" {{ old('devise') == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                    <option value="USD" {{ old('devise') == 'USD' ? 'selected' : '' }}>USD (Dollar)</option>
                                </select>
                                @error('devise')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Catégorie -->
                            <div>
                                <label for="categorie" class="block text-sm font-medium text-gray-700">Catégorie (optionnel)</label>
                                <input type="text" name="categorie" id="categorie" value="{{ old('categorie') }}" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('categorie') border-red-300 @enderror" 
                                       placeholder="Ex: Vente, Achat, Salaire, etc.">
                                @error('categorie')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Description (optionnel)</label>
                                <textarea name="description" id="description" rows="3"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('description') border-red-300 @enderror" 
                                          placeholder="Description de la transaction...">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Date de transaction -->
                            <div>
                                <label for="date_transaction" class="block text-sm font-medium text-gray-700">Date de transaction</label>
                                <input type="date" name="date_transaction" id="date_transaction" value="{{ old('date_transaction', date('Y-m-d')) }}" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('date_transaction') border-red-300 @enderror" required>
                                @error('date_transaction')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Statut -->
                            <div>
                                <label for="statut" class="block text-sm font-medium text-gray-700">Statut</label>
                                <select name="statut" id="statut" 
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('statut') border-red-300 @enderror">
                                    <option value="confirme" {{ old('statut', 'confirme') == 'confirme' ? 'selected' : '' }}>Confirmé</option>
                                    <option value="brouillon" {{ old('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                                </select>
                                @error('statut')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end space-x-4">
                            <a href="{{ route('transactions.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Annuler
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Enregistrer la transaction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
