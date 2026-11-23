<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 text-[#01396b] shadow-sm transition-all duration-300">
    <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 h-[76px] flex items-center justify-between">
        
        <!-- Logo Officiel SIMA 2026 (Bleu & Blanc) -->
        <a href="{{ route('home') }}" class="flex items-center space-x-3 group focus:outline-none">
            <div class="w-10 h-10 bg-[#014e93] rounded-xl flex items-center justify-center font-black text-xl text-white shadow-md transition-transform duration-300 group-hover:scale-105">
                S
            </div>
            <div class="flex flex-col">
                <span class="text-2xl font-black tracking-tight leading-none text-[#01396b]">
                    SIMA<span class="text-[#014e93]">2026</span>
                </span>
                <span class="text-[9px] uppercase tracking-widest text-[#64748b] font-bold mt-0.5">
                    Abidjan • Musique
                </span>
            </div>
        </a>

        <!-- Liens Desktop (Navigation Centrale en Bleu) -->
        <nav class="hidden lg:flex items-center space-x-7" aria-label="Navigation principale">
            <a href="{{ route('home') }}" class="sima-nav-link {{ request()->routeIs('home') ? '!text-[#014e93] !font-black' : '' }}">
                Accueil
            </a>
            <a href="{{ route('home') }}#le-salon" class="sima-nav-link">
                Le Salon
            </a>
            <a href="{{ route('formations') }}" class="sima-nav-link {{ request()->routeIs('formations') ? '!text-[#014e93] !font-black' : '' }}">
                Formations
            </a>
            <a href="{{ route('programme') }}" class="sima-nav-link {{ request()->routeIs('programme') ? '!text-[#014e93] !font-black' : '' }}">
                Programme
            </a>
            <a href="{{ route('speakers') }}" class="sima-nav-link {{ request()->routeIs('speakers') ? '!text-[#014e93] !font-black' : '' }}">
                Speakers
            </a>
            <a href="{{ route('home') }}#retrospective" class="sima-nav-link">
                Galerie
            </a>
            <a href="{{ route('reservations') }}" class="sima-nav-link {{ request()->routeIs('reservations') ? '!text-[#014e93] !font-black' : '' }}">
                Réservations
            </a>
        </nav>

        <!-- Actions Droite (Langue + Bouton Inscription Bleu + Burger) -->
        <div class="flex items-center space-x-3 md:space-x-4">
            
            <!-- Sélecteur de Langue Pilule (Gris/Bleu épuré) -->
            <div class="hidden sm:inline-flex items-center bg-slate-100 p-1 rounded-full text-xs font-bold border border-slate-200">
                <span class="px-2.5 py-1 bg-[#014e93] text-white rounded-full shadow-sm">FR</span>
                <a href="#en" class="px-2.5 py-1 text-[#64748b] hover:text-[#01396b] transition-colors" title="English version">EN</a>
            </div>

            <!-- Bouton Inscription CTA Principal (Bleu Roi sur fond blanc) -->
            <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2.5 !px-5 !text-xs md:!text-sm whitespace-nowrap">
                <span>S'INSCRIRE</span>
                <svg class="w-3.5 h-3.5 ml-1.5 hidden sm:inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>

            <!-- Bouton Menu Burger Mobile -->
            <button type="button" 
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#01396b] transition-colors focus:outline-none focus:ring-2 focus:ring-[#014e93]"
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

    <!-- Menu Overlay Plein Écran Mobile (Fond Blanc & Écritures Bleues) -->
    <div x-show="mobileMenuOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="lg:hidden fixed inset-x-0 top-[76px] bottom-0 bg-white/98 backdrop-blur-xl border-t border-slate-200 z-40 overflow-y-auto p-6 flex flex-col justify-between">
        
        <div class="space-y-4 pt-4">
            <div class="text-xs uppercase tracking-widest text-[#014e93] font-black mb-4">
                Navigation officielle
            </div>
            <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                ACCUEIL
            </a>
            <a href="{{ route('home') }}#le-salon" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                LE SALON
            </a>
            <a href="{{ route('formations') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                FORMATIONS (BOOST)
            </a>
            <a href="{{ route('programme') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                PROGRAMME 2026
            </a>
            <a href="{{ route('speakers') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                SPEAKERS & INTERVENANTS
            </a>
            <a href="{{ route('home') }}#retrospective" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                GALERIE RÉTROSPECTIVE
            </a>
            <a href="{{ route('reservations') }}" @click="mobileMenuOpen = false" class="block text-2xl font-black text-[#01396b] hover:text-[#014e93] transition-colors py-2 border-b border-slate-100">
                CONSULTER MA RÉSERVATION
            </a>
        </div>

        <!-- Coordonnées et Bouton Inscription Mobile -->
        <div class="mt-8 pt-6 border-t border-slate-200 space-y-4">
            <a href="{{ route('inscription') }}" @click="mobileMenuOpen = false" class="w-full sima-btn-primary text-center !py-3.5 justify-center">
                S'INSCRIRE MAINTENANT &rarr;
            </a>

            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 text-xs text-[#64748b] space-y-1">
                <div class="font-bold text-[#01396b] uppercase tracking-wider">Lieu de l'événement</div>
                <div>Sofitel Abidjan Hôtel Ivoire & Palais de la Culture</div>
                <div>Abidjan, Côte d'Ivoire • 23 au 25 Avril 2026</div>
                <div class="pt-2 text-[#014e93] font-semibold">Contact : contact@simaonline.net</div>
            </div>
        </div>
    </div>
</header>
