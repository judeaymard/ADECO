@extends('layouts.app')

@section('title', 'Espace Participant & Réservations — SIMA 2026')
@section('meta_description', 'Consultez et téléchargez votre pass officiel pour le SIMA 2026 à Abidjan à l\'aide de votre numéro d\'accréditation.')

@section('content')

    <!-- En-tête Espace Participant -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-12 md:py-16 border-b-4 border-[#014e93]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 text-center">
            <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-white font-bold text-xs uppercase tracking-wider border border-white/20 shadow-sm mb-3">
                ACCÈS ÉVÉNEMENT
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight">
                Espace Participant & Pass SIMA 2026
            </h1>
            <p class="text-white/80 text-sm md:text-base max-w-xl mx-auto mt-2">
                Retrouvez votre badge d'accréditation numérique, vos accès aux masterclasses et votre reçu d'inscription.
            </p>
        </div>
    </section>

    <section class="py-12 md:py-20 bg-[#f8fafc]">
        <div class="max-w-2xl w-full mx-auto px-4">
            
            @if($registration)
                <!-- ==============================================
                     BADGE OFFICIEL SIMA 2026 (BLEU & BLANC)
                     ============================================== -->
                <div class="bg-white rounded-3xl overflow-hidden border-2 border-[#014e93] shadow-2xl relative print:shadow-none print:border-black">
                    
                    <!-- Bande Supérieure du Badge -->
                    <div class="bg-[#01396b] text-white p-6 sm:p-8 flex items-center justify-between border-b-4 border-[#014e93]">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center font-black text-2xl text-[#014e93] shadow-md">
                                S
                            </div>
                            <div>
                                <span class="text-2xl font-black tracking-tight text-white block">SIMA <span class="text-[#38bdf8]">2026</span></span>
                                <span class="text-[10px] uppercase tracking-widest text-slate-300 font-bold block">Abidjan • 23 au 25 Avril</span>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-600 text-white shadow-sm">
                                {{ strtoupper($registration->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Corps du Badge -->
                    <div class="p-6 sm:p-8 space-y-6">
                        
                        <!-- Numéro d'Accréditation Clé -->
                        <div class="text-center py-4 bg-[#f0f7ff] rounded-2xl border border-[#014e93]/20">
                            <span class="block text-[11px] font-bold uppercase tracking-widest text-[#64748b]">Numéro d'accréditation officiel</span>
                            <span class="block text-2xl sm:text-3xl font-black text-[#014e93] font-mono tracking-wider mt-1">
                                {{ $registration->registration_code }}
                            </span>
                        </div>

                        <!-- Identité du Titulaire -->
                        <div class="text-center space-y-1">
                            <h2 class="text-2xl sm:text-3xl font-black text-[#01396b]">
                                {{ $registration->first_name }} {{ $registration->last_name }}
                            </h2>
                            <p class="text-sm font-semibold text-[#64748b]">
                                {{ $registration->organization ?? 'Participant Indépendant' }} 
                                @if($registration->job_title) • {{ $registration->job_title }} @endif
                            </p>
                            <span class="inline-block px-3.5 py-1 bg-[#014e93] text-white font-bold text-xs uppercase tracking-wider rounded-full mt-2 shadow-sm">
                                Formule : {{ strtoupper($registration->pass_type) }}
                            </span>
                        </div>

                        <!-- Grille Détails du Pass -->
                        <div class="grid grid-cols-2 gap-4 py-4 border-y border-[#e2e8f0] text-xs">
                            <div>
                                <span class="block font-bold text-[#64748b] uppercase">Email associé :</span>
                                <span class="font-semibold text-[#01396b] truncate block">{{ $registration->email }}</span>
                            </div>
                            <div>
                                <span class="block font-bold text-[#64748b] uppercase">Pays :</span>
                                <span class="font-semibold text-[#01396b]">{{ $registration->country }}</span>
                            </div>
                            <div>
                                <span class="block font-bold text-[#64748b] uppercase">Date d'émission :</span>
                                <span class="font-semibold text-[#01396b]">{{ $registration->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div>
                                <span class="block font-bold text-[#64748b] uppercase">Montant réglé :</span>
                                <span class="font-semibold text-[#014e93] font-mono font-bold">{{ number_format($registration->total_amount, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>

                        <!-- QR Code Stylisé pour Scan à l'entrée -->
                        <div class="flex flex-col items-center justify-center p-4 bg-[#f8fafc] rounded-2xl border border-[#e2e8f0]">
                            <div class="w-32 h-32 bg-white p-2 rounded-xl border-2 border-[#01396b] flex items-center justify-center shadow-inner">
                                <svg class="w-full h-full text-[#01396b]" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M2 2h8v8H2V2zm2 2v4h4V4H4zm10-2h8v8h-8V2zm2 2v4h4V4h-4zM2 14h8v8H2v-8zm2 2v4h4v-4H4zm14 0h4v4h-4v-4zm-4 4h4v4h-4v-4zm4-4h-4v-4h4v4zm-8-2h2v2h-2v-2zm4-4h2v2h-2v-2zm-4 4h2v2h-2v-2zm2-2h2v2h-2v-2z"/>
                                </svg>
                            </div>
                            <span class="text-[10px] font-bold text-[#64748b] uppercase tracking-wider mt-2">
                                Scannez ce QR Code au guichet d'accueil
                            </span>
                        </div>

                        <!-- Actions Badge (Imprimer / Télécharger) -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-2 print:hidden">
                            <button type="button" onclick="window.print()" class="w-full sima-btn-primary justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                Imprimer mon badge officiel
                            </button>
                            <a href="{{ route('reservations') }}" class="w-full sima-btn-outline !text-[#01396b] !border-[#01396b] hover:!bg-[#01396b] hover:!text-white text-center justify-center">
                                Rechercher un autre pass
                            </a>
                        </div>

                    </div>
                </div>

            @else
                <!-- FORMULAIRE DE RECHERCHE DE RÉSERVATION -->
                <div class="bg-white rounded-3xl p-6 sm:p-10 border border-[#e2e8f0] shadow-xl">
                    <div class="text-center space-y-2 mb-8">
                        <div class="w-14 h-14 rounded-2xl bg-[#f0f7ff] border border-[#014e93]/20 text-[#014e93] flex items-center justify-center mx-auto">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-[#01396b]">Retrouver mon inscription</h2>
                        <p class="text-xs sm:text-sm text-[#64748b]">
                            Saisissez votre code d'inscription (ex : SIMA-XXXXXX) ou l'adresse email ayant servi à votre réservation.
                        </p>
                    </div>

                    @if($code && !$registration)
                        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
                            Aucun badge trouvé pour la référence : <strong>{{ $code }}</strong>. Veuillez vérifier ou essayer avec votre adresse email.
                        </div>
                    @endif

                    <form action="{{ route('reservations') }}" method="GET" class="space-y-4">
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Numéro d'accréditation ou Email</label>
                            <input type="text" 
                                   name="code" 
                                   value="{{ $code ?? '' }}" 
                                   required 
                                   placeholder="Ex : SIMA-ABC123 ou votre-email@domaine.com" 
                                   class="w-full px-4 py-3.5 rounded-xl border border-[#e2e8f0] text-sm focus:outline-none focus:ring-2 focus:ring-[#014e93] font-mono">
                        </div>

                        <button type="submit" class="w-full sima-btn-primary justify-center text-center !py-3.5">
                            RETROUVER MON BADGE &rarr;
                        </button>
                    </form>

                    <div class="mt-8 pt-6 border-t border-[#e2e8f0] text-center text-xs text-[#64748b] space-y-2">
                        <div>Vous avez égaré vos identifiants ?</div>
                        <a href="{{ route('identifiant.perdu') }}" class="font-bold text-[#014e93] hover:underline">
                            Récupérer mon identifiant par email &rarr;
                        </a>
                    </div>
                </div>

            @endif

        </div>
    </section>

@endsection
