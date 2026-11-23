@extends('layouts.app')

@section('title', 'SIMA 2026 — Salon International de la Musique | 12 et 13 novembre 2026')
@section('meta_description', 'Musique Africaine : De la scène au pouvoir d’influence. Artistes, producteurs, labels et institutions se réunissent au Sofitel Cotonou.')

@section('content')

    <!-- =========================================================================
         1. HERO SECTION & COMPTE À REBOURS (EXACTE AU SITE OFFICIEL)
         ========================================================================= -->
    <section class="relative bg-gradient-to-b from-[#01396b] via-[#014e93] to-[#01396b] text-white pt-16 pb-24 md:pt-24 md:pb-32 overflow-hidden">
        
        <!-- Motifs décoratifs d'arrière-plan -->
        <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-[#0284c7]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-[#014e93]/40 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 relative z-10">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Colonne Gauche : Titre exact & Accroche (7 colonnes) -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    
                    <!-- Eyebrow Officiel -->
                    <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-white font-bold text-xs uppercase tracking-wider border border-white/20 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#38bdf8] animate-ping"></span>
                        <span>12 et 13 novembre 2026 · Sofitel Cotonou, Bénin</span>
                    </div>

                    <!-- Titre Monumental H1 Exact -->
                    <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[3.9rem] font-black tracking-tight leading-[1.05] text-white">
                        Musique Africaine :<br/>
                        <span class="text-[#38bdf8] underline decoration-[#38bdf8]/40 decoration-4 underline-offset-8">De la scène au pouvoir</span> d’influence.
                    </h1>

                    <!-- Paragraphe d'Accroche Exact -->
                    <p class="text-white/85 text-base md:text-lg max-w-xl mx-auto lg:mx-0 font-normal leading-relaxed">
                        Artistes, producteurs, labels et institutions se réunissent autour des droits d’auteur, de l’édition musicale, de la distribution et des labels.
                    </p>

                    <!-- Ligne de Boutons Exacte -->
                    <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <a href="{{ route('inscription') }}" class="sima-btn-secondary !py-3.5 !px-7 text-sm md:text-base">
                            <span>Inscription</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        <a href="#programme" class="sima-btn-outline !py-3.5 !px-6 text-sm md:text-base">
                            <span>Voir le programme</span>
                        </a>
                        <a href="{{ route('reservations') }}" class="sima-btn-outline !py-3.5 !px-6 text-sm md:text-base">
                            <span>Réservations</span>
                        </a>
                    </div>
                </div>

                <!-- Colonne Droite : Compte à Rebours (5 colonnes) -->
                <div class="lg:col-span-5" x-data="simaCountdown('2026-11-12T09:00:00')">
                    <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
                        
                        <div class="flex items-center justify-between pb-4 border-b border-white/15 mb-6">
                            <span class="text-xs uppercase font-extrabold tracking-widest text-[#38bdf8]">
                                Compte à rebours avant le salon
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-[10px] font-bold uppercase tracking-wider">
                                En Direct
                            </span>
                        </div>

                        <!-- Grille du Compte à Rebours -->
                        <div class="grid grid-cols-4 gap-2 sm:gap-3 text-center">
                            
                            <!-- Jours -->
                            <div class="bg-[#01396b]/90 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="days">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#38bdf8] mt-1">Jours</span>
                            </div>

                            <!-- Heures -->
                            <div class="bg-[#01396b]/90 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="hours">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#38bdf8] mt-1">Heures</span>
                            </div>

                            <!-- Minutes -->
                            <div class="bg-[#01396b]/90 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="minutes">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#38bdf8] mt-1">Minutes</span>
                            </div>

                            <!-- Secondes -->
                            <div class="bg-[#01396b]/90 border border-white/15 rounded-2xl p-3 sm:p-4 shadow-inner">
                                <span class="block text-2xl sm:text-3xl md:text-4xl font-black text-white font-mono tracking-tight" x-text="seconds">00</span>
                                <span class="block text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-300 mt-1">Secondes</span>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-white/80">
                            <div>
                                <span class="block font-bold text-white">Lieu :</span>
                                <span class="text-white/70">Sofitel Cotonou, Bénin</span>
                            </div>
                            <a href="{{ route('inscription') }}" class="font-bold text-[#38bdf8] hover:underline">
                                Inscription en ligne &rarr;
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- =========================================================================
         2. SECTION LE SIMA : CONNECTER, ACCÉLÉRER, TRANSFORMER
         ========================================================================= -->
    <section id="apropos" class="py-20 md:py-28 bg-[#f8fafc] border-b border-[#e2e8f0]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end mb-16">
                <div class="lg:col-span-7 space-y-3">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#f0f7ff] px-3.5 py-1.5 rounded-full border border-[#014e93]/20">
                        Le SIMA
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight leading-tight">
                        Un continent. Une vision.<br/>Une industrie musicale.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-[#64748b] text-base leading-relaxed">
                        Le SIMA est une plateforme panafricaine dédiée à la structuration, à la promotion et au développement de l’écosystème musical africain.
                    </p>
                </div>
            </div>

            <!-- Grille des 3 Piliers Officiels (Connecter, Accélérer, Transformer) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($pillars as $pillar)
                    <div class="sima-card p-8 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <span class="w-12 h-12 rounded-2xl bg-[#f0f7ff] border border-[#014e93]/20 flex items-center justify-center font-black text-lg text-[#014e93] group-hover:bg-[#014e93] group-hover:text-white transition-colors duration-300">
                                    {{ $pillar['id'] }}
                                </span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#64748b] bg-slate-100 px-2.5 py-1 rounded-full">
                                    SIMA 2026
                                </span>
                            </div>

                            <h3 class="text-2xl font-black text-[#01396b] mb-4 group-hover:text-[#014e93] transition-colors">
                                {{ $pillar['title'] }}
                            </h3>

                            <p class="text-[#64748b] text-sm leading-relaxed mb-6">
                                {{ $pillar['description'] }}
                            </p>
                        </div>

                        <div class="pt-6 border-t border-[#e2e8f0]">
                            <a href="{{ $pillar['link'] }}" class="inline-flex items-center font-bold text-sm text-[#014e93] hover:text-[#01396b] transition-colors">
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
         3. SECTION PROGRAMME 2026 (LE PROGRAMME DEUX JOURS)
         ========================================================================= -->
    <section id="programme" class="py-20 md:py-28 bg-white border-b border-[#e2e8f0]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="bg-gradient-to-r from-[#01396b] to-[#014e93] rounded-3xl p-8 md:p-14 text-white shadow-xl flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="max-w-2xl space-y-4">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#38bdf8] bg-white/10 px-3.5 py-1.5 rounded-full border border-white/20">
                        Le programme 2026
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight leading-tight">
                        Deux jours de conférences, rencontres et opportunités.
                    </h2>
                    <p class="text-white/80 text-base leading-relaxed">
                        Panels, masterclass, spotlights, rencontres B2B et temps de networking avec les leaders de l'industrie musicale africaine et internationale.
                    </p>
                </div>

                <div class="flex-shrink-0">
                    <a href="{{ route('programme') }}" class="sima-btn-secondary !py-4 !px-8 text-base shadow-lg">
                        <span>Voir le programme complet</span>
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- =========================================================================
         4. SECTION NOS SPEAKERS (AVEC LES VRAIS PORTRAITS IMAGEKIT)
         ========================================================================= -->
    <section id="speakers" class="py-20 md:py-28 bg-[#f8fafc] border-b border-[#e2e8f0]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div class="max-w-2xl space-y-3">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#f0f7ff] px-3.5 py-1.5 rounded-full border border-[#014e93]/20">
                        Intervenants
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight">
                        Nos speakers
                    </h2>
                    <p class="text-[#64748b] text-base">
                        Artistes, juristes, producteurs et managers partagent leur expertise sur la scène du SIMA.
                    </p>
                </div>

                <a href="{{ route('speakers') }}" class="sima-btn-outline !text-[#01396b] !border-[#01396b] hover:!bg-[#01396b] hover:!text-white whitespace-nowrap self-start md:self-auto">
                    Voir tous les speakers
                </a>
            </div>

            <!-- Grille des 8 Speakers Officiels -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($speakers as $speaker)
                    <div class="sima-card overflow-hidden group bg-white flex flex-col justify-between">
                        
                        <!-- Portrait Photo Officiel ImageKit -->
                        <div>
                            <div class="aspect-[4/4] overflow-hidden bg-slate-900 relative">
                                <img src="{{ $speaker['avatar'] }}" 
                                     alt="Portrait de {{ $speaker['name'] }}" 
                                     loading="lazy"
                                     class="w-full h-full object-cover object-top grayscale contrast-110 group-hover:grayscale-0 group-hover:scale-105 transition-all duration-500 ease-out">
                                
                                <span class="absolute top-3 right-3 bg-white/95 backdrop-blur px-2.5 py-1 rounded-full text-xs font-black text-[#01396b] shadow-sm">
                                    {{ $speaker['id'] }}
                                </span>
                            </div>

                            <div class="p-5 space-y-1.5">
                                <h3 class="text-lg font-black text-[#01396b] group-hover:text-[#014e93] transition-colors leading-snug">
                                    {{ $speaker['name'] }}
                                </h3>
                                <p class="text-xs text-[#64748b] line-clamp-3 leading-relaxed">
                                    {{ $speaker['role'] }}
                                </p>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         5. SECTION IMPACT : UN IMPACT QUI TRAVERSE LE CONTINENT
         ========================================================================= -->
    <section class="py-20 md:py-28 bg-[#01396b] text-white relative overflow-hidden">
        
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 relative z-10">
            
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="inline-block text-xs font-black uppercase tracking-widest text-[#38bdf8] bg-white/10 px-3.5 py-1.5 rounded-full border border-white/20">
                    Chiffres Clés
                </span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight">
                    Un impact qui traverse le continent
                </h2>
                <p class="text-white/80 text-base">
                    Des milliers d’acteurs réunis, connectés et engagés pour faire avancer l’industrie musicale africaine.
                </p>
            </div>

            <!-- Grille des 4 Stats Officielles -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                @foreach($stats as $stat)
                    <div class="p-6 bg-white/5 rounded-3xl border border-white/10 shadow-lg hover:border-white/30 transition-all">
                        <div class="text-4xl sm:text-5xl font-black text-[#38bdf8] font-mono tracking-tight mb-2">
                            {{ $stat['value'] }}
                        </div>
                        <div class="text-xs sm:text-sm uppercase font-bold tracking-wider text-white/85">
                            {{ $stat['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         6. SECTION QUATRE ENTITÉS, UNE SEULE COMMUNAUTÉ
         ========================================================================= -->
    <section id="entites" class="py-20 md:py-28 bg-white border-b border-[#e2e8f0]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#f0f7ff] px-3.5 py-1.5 rounded-full border border-[#014e93]/20">
                    Écosystème
                </span>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight">
                    Quatre entités,<br/>une seule communauté
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($entities as $entity)
                    <div class="sima-card p-6 flex flex-col justify-between group">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="w-10 h-10 rounded-xl bg-[#f0f7ff] text-[#014e93] flex items-center justify-center font-black text-sm group-hover:bg-[#014e93] group-hover:text-white transition-colors">
                                    {{ $entity['id'] }}
                                </span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#64748b] bg-slate-100 px-2 py-0.5 rounded-full">
                                    {{ $entity['badge'] }}
                                </span>
                            </div>

                            <h3 class="text-xl font-black text-[#01396b] group-hover:text-[#014e93] transition-colors">
                                {{ $entity['name'] }}
                            </h3>

                            <p class="text-sm text-[#64748b] leading-relaxed">
                                {{ $entity['desc'] }}
                            </p>
                        </div>

                        <div class="pt-6 border-t border-[#e2e8f0] mt-6 flex justify-end">
                            <a href="{{ route('inscription') }}" class="w-9 h-9 rounded-full bg-[#f0f7ff] text-[#014e93] flex items-center justify-center group-hover:bg-[#014e93] group-hover:text-white transition-colors">
                                &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         7. SECTION ILS SOUTIENNENT LE SIMA (PARTENAIRES OFFICIELS)
         ========================================================================= -->
    <section id="partenaires" class="py-20 md:py-28 bg-[#f8fafc] border-b border-[#e2e8f0]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 text-center">
            
            <div class="max-w-2xl mx-auto mb-12 space-y-3">
                <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#f0f7ff] px-3.5 py-1.5 rounded-full border border-[#014e93]/20">
                    Un écosystème engagé
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#01396b] tracking-tight">
                    Ils soutiennent le SIMA
                </h2>
            </div>

            <!-- Grille de Logos Partenaires Réels ImageKit -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 items-center">
                @foreach($partners as $partner)
                    <div class="p-6 bg-white rounded-2xl border border-[#e2e8f0] shadow-sm hover:shadow-md transition-shadow flex items-center justify-center h-28">
                        <img src="{{ $partner['logo'] }}" 
                             alt="{{ $partner['name'] }}" 
                             loading="lazy" 
                             class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all duration-300">
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- =========================================================================
         8. SECTION ÉDITIONS PRÉCÉDENTES & GALERIE TÉMOIN
         ========================================================================= -->
    <section id="retrospective" class="py-20 md:py-28 bg-white border-b border-[#e2e8f0]"
             x-data="{ 
                lightboxOpen: false, 
                activeImg: '', 
                activeTitle: '',
                openLightbox(img, title) {
                    this.activeImg = img;
                    this.activeTitle = title;
                    this.lightboxOpen = true;
                }
             }">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div class="max-w-2xl space-y-3">
                    <span class="inline-block text-xs font-black uppercase tracking-widest text-[#014e93] bg-[#f0f7ff] px-3.5 py-1.5 rounded-full border border-[#014e93]/20">
                        Archives
                    </span>
                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-[#01396b] tracking-tight">
                        Éditions précédentes
                    </h2>
                    <p class="text-[#64748b] text-base">
                        Revivez les temps forts du SIMA.
                    </p>
                </div>
            </div>

            <!-- Clichés & Rétrospective -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="sima-card overflow-hidden group cursor-pointer"
                     @click="openLightbox('/screenshots/step_21_shot_4.png', 'Panel professionnel & Showcases')">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-900 relative">
                        <img src="/screenshots/step_21_shot_4.png" alt="Panel professionnel" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5">
                        <h4 class="font-black text-[#01396b] text-base">Panel professionnel</h4>
                        <p class="text-xs text-[#64748b] mt-1">Édition 2025 · Débats et échanges B2B.</p>
                    </div>
                </div>

                <div class="sima-card overflow-hidden group cursor-pointer"
                     @click="openLightbox('/screenshots/step_15_shot_9.png', 'Plateau d\'Intervenants Internationaux')">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-900 relative">
                        <img src="/screenshots/step_15_shot_9.png" alt="Speakers" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5">
                        <h4 class="font-black text-[#01396b] text-base">Rencontres d’experts</h4>
                        <p class="text-xs text-[#64748b] mt-1">Prises de parole et plénières stratégiques.</p>
                    </div>
                </div>

                <div class="sima-card overflow-hidden group cursor-pointer"
                     @click="openLightbox('/screenshots/step_19_shot_6.png', 'Écosystème & Partenariats')">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-900 relative">
                        <img src="/screenshots/step_19_shot_6.png" alt="Écosystème" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5">
                        <h4 class="font-black text-[#01396b] text-base">Communauté panafricaine</h4>
                        <p class="text-xs text-[#64748b] mt-1">Networking et développement d’affaires.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Modale Lightbox -->
        <div x-show="lightboxOpen" 
             x-cloak
             class="fixed inset-0 z-[110] bg-[#01396b]/95 backdrop-blur-md flex items-center justify-center p-4"
             @keydown.escape.window="lightboxOpen = false">
            <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl" @click.away="lightboxOpen = false">
                <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                    <span class="font-bold text-[#01396b]" x-text="activeTitle"></span>
                    <button type="button" @click="lightboxOpen = false" class="text-2xl font-bold text-slate-500 hover:text-black">&times;</button>
                </div>
                <div class="p-2 bg-slate-900">
                    <img :src="activeImg" :alt="activeTitle" class="max-h-[70vh] mx-auto object-contain">
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================================
         9. BANNIÈRE NEWSLETTER : REJOIGNEZ LA COMMUNAUTÉ SIMA
         ========================================================================= -->
    <section class="py-16 md:py-24 bg-[#f8fafc]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            <div class="bg-gradient-to-r from-[#014e93] to-[#01396b] rounded-3xl p-8 md:p-14 text-white shadow-xl flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="max-w-xl space-y-3">
                    <span class="inline-block px-3 py-1 bg-white/10 text-white text-xs font-bold uppercase tracking-wider rounded-full border border-white/20">
                        Newsletter
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
                        Rejoignez la communauté SIMA
                    </h2>
                    <p class="text-white/80 text-sm md:text-base">
                        Recevez les actualités, annonces de programmation et informations exclusives directement dans votre boîte mail.
                    </p>
                </div>

                <form action="{{ route('home') }}" method="GET" class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">
                    <input type="email" 
                           placeholder="Votre adresse email" 
                           required
                           class="px-5 py-3.5 rounded-full bg-white text-[#01396b] font-medium text-sm placeholder:text-[#64748b] focus:outline-none focus:ring-4 focus:ring-white/50 w-full sm:w-80 shadow-inner">
                    <button type="submit" class="sima-btn-secondary !py-3.5 !px-8 whitespace-nowrap justify-center shadow-md">
                        S’inscrire
                    </button>
                </form>
            </div>
        </div>
    </section>

@endsection
