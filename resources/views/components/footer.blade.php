<footer class="bg-[#01396b] text-white pt-16 pb-12 border-t-4 border-[#f2ba0d]">
    <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
        
        <!-- Haut de Footer : Newsletter Banner -->
        <div class="bg-gradient-to-r from-[#014e93] to-[#01396b] border border-white/15 rounded-3xl p-8 md:p-12 mb-16 shadow-[0_20px_50px_rgba(0,0,0,0.3)] flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-xl">
                <span class="inline-block px-3 py-1 bg-[#f2ba0d] text-[#01396b] text-xs font-black uppercase tracking-wider rounded-full mb-3">
                    Restez Informé
                </span>
                <h3 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                    Rejoignez la communauté du SIMA 2026
                </h3>
                <p class="text-white/80 text-sm md:text-base mt-2">
                    Recevez en avant-première les annonces d'intervenants, l'ouverture des masterclasses et les opportunités de networking B2B.
                </p>
            </div>
            
            <form action="{{ route('home') }}" method="GET" class="w-full lg:w-auto flex-shrink-0 flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <input type="email" 
                       placeholder="Votre adresse email professionnelle" 
                       required
                       class="px-5 py-3.5 rounded-full bg-white text-[#01396b] font-medium text-sm placeholder:text-[#5f6d7c] focus:outline-none focus:ring-4 focus:ring-[#f2ba0d] w-full sm:w-80 shadow-inner">
                <button type="submit" class="sima-btn-yellow !py-3.5 !px-7 whitespace-nowrap justify-center">
                    S'ABONNER
                </button>
            </form>
        </div>

        <!-- Corps du Footer (4 Colonnes) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-white/10">
            
            <!-- Colonne 1 & 2 : Marque & Présentation -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-[#f2ba0d] rounded-2xl flex items-center justify-center font-black text-2xl text-[#01396b] shadow-[4px_4px_0px_#ffffff]">
                        S
                    </div>
                    <div>
                        <span class="text-2xl font-black tracking-tight text-white block">SIMA <span class="text-[#f2ba0d]">2026</span></span>
                        <span class="text-xs uppercase tracking-widest text-white/70 font-semibold block">Salon de la Musique d'Abidjan</span>
                    </div>
                </div>
                
                <p class="text-white/75 text-sm leading-relaxed max-w-sm pt-2">
                    La plateforme panafricaine de référence pour structurer, financer, promouvoir et exporter la création musicale du continent vers le monde entier.
                </p>

                <div class="pt-2 text-xs text-white/70 space-y-1">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#f2ba0d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Cocody Angré, 8e Tranche, Abidjan — Côte d'Ivoire</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-[#f2ba0d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>contact@simaonline.net</span>
                    </div>
                </div>
            </div>

            <!-- Colonne 3 : Le Salon -->
            <div>
                <h4 class="text-xs uppercase font-black tracking-widest text-[#f2ba0d] mb-4">
                    Le Salon
                </h4>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('home') }}#le-salon" class="hover:text-white transition-colors">Vision & Piliers</a></li>
                    <li><a href="{{ route('programme') }}" class="hover:text-white transition-colors">Programme 2026</a></li>
                    <li><a href="{{ route('speakers') }}" class="hover:text-white transition-colors">Speakers & Experts</a></li>
                    <li><a href="{{ route('home') }}#partenaires" class="hover:text-white transition-colors">Partenaires officiels</a></li>
                    <li><a href="{{ route('home') }}#retrospective" class="hover:text-white transition-colors">Édition précédente</a></li>
                </ul>
            </div>

            <!-- Colonne 4 : Formations & Pôles -->
            <div>
                <h4 class="text-xs uppercase font-black tracking-widest text-[#f2ba0d] mb-4">
                    Pôles & Formations
                </h4>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('formations') }}" class="hover:text-white transition-colors">BOOST by SIMA</a></li>
                    <li><a href="{{ route('home') }}#entites" class="hover:text-white transition-colors">SIMA Expo B2B</a></li>
                    <li><a href="{{ route('home') }}#entites" class="hover:text-white transition-colors">SIMA Live Showcases</a></li>
                    <li><a href="{{ route('home') }}#entites" class="hover:text-white transition-colors">SIMA Pro Lounge</a></li>
                    <li><a href="{{ route('inscription') }}" class="hover:text-white transition-colors">Devenir Exposant</a></li>
                </ul>
            </div>

            <!-- Colonne 5 : Inscriptions & Espace -->
            <div>
                <h4 class="text-xs uppercase font-black tracking-widest text-[#f2ba0d] mb-4">
                    Espace Participant
                </h4>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('inscription') }}" class="text-[#f2ba0d] font-bold hover:underline">S'inscrire au salon</a></li>
                    <li><a href="{{ route('reservations') }}" class="hover:text-white transition-colors">Consulter mon pass</a></li>
                    <li><a href="{{ route('identifiant.perdu') }}" class="hover:text-white transition-colors">Identifiant perdu ?</a></li>
                    <li><a href="{{ route('confidentialite') }}" class="hover:text-white transition-colors">Confidentialité & RGPD</a></li>
                </ul>
            </div>
        </div>

        <!-- Bas de Footer : Copyright & Réseaux Sociaux -->
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-white/60 gap-4">
            <div>
                &copy; {{ date('Y') }} SIMA — Salon International de la Musique d'Abidjan. Tous droits réservés.
            </div>

            <!-- Réseaux Sociaux -->
            <div class="flex items-center space-x-4">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/10 hover:bg-[#f2ba0d] hover:text-[#01396b] transition-all" aria-label="Facebook">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/10 hover:bg-[#f2ba0d] hover:text-[#01396b] transition-all" aria-label="Twitter / X">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/10 hover:bg-[#f2ba0d] hover:text-[#01396b] transition-all" aria-label="Instagram">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="p-2 rounded-full bg-white/10 hover:bg-[#f2ba0d] hover:text-[#01396b] transition-all" aria-label="LinkedIn">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
            </div>
        </div>
    </div>
</footer>
