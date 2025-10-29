<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Modifier le compte') }}
            </h2>
            <a href="{{ route('comptes.show', $compte) }}" class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50">
                Annuler
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('comptes.update', $compte) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="nom" class="block text-sm font-medium text-gray-700">Nom du compte</label>
                                <input type="text" name="nom" id="nom" value="{{ old('nom', $compte->nom) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('nom') border-red-300 @enderror" required>
                                @error('nom')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Type de compte</label>
                                <select name="type" id="type"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('type') border-red-300 @enderror" required>
                                    @php($types = ['compte_courant' => 'Compte courant','epargne' => 'Épargne','orange_money' => 'Orange Money','wave' => 'Wave','cash' => 'Espèces'])
                                    @foreach($types as $val=>$label)
                                        <option value="{{ $val }}" {{ old('type', $compte->type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="devise" class="block text-sm font-medium text-gray-700">Devise</label>
                                <select name="devise" id="devise"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('devise') border-red-300 @enderror" required>
                                    @foreach(['XOF','EUR','USD'] as $d)
                                        <option value="{{ $d }}" {{ old('devise', $compte->devise) == $d ? 'selected' : '' }}>{{ $d }}</option>
                                    @endforeach
                                </select>
                                @error('devise')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="solde" class="block text-sm font-medium text-gray-700">Solde</label>
                                <input type="number" name="solde" id="solde" value="{{ old('solde', $compte->solde) }}" step="0.01" min="0"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('solde') border-red-300 @enderror">
                                @error('solde')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700">Description (optionnel)</label>
                                <textarea name="description" id="description" rows="3"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('description') border-red-300 @enderror">{{ old('description', $compte->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <input id="actif" name="actif" type="checkbox" value="1" {{ old('actif', $compte->actif) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                <label for="actif" class="ml-2 block text-sm text-gray-700">Actif</label>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('comptes.show', $compte) }}" class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50">Annuler</a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 rounded-md text-white font-medium" style="background-color:#D7901F;">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>



