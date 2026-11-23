<header class="sticky top-0 z-50 bg-[#01396b]/95 backdrop-blur-md border-b border-white/10 text-white transition-all duration-300">
    <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 h-[76px] flex items-center justify-between">
        
        <!-- Logo Officiel SIMA 2026 -->
        <a href="{{ route('home') }}" class="flex items-center space-x-3 group focus:outline-none">
            <div class="w-10 h-10 bg-[#f2ba0d] rounded-xl flex items-center justify-center font-black text-xl text-[#01396b] shadow-[3px_3px_0px_#ffffff] transition-transform duration-300 group-hover:scale-105">
                S
            </div>
            <div class="flex flex-col">
                <span class="text-2xl font-black tracking-tight leading-none text-white">
                    SIMA<span class="text-[#f2ba0d]">2026</span>
                </span>
                <span class="text-[9px] uppercase tracking-widest text-[#f8f5ed]/80 font-bold mt-0.5">
                    Abidjan • Musique
                </span>
            </div>
        </a>

        <!-- Liens Desktop (Navigation Centrale) -->
        <nav class="hidden lg:flex items-center space-x-7" aria-label="Navigation principale">
            <a href="{{ route('home') }}" class="sima-nav-link {{ request()->routeIs('home') ? '!text-[#f2ba0d]' : '' }}">
                Accueil
            </a>
            <a href="{{ route('home') }}#le-salon" class="sima-nav-link">
                Le Salon
            </a>
            <a href="{{ route('formations') }}" class="sima-nav-link {{ request()->routeIs('formations') ? '!text-[#f2ba0d]' : '' }}">
                Formations
            </a>
            <a href="{{ route('programme') }}" class="sima-nav-link {{ request()->routeIs('programme') ? '!text-[#f2ba0d]' : '' }}">
                Programme
            </a>
            <a href="{{ route('speakers') }}" class="sima-nav-link {{ request()->routeIs('speakers') ? '!text-[#f2ba0d]' : '' }}">
                Speakers
            </a>
            <a href="{{ route('reservations') }}" class="sima-nav-link {{ request()->routeIs('reservations') ? '!text-[#f2ba0d]' : '' }}">
                Réservations
            </a>
        </nav>

        <!-- Actions Droite (Langue + CTA + Burger) -->
        <div class="flex items-center space-x-3 md:space-x-4">
            
            <!-- Sélecteur de Langue Pilule -->
            <div class="hidden sm:inline-flex items-center bg-white/10 p-1 rounded-full text-xs font-bold border border-white/15">
                <span class="px-2.5 py-1 bg-[#f2ba0d] text-[#01396b] rounded-full shadow-sm">FR</span>
                <a href="#en" class="px-2.5 py-1 text-white/70 hover:text-white transition-colors" title="English version">EN</a>
            </div>

            <!-- Bouton Inscription CTA Principal -->
            <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2.5 !px-5 !text-xs md:!text-sm whitespace-nowrap">
                <span>S'INSCRIRE</span>
                <svg class="w-3.5 h-3.5 ml-1.5 hidden sm:inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>

            <!-- Bouton Menu Burger Mobile -->
            <button type="button" 
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]"
                    aria-label="Menu principal"
                    :aria-expanded="mobileMenuOpen">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu Overlay Plein Écran Mobile / Tablette -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="lg:hidden fixed inset-x-0 top-[76px] bottom-0 bg-[#01396b]/98 backdrop-blur-xl border-t border-white/10 z-40 overflow-y-auto p-6 flex flex-col justify-between">
        
        <div class="space-y-4 pt-4">
            <div class="text-xs uppercase tracking-widest text-[#f2ba0d] font-bold mb-4">
                Navigation officielle
            </div>
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-white hover:text-[#f2ba0d] transition-colors py-2 border-b border-white/10">
                ACCUEIL
            </a>
            <a href="{{ route('home') }}#le-salon" @click="mobileMenuOpen = false" class="block text-2xl font-black text-white hover:text-[#f2ba0d] transition-colors py-2 border-b border-white/10">
                LE SALON
            </a>
            <a href="{{ route('formations') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-white hover:text-[#f2ba0d] transition-colors py-2 border-b border-white/10">
                FORMATIONS (BOOST)
            </a>
            <a href="{{ route('programme') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-white hover:text-[#f2ba0d] transition-colors py-2 border-b border-white/10">
                PROGRAMME 2026
            </a>
            <a href="{{ route('speakers') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-white hover:text-[#f2ba0d] transition-colors py-2 border-b border-white/10">
                SPEAKERS & INTERVENANTS
            </a>
            <a href="{{ route('reservations') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-white hover:text-[#f2ba0d] transition-colors py-2 border-b border-white/10">
                CONSULTER MA RÉSERVATION
            </a>
        </div>

        <!-- Coordonnées et Bouton Inscription Mobile -->
        <div class="mt-8 pt-6 border-t border-white/10 space-y-4">
            <a href="{{ route('inscription') }}" @click="mobileMenuOpen = false" class="w-full sima-btn-yellow text-center !py-3.5 justify-center">
                S'INSCRIRE MAINTENANT &rarr;
            </a>

            <div class="bg-white/5 rounded-2xl p-4 border border-white/10 text-xs text-white/80 space-y-1">
                <div class="font-bold text-[#f2ba0d] uppercase tracking-wider">Lieu de l'événement</div>
                <div>Sofitel Abidjan Hôtel Ivoire & Palais de la Culture</div>
                <div>Abidjan, Côte d'Ivoire • 23 au 25 Avril 2026</div>
                <div class="pt-2 text-white/60">Contact : contact@simaonline.net</div>
            </div>
        </div>
    </div>
</header>
