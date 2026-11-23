@extends('layouts.app')

@section('title', 'Politique de Confidentialité — SIMA 2026')
@section('meta_description', 'Engagement de protection des données personnelles et mentions légales du SIMA 2026.')

@section('content')

    <!-- En-tête -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-12 md:py-16 border-b-4 border-[#014e93]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 text-center">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight">
                Politique de Confidentialité & Mentions Légales
            </h1>
            <p class="text-white/80 text-sm md:text-base max-w-xl mx-auto mt-2">
                Conformité aux normes de protection des données personnelles (Réglementation ARTCI & RGPD).
            </p>
        </div>
    </section>

    <!-- Contenu Éditorial -->
    <section class="py-16 md:py-24 bg-[#f8fafc]">
        <div class="max-w-3xl w-full mx-auto px-4">
            
            <div class="bg-white rounded-3xl p-8 md:p-12 border border-[#e2e8f0] shadow-sm space-y-8 text-sm text-[#64748b] leading-relaxed">
                
                <div class="p-4 bg-[#f0f7ff] rounded-2xl border border-[#014e93]/15 text-[#01396b]">
                    <div class="font-bold text-base mb-1">Protection et intégrité de vos données</div>
                    <p class="text-xs">Le Salon International de la Musique d'Abidjan s'engage formellement à ne jamais revendre vos informations personnelles ou professionnelles à des tiers non autorisés.</p>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-black text-[#01396b]">1. Responsable de Traitement</h2>
                    <p>
                        Les données recueillies sur la plateforme <strong>simaonline.net</strong> sont traitées sous la responsabilité du Comité d'Organisation du SIMA, situé à Cocody Angré 8e Tranche, Abidjan, Côte d'Ivoire.
                    </p>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-black text-[#01396b]">2. Finalités de la Collecte</h2>
                    <p>
                        Les informations collectées lors de l'inscription (Nom, Prénom, Email, Téléphone, Structure) sont exclusivement utilisées pour :
                    </p>
                    <ul class="list-disc pl-5 space-y-1 text-xs">
                        <li>La délivrance des badges et pass d'accès sécurisés aux espaces de l'événement.</li>
                        <li>L'envoi des confirmations, agendas personnalisés et informations logistiques.</li>
                        <li>L'inscription aux ateliers pratiques BOOST by SIMA et le contrôle de jauge.</li>
                        <li>La mise en relation professionnelle B2B (uniquement sous réserve de votre consentement explicite).</li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-black text-[#01396b]">3. Droits d'Accès et de Rectification</h2>
                    <p>
                        Conformément aux dispositions légales relatives à la protection des données à caractère personnel en Côte d'Ivoire, vous disposez d'un droit permanent d'accès, de modification, de portabilité et de suppression de vos données en contactant notre délégué à la protection des données par email à : <strong class="text-[#014e93]">privacy@simaonline.net</strong>.
                    </p>
                </div>

                <div class="space-y-3">
                    <h2 class="text-xl font-black text-[#01396b]">4. Sécurité des Paiements</h2>
                    <p>
                        Les transactions financières par Mobile Money (Orange Money, MTN MoMo, Wave) et Cartes bancaires sont cryptées et opérées par des agrégateurs de paiement bancaires agréés sans que vos coordonnées bancaires ne soient stockées sur nos serveurs.
                    </p>
                </div>

                <div class="pt-6 border-t border-[#e2e8f0] text-center text-xs text-[#64748b]">
                    Dernière mise à jour : Novembre 2026 • SIMA 2026 Édition Abidjan
                </div>

            </div>

        </div>
    </section>

@endsection
