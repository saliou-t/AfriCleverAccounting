<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le Devis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('devis.update', $devis) }}">
                        @csrf
                        @method('PUT')

                        <!-- Informations client -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informations client</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="client_nom" :value="__('Nom du client')" />
                                    <x-text-input id="client_nom" class="block mt-1 w-full" type="text" name="client_nom" :value="old('client_nom', $devis->client_nom)" required />
                                    <x-input-error :messages="$errors->get('client_nom')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="client_email" :value="__('Email (optionnel)')" />
                                    <x-text-input id="client_email" class="block mt-1 w-full" type="email" name="client_email" :value="old('client_email', $devis->client_email)" />
                                    <x-input-error :messages="$errors->get('client_email')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="client_telephone" :value="__('Téléphone (optionnel)')" />
                                    <x-text-input id="client_telephone" class="block mt-1 w-full" type="text" name="client_telephone" :value="old('client_telephone', $devis->client_telephone)" />
                                    <x-input-error :messages="$errors->get('client_telephone')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="date_validite" :value="__('Date de validité')" />
                                    <x-text-input id="date_validite" class="block mt-1 w-full" type="date" name="date_validite" :value="old('date_validite', $devis->date_validite?->format('Y-m-d'))" />
                                    <x-input-error :messages="$errors->get('date_validite')" class="mt-2" />
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <x-input-label for="client_adresse" :value="__('Adresse (optionnel)')" />
                                <textarea id="client_adresse" name="client_adresse" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('client_adresse', $devis->client_adresse) }}</textarea>
                                <x-input-error :messages="$errors->get('client_adresse')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Informations financières -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informations financières</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="montant_ht" :value="__('Montant HT')" />
                                    <x-text-input id="montant_ht" class="block mt-1 w-full" type="number" step="0.01" name="montant_ht" :value="old('montant_ht', $devis->montant_ht)" required />
                                    <x-input-error :messages="$errors->get('montant_ht')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="taux_tva" :value="__('Taux TVA (%)')" />
                                    <x-text-input id="taux_tva" class="block mt-1 w-full" type="number" step="0.01" name="taux_tva" :value="old('taux_tva', $devis->taux_tva)" />
                                    <x-input-error :messages="$errors->get('taux_tva')" class="mt-2" />
                                </div>
                                
                                <div>
                                    <x-input-label for="devise" :value="__('Devise')" />
                                    <x-text-input id="devise" class="block mt-1 w-full" type="text" name="devise" :value="old('devise', $devis->devise)" required />
                                    <x-input-error :messages="$errors->get('devise')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="mb-6">
                            <x-input-label for="statut" :value="__('Statut')" />
                            <select id="statut" name="statut" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="brouillon" {{ old('statut', $devis->statut) == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                                <option value="envoye" {{ old('statut', $devis->statut) == 'envoye' ? 'selected' : '' }}>Envoyé</option>
                                <option value="accepte" {{ old('statut', $devis->statut) == 'accepte' ? 'selected' : '' }}>Accepté</option>
                                <option value="refuse" {{ old('statut', $devis->statut) == 'refuse' ? 'selected' : '' }}>Refusé</option>
                                <option value="expire" {{ old('statut', $devis->statut) == 'expire' ? 'selected' : '' }}>Expiré</option>
                            </select>
                            <x-input-error :messages="$errors->get('statut')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <x-input-label for="notes" :value="__('Notes (optionnel)')" />
                            <textarea id="notes" name="notes" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old('notes', $devis->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end">
                            <a href="{{ route('devis.show', $devis) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-4">
                                Annuler
                            </a>
                            <x-primary-button>
                                {{ __('Mettre à jour le devis') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

