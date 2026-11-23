@extends('layouts.app')

@section('title', 'Speakers & Intervenants — SIMA 2026 | Abidjan')
@section('meta_description', 'Découvrez les conférenciers, producteurs, directeurs de labels et artistes qui interviendront au SIMA 2026 à Abidjan.')

@section('content')

    <!-- En-tête Speakers -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-16 md:py-24 border-b-4 border-[#014e93]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            <div class="max-w-3xl space-y-4">
                <span class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full bg-white/10 text-white font-bold text-xs uppercase tracking-wider border border-white/20 shadow-sm">
                    EXPERTISE INTERNATIONALE
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-black tracking-tight">
                    Speakers & Conférenciers
                </h1>
                <p class="text-white/80 text-base md:text-lg">
                    Rencontrez les décideurs, pionniers et bâtisseurs des industries créatives et musicales africaines et mondiales.
                </p>
            </div>
        </div>
    </section>

    <!-- Mosaïque des Speakers avec Recherche & Filtres -->
    <section class="py-16 md:py-24 bg-[#f8fafc]" x-data="{ search: '', filterCategory: 'all' }">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <!-- Barre de Recherche -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-12 bg-white p-4 rounded-2xl border border-[#e2e8f0] shadow-sm">
                <div class="w-full sm:w-96 relative">
                    <input type="text" 
                           x-model="search" 
                           placeholder="Rechercher un conférencier, un pays..." 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-[#e2e8f0] text-sm focus:outline-none focus:ring-2 focus:ring-[#014e93]">
                    <svg class="w-5 h-5 text-[#64748b] absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>

                <div class="text-xs font-bold text-[#64748b]">
                    Plus de 60 intervenants attendus à Abidjan
                </div>
            </div>

            <!-- Grille 4 colonnes de cartes -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                @php
                $allSpeakers = [
                    ['name' => 'Salif Traoré (A\'Salfo)', 'role' => 'DG Gaou Productions, Commissaire Général FEMUA', 'country' => 'Côte d\'Ivoire', 'flag' => '🇨🇮', 'field' => 'Leadership & Festival', 'img' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'David Monsoh', 'role' => 'Fondateur Obouo Music, Producteur de légendes', 'country' => 'France / CI', 'flag' => '🇨🇮', 'field' => 'Production & Labels', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'Franck-Alcide Kacou', 'role' => 'Directeur Général Universal Music Africa', 'country' => 'Côte d\'Ivoire', 'flag' => '🇨🇮', 'field' => 'Major & Distribution', 'img' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'Paola Audrey Ndengue', 'role' => 'Entrepreneure Médias, Co-fondatrice Fashizblack', 'country' => 'Cameroun', 'flag' => '🇨🇲', 'field' => 'Branding & Média', 'img' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'Efe Omorogbe', 'role' => 'CEO Now Muzik, Manager d\'Artistes', 'country' => 'Nigéria', 'flag' => '🇳🇬', 'field' => 'Management & Afrobeats', 'img' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'Binetou Sylla', 'role' => 'Directrice Générale Syllart Records', 'country' => 'Sénégal', 'flag' => '🇸🇳', 'field' => 'Publishing & Patrimoine', 'img' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'Eric Kouam', 'role' => 'Co-fondateur Empire Company', 'country' => 'Cameroun', 'flag' => '🇨🇲', 'field' => 'Booking & Live', 'img' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=500&auto=format&fit=crop&q=80'],
                    ['name' => 'José Da Silva', 'role' => 'Fondateur Lusafrica, Producteur', 'country' => 'Cap-Vert', 'flag' => '🇨🇻', 'field' => 'Export & World Music', 'img' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=500&auto=format&fit=crop&q=80'],
                ];
                @endphp

                @foreach($allSpeakers as $spk)
                    <div class="sima-card overflow-hidden group bg-white"
                         x-show="search === '' || '{{ strtolower($spk['name']) }}'.includes(search.toLowerCase()) || '{{ strtolower($spk['country']) }}'.includes(search.toLowerCase())">
                        
                        <div class="aspect-square overflow-hidden bg-[#01396b] relative">
                            <img src="{{ $spk['img'] }}" 
                                 alt="{{ $spk['name'] }}" 
                                 loading="lazy"
                                 class="w-full h-full object-cover grayscale contrast-125 group-hover:grayscale-0 group-hover:scale-105 transition-all duration-500">
                            
                            <div class="absolute top-3 right-3 bg-white/95 backdrop-blur px-2.5 py-1 rounded-full text-xs font-bold text-[#01396b] shadow-sm flex items-center space-x-1.5 border border-slate-200">
                                <span>{{ $spk['flag'] }}</span>
                                <span>{{ $spk['country'] }}</span>
                            </div>
                        </div>

                        <div class="p-5 space-y-2">
                            <span class="text-[10px] font-black uppercase tracking-wider text-[#014e93] bg-[#f0f7ff] px-2 py-0.5 rounded">
                                {{ $spk['field'] }}
                            </span>
                            <h3 class="text-lg font-black text-[#01396b] group-hover:text-[#014e93] transition-colors leading-snug">
                                {{ $spk['name'] }}
                            </h3>
                            <p class="text-xs text-[#64748b] leading-relaxed">
                                {{ $spk['role'] }}
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </section>

@endsection
