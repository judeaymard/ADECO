@extends('layouts.app')

@section('title', 'Identifiant Perdu — SIMA 2026 | Abidjan')
@section('meta_description', 'Récupérez votre code d\'inscription officiel au SIMA 2026 grâce à votre adresse email.')

@section('content')

    <!-- En-tête -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-12 md:py-16 border-b-4 border-[#f2ba0d]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 text-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight">
                Identifiant Perdu
            </h1>
            <p class="text-white/80 text-sm md:text-base max-w-xl mx-auto mt-2">
                Entrez votre adresse email pour retrouver votre code d'accès au salon.
            </p>
        </div>
    </section>

    <section class="py-16 md:py-24 bg-[#f8f5ed]">
        <div class="max-w-md w-full mx-auto px-4">
            
            <div class="bg-white rounded-3xl p-6 sm:p-10 border border-[#d9e0e6] shadow-[8px_8px_0px_#f2ba0d]">
                
                <form action="{{ route('identifiant.recover') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">
                            Adresse Email utilisée lors de l'inscription
                        </label>
                        <input type="email" 
                               name="email" 
                               required 
                               placeholder="votre-email@exemple.com" 
                               class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                    </div>

                    <button type="submit" class="w-full sima-btn-primary justify-center text-center !py-3.5">
                        RETROUVER MON NUMÉRO &rarr;
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-[#d9e0e6] text-center text-xs text-[#5f6d7c]">
                    <a href="{{ route('reservations') }}" class="font-bold text-[#014e93] hover:underline">
                        &larr; Retour à l'espace réservations
                    </a>
                </div>

            </div>

        </div>
    </section>

@endsection
