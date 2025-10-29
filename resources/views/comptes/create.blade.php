<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nouveau compte') }}
            </h2>
            <a href="{{ route('comptes.index') }}" class="inline-flex items-center px-4 py-2 rounded-md text-white font-medium" style="background-color:#11325C;">
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('comptes.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Nom du compte -->
                            <div>
                                <label for="nom" class="block text-sm font-medium text-gray-700">Nom du compte</label>
                                <input type="text" name="nom" id="nom" value="{{ old('nom') }}" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('nom') border-red-300 @enderror" 
                                       placeholder="Ex: Compte principal, Orange Money, etc." required>
                                @error('nom')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Type de compte -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Type de compte</label>
                                <select name="type" id="type" 
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('type') border-red-300 @enderror" required>
                                    <option value="">Sélectionnez un type</option>
                                    <option value="compte_courant" {{ old('type') == 'compte_courant' ? 'selected' : '' }}>Compte courant</option>
                                    <option value="epargne" {{ old('type') == 'epargne' ? 'selected' : '' }}>Épargne</option>
                                    <option value="orange_money" {{ old('type') == 'orange_money' ? 'selected' : '' }}>Orange Money</option>
                                    <option value="wave" {{ old('type') == 'wave' ? 'selected' : '' }}>Wave</option>
                                    <option value="cash" {{ old('type') == 'cash' ? 'selected' : '' }}>Espèces</option>
                                </select>
                                @error('type')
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

                            <!-- Solde initial -->
                            <div>
                                <label for="solde" class="block text-sm font-medium text-gray-700">Solde initial</label>
                                <input type="number" name="solde" id="solde" value="{{ old('solde', 0) }}" 
                                       step="0.01" min="0"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('solde') border-red-300 @enderror" 
                                       placeholder="0.00">
                                @error('solde')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Description (optionnel)</label>
                                <textarea name="description" id="description" rows="3"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('description') border-red-300 @enderror" 
                                          placeholder="Description du compte...">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('comptes.index') }}" 
                               class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50">
                                Annuler
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-2 rounded-md text-white font-medium" style="background-color:#D7901F;">
                                Créer le compte
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

