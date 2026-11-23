<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMA 2026 — Salon International de la Musique d\'Abidjan')</title>
    <meta name="description" content="@yield('meta_description', 'Le Salon International de la Musique d\'Abidjan (SIMA 2026) est le rendez-vous incontournable des professionnels des industries musicales africaines et internationales.')">
    
    <!-- Open Graph / Meta Réseaux Sociaux -->
    <meta property="og:title" content="@yield('title', 'SIMA 2026 — Salon International de la Musique d\'Abidjan')">
    <meta property="og:description" content="Du 23 au 25 Avril 2026 à Abidjan. Marché professionnel, conférences, formations BOOST et showcases live.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="https://simaonline.net/images/og-sima.jpg">

    <!-- Typographie Officielle : Montserrat & Inter (look Gotham / Editorial) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&display=swap" rel="stylesheet">

    <!-- Styles et Scripts compilés par Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-[#f8f5ed] text-[#01396b] font-['Montserrat',sans-serif] selection:bg-[#f2ba0d] selection:text-[#01396b] antialiased min-h-screen flex flex-col"
      x-data="{ mobileMenuOpen: false }">

    <!-- Preloader immersif d'introduction (avec mémorisation de session) -->
    <div x-data="simaPreloader"
         x-show="loading"
         x-transition:leave="transition ease-out duration-700"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-105 pointer-events-none"
         class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-[#01396b] text-white">
        <div class="w-full max-w-md px-6 text-center">
            <!-- Logo SIMA Stylisé -->
            <div class="inline-flex items-center space-x-3 mb-8">
                <div class="w-14 h-14 bg-[#f2ba0d] rounded-2xl shadow-[4px_4px_0px_#ffffff] flex items-center justify-center font-black text-2xl text-[#01396b]">
                    S
                </div>
                <div class="text-left">
                    <span class="block text-3xl font-black tracking-tighter text-white">SIMA <span class="text-[#f2ba0d]">2026</span></span>
                    <span class="block text-xs uppercase tracking-widest text-[#f8f5ed]/70 font-semibold">Salon de la Musique d'Abidjan</span>
                </div>
            </div>

            <!-- Barre de progression dorée -->
            <div class="w-full bg-[#014e93] h-2.5 rounded-full overflow-hidden border border-white/10 p-0.5">
                <div class="h-full bg-gradient-to-r from-[#f2ba0d] to-[#ffe58f] rounded-full transition-all duration-150 ease-out"
                     :style="`width: ${progress}%`"></div>
            </div>

            <!-- Pourcentage dynamique -->
            <div class="mt-4 flex justify-between items-center text-xs font-bold text-white/80">
                <span class="uppercase tracking-widest text-[#f2ba0d]">Chargement de l'expérience</span>
                <span class="font-mono text-base text-white" x-text="`${progress}%`">0%</span>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <x-navbar />

    <!-- Alertes / Flash Messages -->
    @if(session('success'))
        <div class="max-w-[1180px] w-full mx-auto px-4 mt-6">
            <div class="bg-emerald-50 border-2 border-emerald-500 text-emerald-900 px-6 py-4 rounded-2xl flex items-center justify-between shadow-[5px_5px_0px_#10b981]">
                <div class="flex items-center space-x-3">
                    <svg class="w-6 h-6 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="font-semibold text-sm md:text-base">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold text-xl leading-none">
                    &times;
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-[1180px] w-full mx-auto px-4 mt-6">
            <div class="bg-rose-50 border-2 border-rose-500 text-rose-900 px-6 py-4 rounded-2xl flex items-center justify-between shadow-[5px_5px_0px_#f43f5e]">
                <div class="flex items-center space-x-3">
                    <svg class="w-6 h-6 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-semibold text-sm md:text-base">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-bold text-xl leading-none">
                    &times;
                </button>
            </div>
        </div>
    @endif

    <!-- Contenu Principal -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Pied de page -->
    <x-footer />

    @stack('scripts')
</body>
</html>
