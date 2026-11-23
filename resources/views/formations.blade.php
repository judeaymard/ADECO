@extends('layouts.app')

@section('title', 'Formations BOOST by SIMA — Salon International de la Musique d\'Abidjan')
@section('meta_description', 'Découvrez les masterclasses professionnelles certifiantes du SIMA 2026 : management d\'artistes, streaming, production studio et droit d\'auteur.')

@section('content')

    <!-- En-tête de la page Formations -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-16 md:py-24 border-b-4 border-[#f2ba0d]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            <div class="max-w-3xl space-y-4">
                <span class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-[#f2ba0d] text-[#01396b] font-black text-xs uppercase tracking-wider shadow-[3px_3px_0px_#ffffff]">
                    ACADÉMIE PROFESSIONNELLE
                </span>
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-black tracking-tight leading-tight">
                    BOOST by SIMA : Formations & Masterclasses
                </h1>
                <p class="text-white/80 text-base md:text-lg leading-relaxed">
                    Des sessions intensives animées par des experts internationaux et des professionnels en activité pour acquérir des compétences concrètes et certifiées dans l'industrie musicale contemporaine.
                </p>
            </div>
        </div>
    </section>

    <!-- Catalogue des Formations -->
    <section class="py-16 md:py-24 bg-[#f8f5ed]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($formations as $formation)
                    <div class="sima-card p-8 flex flex-col justify-between bg-white relative overflow-hidden group">
                        
                        <!-- Badge Catégorie & Prix -->
                        <div>
                            <div class="flex items-center justify-between gap-4 mb-6">
                                <span class="px-3 py-1 bg-[#edf4fa] border border-[#014e93]/20 text-[#014e93] rounded-full text-xs font-black uppercase tracking-wider">
                                    {{ $formation['badge'] }}
                                </span>
                                <span class="text-lg font-black text-[#01396b] font-mono bg-[#f8f5ed] px-3 py-1 rounded-xl border border-[#d9e0e6]">
                                    {{ $formation['price'] }}
                                </span>
                            </div>

                            <h3 class="text-2xl font-black text-[#01396b] mb-4 group-hover:text-[#014e93] transition-colors">
                                {{ $formation['title'] }}
                            </h3>

                            <p class="text-[#5f6d7c] text-sm leading-relaxed mb-6">
                                {{ $formation['description'] }}
                            </p>

                            <!-- Détails de la Formation -->
                            <div class="grid grid-cols-2 gap-3 py-4 border-y border-[#d9e0e6] mb-6 text-xs text-[#5f6d7c]">
                                <div>
                                    <span class="block font-bold text-[#01396b]">Durée :</span>
                                    <span>{{ $formation['duration'] }}</span>
                                </div>
                                <div>
                                    <span class="block font-bold text-[#01396b]">Niveau :</span>
                                    <span>{{ $formation['level'] }}</span>
                                </div>
                                <div class="col-span-2 pt-1">
                                    <span class="block font-bold text-[#01396b]">Formateur référent :</span>
                                    <span>{{ $formation['trainer'] }}</span>
                                </div>
                            </div>

                            <!-- Modules au programme -->
                            <div class="mb-6 space-y-2">
                                <span class="text-xs font-black uppercase tracking-wider text-[#01396b] block">Modules clés abordés :</span>
                                <ul class="space-y-1.5">
                                    @foreach($formation['topics'] as $topic)
                                        <li class="flex items-center text-xs text-[#5f6d7c]">
                                            <svg class="w-4 h-4 text-[#f2ba0d] mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $topic }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- CTA Inscription -->
                        <div class="pt-4">
                            <a href="{{ route('inscription') }}" class="w-full sima-btn-primary justify-center text-center">
                                S'INSCRIRE À CETTE FORMATION &rarr;
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Avantages Pédagogiques -->
            <div class="mt-16 bg-[#01396b] text-white rounded-3xl p-8 md:p-12 border-2 border-white/10 shadow-[8px_8px_0px_#f2ba0d]">
                <h3 class="text-2xl md:text-3xl font-black mb-6">
                    Pourquoi choisir les formations BOOST by SIMA ?
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#f2ba0d] text-[#01396b] flex items-center justify-center font-black">
                            1
                        </div>
                        <h4 class="font-bold text-lg text-white">Certification Officielle</h4>
                        <p class="text-sm text-white/75">Attestation de compétences reconnue par le réseau SIMA et les labels partenaires.</p>
                    </div>
                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#f2ba0d] text-[#01396b] flex items-center justify-center font-black">
                            2
                        </div>
                        <h4 class="font-bold text-lg text-white">Cas Pratiques Immédiats</h4>
                        <p class="text-sm text-white/75">Travail sur des contrats réels, analyse de statistiques DSP et sessions studio en live.</p>
                    </div>
                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-[#f2ba0d] text-[#01396b] flex items-center justify-center font-black">
                            3
                        </div>
                        <h4 class="font-bold text-lg text-white">Accès au Réseau Pro</h4>
                        <p class="text-sm text-white/75">Mise en relation directe avec les recruteurs, managers et investisseurs présents au salon.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
