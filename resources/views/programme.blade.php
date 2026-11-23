@extends('layouts.app')

@section('title', 'Programme Complet — SIMA 2026 | Abidjan')
@section('meta_description', 'Consultez l\'agenda intégral des 3 journées du SIMA 2026 : plénières, panels d\'experts, ateliers BOOST et showcases du 23 au 25 Avril 2026.')

@section('content')

    <!-- En-tête Programme -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-16 md:py-24 border-b-4 border-[#014e93]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            <div class="max-w-3xl space-y-4">
                <span class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full bg-white/10 text-white font-bold text-xs uppercase tracking-wider border border-white/20 shadow-sm">
                    CALENDRIER OFFICIEL
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-black tracking-tight">
                    Programme Intégral du SIMA 2026
                </h1>
                <p class="text-white/80 text-base md:text-lg">
                    3 jours d'immersion totale, plus de 30 conférences, 8 masterclasses pratiques et 15 heures de networking business à Abidjan.
                </p>
            </div>
        </div>
    </section>

    <!-- Contenu du Programme avec Filtres -->
    <section class="py-16 md:py-24 bg-[#f8fafc]" x-data="{ currentTab: 'j1', searchRoom: 'all' }">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <!-- Barre d'outils / Filtres -->
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12 bg-white p-4 rounded-2xl border border-[#e2e8f0] shadow-sm">
                
                <!-- Sélecteur de Journée -->
                <div class="flex flex-wrap gap-2">
                    <button type="button" 
                            @click="currentTab = 'j1'"
                            :class="currentTab === 'j1' ? 'bg-[#014e93] text-white shadow-md' : 'bg-[#f8fafc] text-[#01396b] hover:bg-slate-100'"
                            class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition-all">
                        Jour 1 • 23 Avril
                    </button>
                    <button type="button" 
                            @click="currentTab = 'j2'"
                            :class="currentTab === 'j2' ? 'bg-[#014e93] text-white shadow-md' : 'bg-[#f8fafc] text-[#01396b] hover:bg-slate-100'"
                            class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition-all">
                        Jour 2 • 24 Avril
                    </button>
                    <button type="button" 
                            @click="currentTab = 'j3'"
                            :class="currentTab === 'j3' ? 'bg-[#014e93] text-white shadow-md' : 'bg-[#f8fafc] text-[#01396b] hover:bg-slate-100'"
                            class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition-all">
                        Jour 3 • 25 Avril
                    </button>
                </div>

                <!-- Filtre par Espace / Salle -->
                <div class="flex items-center space-x-3 w-full md:w-auto">
                    <span class="text-xs font-bold text-[#64748b] whitespace-nowrap">Filtrer par salle :</span>
                    <select x-model="searchRoom" class="px-4 py-2 rounded-xl border border-[#e2e8f0] text-xs font-bold text-[#01396b] bg-white focus:outline-none focus:ring-2 focus:ring-[#014e93]">
                        <option value="all">Toutes les salles</option>
                        <option value="Grande Scène">Grande Scène</option>
                        <option value="Salle B2B">Salle B2B</option>
                        <option value="Espace Masterclass">Espace Masterclass</option>
                    </select>
                </div>

            </div>

            <!-- Sessions Jour 1 -->
            <div x-show="currentTab === 'j1'" class="space-y-4">
                <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 hover:shadow-lg hover:border-[#014e93] transition-all flex flex-col md:flex-row justify-between gap-6"
                     x-show="searchRoom === 'all' || searchRoom === 'Grande Scène'">
                    <div class="md:w-56 flex-shrink-0">
                        <div class="font-mono font-black text-lg text-[#014e93]">09:00 - 10:30</div>
                        <span class="text-xs font-bold text-[#64748b] bg-[#f0f7ff] px-2.5 py-0.5 rounded">Grande Scène</span>
                    </div>
                    <div class="flex-grow space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase bg-[#01396b] text-white">Plénière d'Ouverture</span>
                        <h3 class="text-xl font-black text-[#01396b]">L'Afrique, nouvel épicentre musical mondial : Enjeux et perspectives d'avenir</h3>
                        <p class="text-xs text-[#64748b]">Discours protocolaires des ministères de tutelle et intervention plénière sur la structuration de l'industrie.</p>
                        <div class="text-xs font-bold text-[#014e93]">Intervenants : Salif Traoré (A'Salfo), Franck-Alcide Kacou</div>
                    </div>
                    <div>
                        <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2 !px-4 !text-xs whitespace-nowrap">S'inscrire</a>
                    </div>
                </div>

                <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 hover:shadow-lg hover:border-[#014e93] transition-all flex flex-col md:flex-row justify-between gap-6"
                     x-show="searchRoom === 'all' || searchRoom === 'Salle B2B'">
                    <div class="md:w-56 flex-shrink-0">
                        <div class="font-mono font-black text-lg text-[#014e93]">11:00 - 12:30</div>
                        <span class="text-xs font-bold text-[#64748b] bg-[#f0f7ff] px-2.5 py-0.5 rounded">Salle B2B</span>
                    </div>
                    <div class="flex-grow space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase bg-[#01396b] text-white">Conférence</span>
                        <h3 class="text-xl font-black text-[#01396b]">Streaming & Distribution : Répartition équitable des redevances digitales</h3>
                        <p class="text-xs text-[#64748b]">Analyse des algorithmes des plateformes DSP et stratégies de valorisation des catalogues francophones.</p>
                        <div class="text-xs font-bold text-[#014e93]">Intervenants : David Monsoh, Efe Omorogbe</div>
                    </div>
                    <div>
                        <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2 !px-4 !text-xs whitespace-nowrap">S'inscrire</a>
                    </div>
                </div>

                <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 hover:shadow-lg hover:border-[#014e93] transition-all flex flex-col md:flex-row justify-between gap-6"
                     x-show="searchRoom === 'all' || searchRoom === 'Espace Masterclass'">
                    <div class="md:w-56 flex-shrink-0">
                        <div class="font-mono font-black text-lg text-[#014e93]">14:00 - 16:30</div>
                        <span class="text-xs font-bold text-[#64748b] bg-[#f0f7ff] px-2.5 py-0.5 rounded">Espace Masterclass</span>
                    </div>
                    <div class="flex-grow space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase bg-[#014e93] text-white">Atelier BOOST</span>
                        <h3 class="text-xl font-black text-[#01396b]">Masterclass Publishing & Synchronisation Internationale</h3>
                        <p class="text-xs text-[#64748b]">Placer sa musique dans des séries Netflix, des jeux vidéo et des spots publicitaires mondiaux.</p>
                        <div class="text-xs font-bold text-[#014e93]">Intervenante : Binetou Sylla</div>
                    </div>
                    <div>
                        <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2 !px-4 !text-xs whitespace-nowrap">S'inscrire</a>
                    </div>
                </div>
            </div>

            <!-- Sessions Jour 2 -->
            <div x-show="currentTab === 'j2'" class="space-y-4" x-cloak>
                <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 hover:shadow-lg hover:border-[#014e93] transition-all flex flex-col md:flex-row justify-between gap-6"
                     x-show="searchRoom === 'all' || searchRoom === 'Grande Scène'">
                    <div class="md:w-56 flex-shrink-0">
                        <div class="font-mono font-black text-lg text-[#014e93]">09:30 - 11:30</div>
                        <span class="text-xs font-bold text-[#64748b] bg-[#f0f7ff] px-2.5 py-0.5 rounded">Grande Scène</span>
                    </div>
                    <div class="flex-grow space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase bg-[#01396b] text-white">Panel Live</span>
                        <h3 class="text-xl font-black text-[#01396b]">Touring, Festivals et Spectacle Vivant en Afrique de l'Ouest</h3>
                        <p class="text-xs text-[#64748b]">Développer des corridors de tournées régionaux et surmonter les contraintes de logistique et de visa.</p>
                        <div class="text-xs font-bold text-[#014e93]">Intervenants : José Da Silva, Eric Kouam</div>
                    </div>
                    <div>
                        <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2 !px-4 !text-xs whitespace-nowrap">S'inscrire</a>
                    </div>
                </div>

                <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 hover:shadow-lg hover:border-[#014e93] transition-all flex flex-col md:flex-row justify-between gap-6"
                     x-show="searchRoom === 'all' || searchRoom === 'Salle B2B'">
                    <div class="md:w-56 flex-shrink-0">
                        <div class="font-mono font-black text-lg text-[#014e93]">14:00 - 16:00</div>
                        <span class="text-xs font-bold text-[#64748b] bg-[#f0f7ff] px-2.5 py-0.5 rounded">Salle B2B</span>
                    </div>
                    <div class="flex-grow space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase bg-[#01396b] text-white">Tech & IA</span>
                        <h3 class="text-xl font-black text-[#01396b]">Intelligence Artificielle générative et Droits Voisins</h3>
                        <p class="text-xs text-[#64748b]">Comment protéger la voix et l'identité des artistes face à la synthèse vocale et aux modèles IA.</p>
                        <div class="text-xs font-bold text-[#014e93]">Intervenante : Paola Audrey Ndengue</div>
                    </div>
                    <div>
                        <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2 !px-4 !text-xs whitespace-nowrap">S'inscrire</a>
                    </div>
                </div>
            </div>

            <!-- Sessions Jour 3 -->
            <div x-show="currentTab === 'j3'" class="space-y-4" x-cloak>
                <div class="bg-white border border-[#e2e8f0] rounded-2xl p-6 hover:shadow-lg hover:border-[#014e93] transition-all flex flex-col md:flex-row justify-between gap-6">
                    <div class="md:w-56 flex-shrink-0">
                        <div class="font-mono font-black text-lg text-[#014e93]">10:00 - 12:30</div>
                        <span class="text-xs font-bold text-[#64748b] bg-[#f0f7ff] px-2.5 py-0.5 rounded">Grande Scène</span>
                    </div>
                    <div class="flex-grow space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black uppercase bg-[#01396b] text-white">Financement</span>
                        <h3 class="text-xl font-black text-[#01396b]">Investissements bancaires, capital-risque et subventions publiques</h3>
                        <p class="text-xs text-[#64748b]">Convaincre les bailleurs institutionnels de financer les entreprises culturelles et créatives.</p>
                    </div>
                    <div>
                        <a href="{{ route('inscription') }}" class="sima-btn-primary !py-2 !px-4 !text-xs whitespace-nowrap">S'inscrire</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
