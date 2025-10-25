<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AfriCleverAccounting - Gestion financière pour PME africaines</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
            <style>
        body {
            font-family: 'Inter', sans-serif;
        }
            </style>
    </head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <img src="{{ asset('images/logo-africlever.png') }}" alt="AfriCleverAccounting" class="h-12 w-auto">
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Se connecter</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">S'inscrire</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-20" style="background: linear-gradient(135deg, #11325C 0%, #0a2540 50%, #11325C 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white">
                    <h1 class="text-5xl font-bold mb-6 leading-tight">
                        Bienvenue sur <span style="color: #D7901F;">AfriCleverAccounting</span>
                    </h1>
                    <p class="text-xl mb-4" style="color: #a8b8d8;">
                        "La gestion budgétaire pensée pour les PME africaines"
                    </p>
                    <p class="text-lg mb-8" style="color: #8fa3c7;">
                        Une plateforme intuitive, locale et sécurisée pour suivre vos finances
                    </p>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        <a href="{{ route('register') }}" class="text-white font-semibold py-3 px-8 rounded-lg text-center transition duration-300" style="background-color: #D7901F;" onmouseover="this.style.backgroundColor='#b87a1a'" onmouseout="this.style.backgroundColor='#D7901F'">
                            Démarrer avec ACA
                        </a>
                        <a href="#demo" class="bg-transparent border-2 text-white font-semibold py-3 px-8 rounded-lg text-center transition duration-300 flex items-center justify-center" style="border-color: #D7901F; color: #D7901F;" onmouseover="this.style.backgroundColor='#D7901F'; this.style.color='white'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#D7901F'">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8 5v10l8-5-8-5z"/>
                            </svg>
                            Voir la démo
                        </a>
                    </div>
                    
                    <h2 class="text-3xl font-bold text-white">
                        Simplifiez la gestion budgétaire de votre PME
                    </h2>
                </div>
                
                <!-- Right Image -->
                <div class="relative">
                    <div class="bg-white rounded-2xl p-8 shadow-2xl">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6">
                            <div class="flex items-center justify-center space-x-4 mb-6">
                                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">Tableau de bord</h3>
                                    <p class="text-sm text-gray-600">Vue d'ensemble de vos finances</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white rounded-lg p-4 shadow-sm">
                                    <div class="text-2xl font-bold text-green-600">2,450,000</div>
                                    <div class="text-sm text-gray-600">XOF</div>
                                    <div class="text-xs text-gray-500">Solde total</div>
                                </div>
                                <div class="bg-white rounded-lg p-4 shadow-sm">
                                    <div class="text-2xl font-bold text-blue-600">15</div>
                                    <div class="text-sm text-gray-600">Transactions</div>
                                    <div class="text-xs text-gray-500">Ce mois</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4" style="color: #11325C;">Fonctionnalités clés</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Des outils pensés pour les entrepreneurs africains, par des experts qui comprennent vos défis
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center p-8 rounded-xl hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6" style="background-color: #f3e8d1;">
                        <svg class="w-8 h-8" style="color: #11325C;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4" style="color: #11325C;">Suivi Budgétaire</h3>
                    <p class="text-gray-600">
                        Gérez vos finances avec des outils automatisés adaptés à votre entreprise
                    </p>
                </div>
                
                <!-- Feature 2 -->
                <div class="text-center p-8 rounded-xl hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6" style="background-color: #f3e8d1;">
                        <svg class="w-8 h-8" style="color: #11325C;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4" style="color: #11325C;">Multi-comptes</h3>
                    <p class="text-gray-600">
                        Connectez tous vos comptes bancaires/Mobile Money et pour des transaction et une gestion des dépenses simplifié
                    </p>
                </div>
                
                <!-- Feature 3 -->
                <div class="text-center p-8 rounded-xl hover:shadow-lg transition duration-300">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6" style="background-color: #f3e8d1;">
                        <svg class="w-8 h-8" style="color: #11325C;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4" style="color: #11325C;">Tableaux de Bord</h3>
                    <p class="text-gray-600">
                        Visualiser à temps réels et exporter vos données financières dans différents formats
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial & Partners Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Testimonial -->
                <div>
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                    </div>
                    <blockquote class="text-lg italic text-gray-700 mb-4">
                        "AfriCleverAccounting a révolutionné la gestion de mon entreprise. Les rapports sont clairs, le support est excellent, et l'interface comprend vraiment nos méthodes de travail."
                    </blockquote>
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center mr-3">
                            <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Amadou Mbaye</div>
                            <div class="text-sm text-gray-600">Directeur, Mbaye & Associés</div>
                        </div>
                    </div>
                </div>
                
                <!-- Partners -->
                <div>
                    <h3 class="text-2xl font-bold mb-8" style="color: #11325C;">Nos partenaires de Confiance</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-green-600 text-white p-4 rounded-lg text-center font-semibold">
                            Bnp Paribas
                        </div>
                        <div class="bg-orange-500 text-white p-4 rounded-lg text-center font-semibold">
                            Orange Money
                        </div>
                        <div class="bg-blue-800 text-white p-4 rounded-lg text-center font-semibold">
                            Ecobank
                        </div>
                        <div class="bg-teal-500 text-white p-4 rounded-lg text-center font-semibold">
                            Wave
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white py-12" style="background-color: #11325C;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex space-x-6 mb-4 md:mb-0">
                    <a href="#" class="hover:text-white" style="color: #a8b8d8;">Aide</a>
                    <a href="#" class="hover:text-white" style="color: #a8b8d8;">Mentions Légales</a>
                    <div class="relative">
                        <select class="bg-transparent border-none focus:outline-none" style="color: #a8b8d8;">
                            <option>Français</option>
                            <option>English</option>
                        </select>
                        <svg class="w-4 h-4 absolute right-0 top-1/2 transform -translate-y-1/2 pointer-events-none" style="color: #a8b8d8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4 mb-4 md:mb-0">
                    <span style="color: #a8b8d8;">WhatsApp</span>
                    <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.108"/>
                    </svg>
                </div>
                
                <div style="color: #a8b8d8;">
                    © 2025 AfriCleverAccounting
                </div>
            </div>
        </div>
    </footer>
    </body>
</html>