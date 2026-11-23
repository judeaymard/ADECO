@extends('layouts.app')

@section('title', 'SIMA 2026 — Salon International de la Musique d\'Abidjan | 23-25 Avril 2026')
@section('meta_description', 'Participez à la plus grande plateforme des industries créatives et musicales d\'Afrique. Marché professionnel B2B, masterclasses BOOST, panels de haut niveau et showcases.')

@section('content')

    <!-- =========================================================================
         1. HERO SECTION & COMPTE À REBOURS ÉVÉNEMENTIEL
         ========================================================================= -->
    <section class="relative bg-gradient-to-b from-[#01396b] via-[#014e93] to-[#01396b] text-white pt-16 pb-24 md:pt-24 md:pb-32 overflow-hidden">
        
        <!-- Motifs décoratifs d'arrière-plan (Ondes sonores & cercles solaires) -->
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#f2ba0d 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-[#f2ba0d]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-[#014e93]/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 relative z-10">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Colonne Gauche : Titres & CTA (7 colonnes) -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    
                    <!-- Eyebrow Badge -->
                    <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full bg-[#f2ba0d] text-[#01396b] font-black text-xs uppercase tracking-wider shadow-[3px_3px_0px_#ffffff]">
                        <span class="w-2 h-2 rounded-full bg-[#01396b] animate-ping"></span>
                        <span>ÉDITION 2026 • ABIDJAN, CÔTE D'IVOIRE</span>
                    </div>

                    <!-- Date & Lieu Clés -->
                    <div class="text-[#f8f5ed]/90 text-sm md:text-base font-semibold tracking-wide flex items-center justify-center lg:justify-start space-x-2">
                        <svg class="w-5 h-5 text-[#f2ba0d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Du 23 au 25 Avril 2026 • Sofitel Hôtel Ivoire</span>
                    </div>

                    <!-- Titre Monumental H1 -->
                    <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[4rem] font-black tracking-tight leading-[1.02] text-white">
                        LE CARREFOUR STRATÉGIQUE DES <span class="text-[#f2ba0d] underline decoration-[#f2ba0d]/40 decoration-4 underline-offset-8">INDUSTRIES MUSICALES</span> AFRICAINES
                    </h1>

                    <!-- Paragraphe d'Accroche -->
                    <p class="text-white/80 text-base md:text-lg max-w-xl mx-auto lg:mx-0 font-normal leading-relaxed">
                        Le SIMA réunit plus de 5 000 professionnels, labels, investisseurs et artistes venus de 25 pays pour structurer, financer et propulser la musique africaine à l'international.
                    </p>

                    <!-- Boutons d'Action (CTA) -->
                    <div class="pt-4 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="{{ route('inscription') }}" class="w-full sm:w-auto sima-btn-yellow !py-4 !px-8 text-sm md:text-base">
                            <span>RÉSERVER MON PASS</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        <a href="{{ route('programme') }}" class="w-full sm:w-auto sima-btn-outline !py-4 !px-7 text-sm md:text-base">
                            <span>VOIR LE PROGRAMME</span>
                        </a>
                    </div>
                </div>

                <!-- Colonne Droite : Compte à Rebours & Cartouche Événementiel (5 colonnes) -->
                <div class="lg:col-span-5" x-data="simaCountdown('2026-04-23T09:00:00')">
                    <div class="bg-white/10 backdrop-blur-xl border-2 border-white/20 rounded-3xl p-6 sm:p-8 shadow-[10px_10px_0px_#f2ba0d] relative overflow-hidden">
                        
                        <div class="flex items-center justify-between pb-4 border-b border-white/15 mb-6">
                            <span class="text-xs uppercase font-extrabold tracking-widest text-[#f2ba0d]">
                                Compte à Rebours Officiel
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-[10px] font-bold uppercase tracking-wider">
                                Billetterie Ouverte
                            </span>
                        </div>

                        <!-- Grille du Compte à Rebours (4 Blocs) -->
                        <div class="grid grid-cols-4 gap-2 sm:gap-3 text-center">
                            
                            <!-- Jours -->
                            <div class="bg-[#01396b]/80 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="days">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#f2ba0d] mt-1">Jours</span>
                            </div>

                            <!-- Heures -->
                            <div class="bg-[#01396b]/80 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="hours">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#f2ba0d] mt-1">Heures</span>
                            </div>

                            <!-- Minutes -->
                            <div class="bg-[#01396b]/80 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="minutes">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#f2ba0d] mt-1">Minutes</span>
                            </div>

                            <!-- Secondes -->
                            <div class="bg-[#01396b]/80 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-[#f2ba0d] font-mono tracking-tight" x-text="seconds">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-white mt-1">Secondes</span>
                            </div>
                        </div>

                        <!-- Info Supplémentaire Cartouche -->
                        <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-white/80">
                            <div>
                                <span class="block font-bold text-white">Lieu :</span>
                                <span class="text-white/70">Sofitel Hôtel Ivoire, Abidjan</span>
                            </div>
                            <a href="{{ route('inscription') }}" class="font-bold text-[#f2ba0d] hover:underline">
                                Réserver mon pass &rarr;
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- =========================================================================
         2. SECTION LE SALON & LES 3 PILIERS MAJEURS
         ========================================================================= -->
    <section id="le-salon" class="py-20 md:py-28 bg-[#f8f5ed] border-b border-[#d9e0e6]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <!-- En-tête de section avec alignement éditorial -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-16">
                <div class="lg:col-span-7 space-y-3">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#edf4fa] px-3 py-1 rounded-full border border-[#014e93]/15">
                        L'ÉVÉNEMENT EN DÉTAIL
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight leading-tight">
                        Trois piliers pour propulser l'écosystème musical
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-[#5f6d7c] text-base leading-relaxed">
                        Le SIMA a été conçu comme un catalyseur global : un marché pour faire du business, des conférences pour anticiper les mutations et une académie de formation pour qualifier les talents.
                    </p>
                </div>
            </div>

            <!-- Grille des 3 Piliers (Cartes Blanches avec Effet Signature) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($pillars as $pillar)
                    <div class="sima-card p-8 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <span class="w-12 h-12 rounded-2xl bg-[#edf4fa] border border-[#014e93]/15 flex items-center justify-center font-black text-lg text-[#014e93] group-hover:bg-[#f2ba0d] group-hover:text-[#01396b] transition-colors duration-300">
                                    {{ $pillar['id'] }}
                                </span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#5f6d7c] bg-[#f8f5ed] px-2.5 py-1 rounded-full">
                                    Pilier SIMA
                                </span>
                            </div>

                            <h3 class="text-2xl font-black text-[#01396b] mb-4 group-hover:text-[#014e93] transition-colors">
                                {{ $pillar['title'] }}
                            </h3>

                            <p class="text-[#5f6d7c] text-sm leading-relaxed mb-6">
                                {{ $pillar['description'] }}
                            </p>
                        </div>

                        <div class="pt-6 border-t border-[#d9e0e6]">
                            <a href="{{ $pillar['link'] }}" class="inline-flex items-center font-bold text-sm text-[#014e93] group-hover:text-[#01396b] transition-colors">
                                <span>{{ $pillar['link_text'] }}</span>
                                <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         3. SECTION PROGRAMME 2026 (AVEC ONGLETS PAR JOUR INTERACTIFS)
         ========================================================================= -->
    <section id="programme" class="py-20 md:py-28 bg-white border-b border-[#d9e0e6]" x-data="{ activeDay: 'jeudi' }">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="text-center max-w-2xl mx-auto mb-12 space-y-3">
                <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#edf4fa] px-3 py-1 rounded-full border border-[#014e93]/15">
                    AGENDA OFFICIEL
                </span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight">
                    Programme des 3 Jours
                </h2>
                <p class="text-[#5f6d7c] text-base">
                    Découvrez le déroulé prévisionnel des tables rondes, ateliers de formation BOOST et showcases scéniques.
                </p>
            </div>

            <!-- Boutons de filtrage par jour (Tabs) -->
            <div class="flex flex-wrap items-center justify-center gap-3 mb-12">
                <button type="button" 
                        @click="activeDay = 'jeudi'"
                        :class="activeDay === 'jeudi' ? 'bg-[#014e93] text-white border-[#f2ba0d] shadow-[4px_4px_0px_#f2ba0d]' : 'bg-[#f8f5ed] text-[#01396b] border-[#d9e0e6] hover:bg-white'"
                        class="px-6 py-3 rounded-full font-black text-sm uppercase tracking-wide border-2 transition-all duration-200">
                    Jeudi 23 Avril 2026
                </button>
                <button type="button" 
                        @click="activeDay = 'vendredi'"
                        :class="activeDay === 'vendredi' ? 'bg-[#014e93] text-white border-[#f2ba0d] shadow-[4px_4px_0px_#f2ba0d]' : 'bg-[#f8f5ed] text-[#01396b] border-[#d9e0e6] hover:bg-white'"
                        class="px-6 py-3 rounded-full font-black text-sm uppercase tracking-wide border-2 transition-all duration-200">
                    Vendredi 24 Avril 2026
                </button>
                <button type="button" 
                        @click="activeDay = 'samedi'"
                        :class="activeDay === 'samedi' ? 'bg-[#014e93] text-white border-[#f2ba0d] shadow-[4px_4px_0px_#f2ba0d]' : 'bg-[#f8f5ed] text-[#01396b] border-[#d9e0e6] hover:bg-white'"
                        class="px-6 py-3 rounded-full font-black text-sm uppercase tracking-wide border-2 transition-all duration-200">
                    Samedi 25 Avril 2026
                </button>
            </div>

            <!-- Conteneurs de Sessions selon le jour actif -->
            @foreach($scheduleDays as $key => $day)
                <div x-show="activeDay === '{{ $key }}'" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-4">
                    
                    @foreach($day['sessions'] as $session)
                        <div class="bg-[#f8f5ed] border border-[#d9e0e6] rounded-2xl p-6 transition-all duration-200 hover:border-[#f2ba0d] hover:bg-white hover:shadow-[5px_5px_0px_#f2ba0d] flex flex-col md:flex-row md:items-center justify-between gap-6">
                            
                            <!-- Heure & Salle -->
                            <div class="flex-shrink-0 md:w-56 space-y-1">
                                <div class="text-lg font-black text-[#014e93] font-mono">
                                    {{ $session['time'] }}
                                </div>
                                <div class="inline-flex items-center text-xs font-bold text-[#5f6d7c] bg-white px-2.5 py-0.5 rounded-md border border-[#d9e0e6]">
                                    <svg class="w-3.5 h-3.5 mr-1 text-[#f2ba0d]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    {{ $session['room'] }}
                                </div>
                            </div>

                            <!-- Titre & Intervenants -->
                            <div class="flex-grow space-y-2">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-[#01396b] text-white">
                                    {{ $session['tag'] }}
                                </span>
                                <h4 class="text-lg sm:text-xl font-black text-[#01396b]">
                                    {{ $session['title'] }}
                                </h4>
                                <p class="text-xs text-[#5f6d7c] flex items-center space-x-1">
                                    <span class="font-bold text-[#014e93]">Intervenants :</span>
                                    <span>{{ $session['speakers'] }}</span>
                                </p>
                            </div>

                            <!-- Action -->
                            <div class="flex-shrink-0">
                                <a href="{{ route('inscription') }}" class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-[#014e93] bg-white border border-[#014e93] px-4 py-2 rounded-full hover:bg-[#014e93] hover:text-white transition-colors">
                                    Réserver
                                </a>
                            </div>

                        </div>
                    @endforeach

                </div>
            @endforeach

            <!-- Bouton vers le Programme Intégral -->
            <div class="mt-12 text-center">
                <a href="{{ route('programme') }}" class="sima-btn-primary">
                    <span>CONSULTER TOUT LE PROGRAMME DÉTAILLÉ</span>
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

        </div>
    </section>

    <!-- =========================================================================
         4. SECTION SPEAKERS & EXPERTS INTERNATIONAUX
         ========================================================================= -->
    <section id="speakers" class="py-20 md:py-28 bg-[#f8f5ed] border-b border-[#d9e0e6]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div class="max-w-2xl space-y-3">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#edf4fa] px-3 py-1 rounded-full border border-[#014e93]/15">
                        VOIX D'INFLUENCE
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight">
                        Speakers & Intervenants
                    </h2>
                    <p class="text-[#5f6d7c] text-base">
                        Plus de 60 leaders, directeurs de labels, entrepreneurs technologiques et créateurs de renom partageront leur expertise à Abidjan.
                    </p>
                </div>

                <a href="{{ route('speakers') }}" class="sima-btn-outline !text-[#01396b] !border-[#01396b] hover:!bg-[#01396b] hover:!text-white whitespace-nowrap self-start md:self-auto">
                    Voir tous les speakers
                </a>
            </div>

            <!-- Grille 4 colonnes de Speakers -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($speakers as $speaker)
                    <div class="sima-card overflow-hidden group">
                        
                        <!-- Portrait Photo -->
                        <div class="aspect-[4/4] overflow-hidden bg-[#01396b] relative">
                            <img src="{{ $speaker['avatar'] }}" 
                                 alt="{{ $speaker['name'] }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover grayscale contrast-125 group-hover:grayscale-0 group-hover:scale-105 transition-all duration-500 ease-out">
                            
                            <!-- Badge Pays -->
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-md px-2.5 py-1 rounded-full text-xs font-bold text-[#01396b] shadow-sm flex items-center space-x-1.5 border border-white/50">
                                <span>{{ $speaker['flag'] }}</span>
                                <span>{{ $speaker['country'] }}</span>
                            </div>
                        </div>

                        <!-- Informations Speaker -->
                        <div class="p-5 space-y-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#014e93] bg-[#edf4fa] px-2 py-0.5 rounded">
                                {{ $speaker['topic'] }}
                            </span>
                            <h4 class="text-lg font-black text-[#01396b] group-hover:text-[#014e93] transition-colors leading-snug">
                                {{ $speaker['name'] }}
                            </h4>
                            <p class="text-xs text-[#5f6d7c] line-clamp-2">
                                {{ $speaker['role'] }}
                            </p>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         5. SECTION 4 PÔLES & CHIFFRES CLÉS D'IMPACT
         ========================================================================= -->
    <section id="entites" class="py-20 md:py-28 bg-[#01396b] text-white relative overflow-hidden">
        
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 relative z-10">
            
            <!-- Statistiques / Chiffres Clés -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 pb-20 border-b border-white/10 text-center">
                @foreach($stats as $stat)
                    <div class="p-6 bg-white/5 rounded-3xl border border-white/10 shadow-[6px_6px_0px_#f2ba0d]">
                        <div class="text-4xl sm:text-5xl font-black text-[#f2ba0d] font-mono tracking-tight mb-2">
                            {{ $stat['value'] }}
                        </div>
                        <div class="text-xs sm:text-sm uppercase font-bold tracking-wider text-white/80">
                            {{ $stat['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Les 4 Pôles SIMA -->
            <div class="pt-20">
                <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#f2ba0d] bg-white/10 px-3 py-1 rounded-full border border-white/15">
                        ÉCOSYSTÈME
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight">
                        Quatre entités, une seule communauté
                    </h2>
                    <p class="text-white/80 text-base">
                        Chaque facette du salon répond aux besoins spécifiques des acteurs du secteur musical africain.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($entities as $entity)
                        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/15 hover:border-[#f2ba0d] transition-all duration-300 space-y-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-[#f2ba0d] text-[#01396b]">
                                {{ $entity['badge'] }}
                            </span>
                            <h3 class="text-2xl font-black text-white">
                                {{ $entity['name'] }}
                            </h3>
                            <p class="text-white/75 text-sm leading-relaxed">
                                {{ $entity['desc'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <!-- =========================================================================
         6. SECTION PARTENAIRES & SPONSORS
         ========================================================================= -->
    <section id="partenaires" class="py-20 bg-white border-b border-[#d9e0e6]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 text-center">
            
            <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#edf4fa] px-3 py-1 rounded-full border border-[#014e93]/15 mb-3">
                SOUTIENS INSTITUTIONNELS & PRIVÉS
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-[#01396b] tracking-tight mb-12">
                Ils accompagnent le SIMA 2026
            </h2>

            <!-- Grille de Partenaires Monochromes / Vectoriels -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 items-center">
                <div class="p-6 rounded-2xl bg-[#f8f5ed] border border-[#d9e0e6] font-black text-[#014e93] text-sm tracking-wider">
                    MINISTÈRE CULTURE
                </div>
                <div class="p-6 rounded-2xl bg-[#f8f5ed] border border-[#d9e0e6] font-black text-[#014e93] text-sm tracking-wider">
                    BURIDA
                </div>
                <div class="p-6 rounded-2xl bg-[#f8f5ed] border border-[#d9e0e6] font-black text-[#014e93] text-sm tracking-wider">
                    UNIVERSAL AFRICA
                </div>
                <div class="p-6 rounded-2xl bg-[#f8f5ed] border border-[#d9e0e6] font-black text-[#014e93] text-sm tracking-wider">
                    SONY MUSIC
                </div>
                <div class="p-6 rounded-2xl bg-[#f8f5ed] border border-[#d9e0e6] font-black text-[#014e93] text-sm tracking-wider">
                    SPOTIFY AFRICA
                </div>
                <div class="p-6 rounded-2xl bg-[#f8f5ed] border border-[#d9e0e6] font-black text-[#014e93] text-sm tracking-wider">
                    RFI / FRANCE 24
                </div>
            </div>

        </div>
    </section>

@endsection
