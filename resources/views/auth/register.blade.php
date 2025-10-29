<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - AfriCleverAccounting</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .password-toggle {
            cursor: pointer;
        }
    </style>
</head>
<body class="min-h-screen" style="background-color: #11325C;">
    <!-- Header -->
    <header class="flex justify-center items-center bg-white p-6">
        <a href="/" class="flex items-center">
            <img src="{{ asset('images/logo-africlever.png') }}" alt="AfriCleverAccounting" class="h-10 w-auto">
        </a>
    </header>

    <!-- Main Content -->
    <div class="flex flex-col items-center justify-center h-screen px-4 py-4 pb-20">
        <!-- Registration Card -->
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-8 mx-auto max-h-full overflow-y-auto">
            <!-- Card Header -->
            <div class="flex items-center mb-8">
                <div class="w-6 h-6 mr-3" style="color: #11325C;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold" style="color: #333;">Création de votre compte ACA</h1>
            </div>

            <!-- Registration Form -->
    <form method="POST" action="{{ route('register') }}">
        @csrf

                <!-- Nom de l'entreprise -->
                <div class="mb-4">
                    <label for="company_name" class="block text-sm font-medium mb-2" style="color: #333;">Nom de l'entreprise</label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: Mbaye Commerce SARL">
                    @error('company_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prénom et Nom du responsable -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium mb-2" style="color: #333;">Prénom du responsable</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Amadou">
                        @error('first_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium mb-2" style="color: #333;">Nom du responsable</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Ex: Mbaye">
                        @error('last_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email professionnel ou numéro de mobile -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium mb-2" style="color: #333;">Email professionnel ou numéro de mobile</label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Ex: contact@monentreprise.sn ou +2221 77 00 00 00">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
        </div>

                <!-- Mot de passe et Confirmation -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="password" class="block text-sm font-medium mb-2" style="color: #333;">Mot de passe</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pr-12"
                                   placeholder="Créez un mot de passe sécurisé">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 password-toggle" onclick="togglePassword('password')">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium mb-2" style="color: #333;">Confirmez le mot de passe</label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pr-12"
                                   placeholder="Confirmez votre mot de passe">
                            <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 password-toggle" onclick="togglePassword('password_confirmation')">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Type d'entreprise -->
                <div class="mb-6">
                    <label for="business_type" class="block text-sm font-medium mb-2" style="color: #333;">Type d'entreprise</label>
                    <div class="relative">
                        <select id="business_type" name="business_type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none bg-white">
                            <option value="">Sélectionnez le type d'entreprise</option>
                            <option value="sarl">SARL</option>
                            <option value="sa">SA</option>
                            <option value="sarlu">SARLU</option>
                            <option value="eurl">EURL</option>
                            <option value="sas">SAS</option>
                            <option value="sasu">SASU</option>
                            <option value="auto_entrepreneur">Auto-entrepreneur</option>
                            <option value="autre">Autre</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    @error('business_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
        </div>

                <!-- Conditions générales -->
                <div class="mb-6">
                    <label class="flex items-start">
                        <input type="checkbox" name="terms" required class="mt-1 mr-3 rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="text-sm" style="color: #333;">
                            J'accepte les 
                            <a href="#" class="underline" style="color: #D7901F;">Conditions générales d'utilisation</a> 
                            et la 
                            <a href="#" class="underline" style="color: #D7901F;">Politique de confidentialité</a>
                        </span>
                    </label>
                    @error('terms')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 px-4 rounded-lg text-white font-medium mb-4" style="background-color: #D7901F;">
                    Créer mon compte
                </button>

                <!-- Login Link -->
                <div class="text-center">
                    <span class="text-sm" style="color: #333;">Vous avez déjà un compte? </span>
                    <a href="{{ route('login') }}" class="text-sm font-medium underline" style="color: #D7901F;">
                        Se connecter
                    </a>
                </div>
            </form>
        </div>
        </div>

    <!-- Footer -->
    <footer class="fixed bottom-0 left-0 right-0 p-6 z-10">
        <!-- Copyright and Language -->
        <div class="flex justify-between items-center text-white">
            <div style="color: #a8b8d8;">
                © 2025 AfriCleverAccounting
            </div>
            <div class="flex items-center space-x-2" style="color: #a8b8d8;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>Français</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>
    </footer>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleButton = document.querySelector(`#${fieldId} + .password-toggle svg`);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                `;
            } else {
                passwordInput.type = 'password';
                toggleButton.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
        }
    </script>
</body>
</html>