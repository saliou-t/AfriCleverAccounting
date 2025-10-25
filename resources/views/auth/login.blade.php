<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - AfriCleverAccounting</title>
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
    <header class="flex justify-between items-center bg-white p-6">
       <div class="flex items-center">
        <a href="/" class="flex items-center">
            <span class="text-xl font-bold" style="color: #11325C;">AfriCleverAccounting</span>
        </a>
       </div>
    </header>

    <!-- Main Content -->
    <div class="flex flex-col items-center justify-center min-h-screen px-4 pt-2">
        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-8 mx-auto">
            <!-- Card Header -->
            <div class="flex flex-col items-center mb-8">
                <h1 class="text-2xl font-bold" style="color: #333;">Se connecter</h1>
                <a href="{{ route('register') }}" class="mt-4 px-4 py-2 rounded-lg text-white font-medium" style="background-color: #D7901F;">
                    Créer un compte
                </a>
            </div>

            <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium mb-2" style="color: #333;">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Votre adresse email">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
        </div>

                <!-- Password Field -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium mb-2" style="color: #333;">Mot de passe</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent pr-12"
                               placeholder="Votre mot de passe">
                        <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 password-toggle" onclick="togglePassword()">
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

                <!-- Form Actions -->
                <div class="flex justify-between items-center">
                    <a href="{{ route('password.request') }}" class="text-sm" style="color: #333;">
                        Mot de passe oublié ?
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-lg text-white font-medium" style="background-color: #11325C;">
                        Se connecter
                    </button>
                </div>
            </form>
        </div>
        </div>

    <!-- Footer -->
    <footer class="absolute bottom-0 left-0 right-0 p-6">
        <!-- Payment Methods -->
        <div class="flex justify-center space-x-4 mb-6">
            <div class="px-4 py-2 rounded-lg text-white font-semibold" style="background-color: #ff6b35;">
                Orange Money
            </div>
            <div class="px-4 py-2 rounded-lg text-white font-semibold" style="background-color: #20b2aa;">
                Wave
            </div>
            <div class="px-4 py-2 rounded-lg text-white font-semibold" style="background-color: #228b22;">
                Bnp Paribas
            </div>
            <div class="px-4 py-2 rounded-lg text-white font-semibold bg-white" style="color: #333;">
                Ecobank
            </div>
        </div>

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
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.password-toggle svg');
            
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