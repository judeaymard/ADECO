@extends('layouts.app')

@section('title', 'Inscription Officielle — SIMA 2026 | Abidjan')
@section('meta_description', 'Réservez votre pass officiel pour le SIMA 2026. Choisissez votre accréditation : Pass Étudiant, Pass Professionnel, VIP ou Stand Exposant.')

@section('content')

    <!-- En-tête Inscription -->
    <section class="bg-gradient-to-b from-[#01396b] to-[#014e93] text-white py-12 md:py-16 border-b-4 border-[#f2ba0d]">
        <div class="max-w-[1180px] w-full mx-auto px-4 md:px-6 text-center">
            <span class="inline-block px-3 py-1 rounded-full bg-[#f2ba0d] text-[#01396b] font-black text-xs uppercase tracking-wider shadow-[3px_3px_0px_#ffffff] mb-3">
                BILLETTERIE OFFICIELLE
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight">
                Inscription au SIMA 2026
            </h1>
            <p class="text-white/80 text-sm md:text-base max-w-xl mx-auto mt-2">
                Complétez les étapes ci-dessous pour obtenir votre badge officiel et accéder aux espaces du salon.
            </p>
        </div>
    </section>

    <!-- Tunnel Multi-Étapes (Alpine.js) -->
    <section class="py-12 md:py-20 bg-[#f8f5ed]" 
             x-data="{
                step: 1,
                totalSteps: 6,
                passType: 'professionnel',
                passPrice: 35000,
                firstName: '',
                lastName: '',
                email: '',
                phone: '',
                country: 'Côte d\'Ivoire',
                organization: '',
                jobTitle: '',
                selectedSessions: ['b2b', 'conferences'],
                paymentMethod: 'orange_money',

                setPass(type, price) {
                    this.passType = type;
                    this.passPrice = price;
                },

                validateStep1() {
                    if (!this.passType) {
                        alert('Veuillez sélectionner un type de pass.');
                        return false;
                    }
                    this.step = 2;
                },

                validateStep2() {
                    if (!this.firstName.trim() || !this.lastName.trim() || !this.email.trim() || !this.phone.trim()) {
                        alert('Veuillez renseigner tous les champs obligatoires (Nom, Prénom, Email, Téléphone).');
                        return false;
                    }
                    this.step = 3;
                },

                validateStep3() {
                    this.step = 4;
                },

                validateStep4() {
                    this.step = 5;
                },

                validateStep5() {
                    this.step = 6;
                }
             }">
        
        <div class="max-w-3xl w-full mx-auto px-4">
            
            <!-- Indicateur de Progression (Stepper 1 à 6) -->
            <div class="mb-10 bg-white p-4 sm:p-6 rounded-2xl border border-[#d9e0e6] shadow-sm">
                <div class="flex items-center justify-between relative">
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-[#d9e0e6] w-full z-0"></div>
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-[#014e93] z-0 transition-all duration-300"
                         :style="`width: ${((step - 1) / (totalSteps - 1)) * 100}%`"></div>

                    <!-- Puces Étapes -->
                    <template x-for="i in 6" :key="i">
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-black text-xs sm:text-sm border-2 transition-all duration-300"
                                 :class="step >= i ? 'bg-[#014e93] text-white border-[#f2ba0d]' : 'bg-[#f8f5ed] text-[#5f6d7c] border-[#d9e0e6]'">
                                <span x-text="i"></span>
                            </div>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase mt-1 hidden sm:block"
                                  :class="step >= i ? 'text-[#014e93]' : 'text-[#5f6d7c]'"
                                  x-text="['Pass', 'Identité', 'Profil', 'Sessions', 'Récap', 'Paiement'][i - 1]"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Formulaire Global POST -->
            <form action="{{ route('inscription.store') }}" method="POST" class="bg-white rounded-3xl p-6 sm:p-10 border border-[#d9e0e6] shadow-[8px_8px_0px_#f2ba0d]">
                @csrf

                <!-- Champs cachés pour synchronisation -->
                <input type="hidden" name="pass_type" :value="passType">
                <input type="hidden" name="first_name" :value="firstName">
                <input type="hidden" name="last_name" :value="lastName">
                <input type="hidden" name="email" :value="email">
                <input type="hidden" name="phone" :value="phone">
                <input type="hidden" name="country" :value="country">
                <input type="hidden" name="organization" :value="organization">
                <input type="hidden" name="job_title" :value="jobTitle">

                <!-- ==========================================
                     ÉTAPE 1 : CHOIX DU TYPE DE PASS
                     ========================================== -->
                <div x-show="step === 1" class="space-y-6">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#014e93] block mb-1">Étape 1 sur 6</span>
                        <h2 class="text-2xl font-black text-[#01396b]">Choisissez votre formule d'accréditation</h2>
                        <p class="text-sm text-[#5f6d7c]">Sélectionnez le pass adapté à vos objectifs lors du SIMA 2026.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($passes as $p)
                            <div @click="setPass('{{ $p['id'] }}', {{ $p['price'] }})"
                                 class="p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200"
                                 :class="passType === '{{ $p['id'] }}' ? 'border-[#014e93] bg-[#edf4fa] shadow-[4px_4px_0px_#f2ba0d]' : 'border-[#d9e0e6] hover:border-[#014e93]/50'">
                                
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="font-black text-lg text-[#01396b]">{{ $p['name'] }}</h3>
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center"
                                         :class="passType === '{{ $p['id'] }}' ? 'border-[#014e93] bg-[#014e93]' : 'border-[#d9e0e6]'">
                                        <div class="w-2 h-2 rounded-full bg-white" x-show="passType === '{{ $p['id'] }}'"></div>
                                    </div>
                                </div>

                                <div class="text-xl font-black text-[#014e93] font-mono mb-2">
                                    {{ $p['price_label'] }}
                                </div>

                                <p class="text-xs text-[#5f6d7c] mb-3">
                                    {{ $p['description'] }}
                                </p>

                                <ul class="space-y-1">
                                    @foreach($p['features'] as $feat)
                                        <li class="text-[11px] text-[#5f6d7c] flex items-center">
                                            <span class="text-emerald-500 mr-1.5 font-bold">✓</span>
                                            {{ $feat }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-6 flex justify-end">
                        <button type="button" @click="validateStep1()" class="sima-btn-primary">
                            <span>Continuer vers l'identité</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ==========================================
                     ÉTAPE 2 : IDENTITÉ DU PARTICIPANT
                     ========================================== -->
                <div x-show="step === 2" class="space-y-6" x-cloak>
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#014e93] block mb-1">Étape 2 sur 6</span>
                        <h2 class="text-2xl font-black text-[#01396b]">Vos Coordonnées Personnelles</h2>
                        <p class="text-sm text-[#5f6d7c]">Ces informations figureront sur votre badge officiel d'accès.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Prénom *</label>
                            <input type="text" x-model="firstName" required placeholder="Ex : Jean-Yves" class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Nom de famille *</label>
                            <input type="text" x-model="lastName" required placeholder="Ex : Kouassi" class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Adresse Email Professionnelle *</label>
                            <input type="email" x-model="email" required placeholder="jean.kouassi@exemple.com" class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Téléphone / WhatsApp *</label>
                            <input type="tel" x-model="phone" required placeholder="+225 07 00 00 00 00" class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Pays de résidence *</label>
                            <select x-model="country" class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d] bg-white">
                                <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                                <option value="Sénégal">Sénégal</option>
                                <option value="Nigéria">Nigéria</option>
                                <option value="Cameroun">Cameroun</option>
                                <option value="Ghana">Ghana</option>
                                <option value="France">France</option>
                                <option value="Autre pays">Autre pays</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-6 flex justify-between items-center">
                        <button type="button" @click="step = 1" class="text-sm font-bold text-[#5f6d7c] hover:text-[#01396b]">
                            &larr; Retour aux pass
                        </button>
                        <button type="button" @click="validateStep2()" class="sima-btn-primary">
                            <span>Continuer vers le profil</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ==========================================
                     ÉTAPE 3 : PROFIL PROFESSIONNEL
                     ========================================== -->
                <div x-show="step === 3" class="space-y-6" x-cloak>
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#014e93] block mb-1">Étape 3 sur 6</span>
                        <h2 class="text-2xl font-black text-[#01396b]">Votre Profil & Activité</h2>
                        <p class="text-sm text-[#5f6d7c]">Aidez-nous à optimiser les opportunités de networking B2B lors du salon.</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Structure, Label ou Entreprise</label>
                            <input type="text" x-model="organization" placeholder="Ex : Afrobeats Sound / Indépendant" class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase text-[#01396b] mb-1.5">Poste ou Rôle principal</label>
                            <input type="text" x-model="jobTitle" placeholder="Ex : Producteur, Artiste, Manager, Booker..." class="w-full px-4 py-3 rounded-xl border border-[#d9e0e6] text-sm focus:outline-none focus:ring-2 focus:ring-[#f2ba0d]">
                        </div>
                    </div>

                    <div class="pt-6 flex justify-between items-center">
                        <button type="button" @click="step = 2" class="text-sm font-bold text-[#5f6d7c] hover:text-[#01396b]">
                            &larr; Retour aux coordonnées
                        </button>
                        <button type="button" @click="validateStep3()" class="sima-btn-primary">
                            <span>Continuer vers les sessions</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ==========================================
                     ÉTAPE 4 : INTÉRÊTS & SESSIONS
                     ========================================== -->
                <div x-show="step === 4" class="space-y-6" x-cloak>
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#014e93] block mb-1">Étape 4 sur 6</span>
                        <h2 class="text-2xl font-black text-[#01396b]">Vos Centres d'Intérêt au SIMA</h2>
                        <p class="text-sm text-[#5f6d7c]">Cochez les volets auxquels vous prévoyez d'assister en priorité.</p>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-center p-4 rounded-xl border border-[#d9e0e6] cursor-pointer hover:bg-[#edf4fa] transition-colors">
                            <input type="checkbox" value="marche_b2b" checked class="w-4 h-4 text-[#014e93] rounded focus:ring-[#f2ba0d]">
                            <div class="ml-3">
                                <span class="font-bold text-sm text-[#01396b] block">Marché Professionnel B2B & Stands</span>
                                <span class="text-xs text-[#5f6d7c]">Rencontres d'affaires et pitchs de labels.</span>
                            </div>
                        </label>
                        <label class="flex items-center p-4 rounded-xl border border-[#d9e0e6] cursor-pointer hover:bg-[#edf4fa] transition-colors">
                            <input type="checkbox" value="conferences" checked class="w-4 h-4 text-[#014e93] rounded focus:ring-[#f2ba0d]">
                            <div class="ml-3">
                                <span class="font-bold text-sm text-[#01396b] block">Conférences & Plénières Stratégiques</span>
                                <span class="text-xs text-[#5f6d7c]">Panels sur les mutations technologiques et juridiques.</span>
                            </div>
                        </label>
                        <label class="flex items-center p-4 rounded-xl border border-[#d9e0e6] cursor-pointer hover:bg-[#edf4fa] transition-colors">
                            <input type="checkbox" value="boost_formations" checked class="w-4 h-4 text-[#014e93] rounded focus:ring-[#f2ba0d]">
                            <div class="ml-3">
                                <span class="font-bold text-sm text-[#01396b] block">Masterclasses BOOST by SIMA</span>
                                <span class="text-xs text-[#5f6d7c]">Ateliers techniques certifiants.</span>
                            </div>
                        </label>
                        <label class="flex items-center p-4 rounded-xl border border-[#d9e0e6] cursor-pointer hover:bg-[#edf4fa] transition-colors">
                            <input type="checkbox" value="showcases_live" checked class="w-4 h-4 text-[#014e93] rounded focus:ring-[#f2ba0d]">
                            <div class="ml-3">
                                <span class="font-bold text-sm text-[#01396b] block">Showcases SIMA Live</span>
                                <span class="text-xs text-[#5f6d7c]">Concerts découverte de talents émergents.</span>
                            </div>
                        </label>
                    </div>

                    <div class="pt-6 flex justify-between items-center">
                        <button type="button" @click="step = 3" class="text-sm font-bold text-[#5f6d7c] hover:text-[#01396b]">
                            &larr; Retour au profil
                        </button>
                        <button type="button" @click="validateStep4()" class="sima-btn-primary">
                            <span>Vérifier le récapitulatif</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ==========================================
                     ÉTAPE 5 : RÉCAPITULATIF DE COMMANDE
                     ========================================== -->
                <div x-show="step === 5" class="space-y-6" x-cloak>
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#014e93] block mb-1">Étape 5 sur 6</span>
                        <h2 class="text-2xl font-black text-[#01396b]">Récapitulatif de votre commande</h2>
                        <p class="text-sm text-[#5f6d7c]">Vérifiez vos informations avant de finaliser votre inscription.</p>
                    </div>

                    <div class="bg-[#f8f5ed] rounded-2xl p-6 border border-[#d9e0e6] space-y-4">
                        <div class="flex justify-between items-center pb-3 border-b border-[#d9e0e6]">
                            <span class="text-sm font-bold text-[#5f6d7c]">Formule choisie :</span>
                            <span class="font-black text-[#014e93] uppercase text-sm" x-text="passType"></span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-[#d9e0e6]">
                            <span class="text-sm font-bold text-[#5f6d7c]">Participant :</span>
                            <span class="font-black text-[#01396b] text-sm" x-text="`${firstName} ${lastName}`"></span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-[#d9e0e6]">
                            <span class="text-sm font-bold text-[#5f6d7c]">Email :</span>
                            <span class="text-sm text-[#01396b]" x-text="email"></span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-[#d9e0e6]">
                            <span class="text-sm font-bold text-[#5f6d7c]">Téléphone :</span>
                            <span class="text-sm text-[#01396b]" x-text="phone"></span>
                        </div>
                        <div class="flex justify-between items-center pt-2 text-lg">
                            <span class="font-black text-[#01396b]">Montant Total :</span>
                            <span class="font-black text-2xl text-[#014e93] font-mono" x-text="`${passPrice.toLocaleString()} FCFA`"></span>
                        </div>
                    </div>

                    <div class="pt-6 flex justify-between items-center">
                        <button type="button" @click="step = 4" class="text-sm font-bold text-[#5f6d7c] hover:text-[#01396b]">
                            &larr; Modifier mes choix
                        </button>
                        <button type="button" @click="validateStep5()" class="sima-btn-primary">
                            <span>Aller au paiement sécurisé</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ==========================================
                     ÉTAPE 6 : PAIEMENT SÉCURISÉ & VALIDATION
                     ========================================== -->
                <div x-show="step === 6" class="space-y-6" x-cloak>
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-[#014e93] block mb-1">Étape 6 sur 6</span>
                        <h2 class="text-2xl font-black text-[#01396b]">Règlement & Confirmation</h2>
                        <p class="text-sm text-[#5f6d7c]">Sélectionnez votre moyen de paiement pour valider immédiatement votre pass.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <label class="p-4 rounded-xl border-2 text-center cursor-pointer transition-colors"
                               :class="paymentMethod === 'orange_money' ? 'border-[#014e93] bg-[#edf4fa]' : 'border-[#d9e0e6]'">
                            <input type="radio" name="payment_choice" value="orange_money" x-model="paymentMethod" class="sr-only">
                            <span class="block font-black text-xs text-[#01396b]">Orange Money</span>
                        </label>
                        <label class="p-4 rounded-xl border-2 text-center cursor-pointer transition-colors"
                               :class="paymentMethod === 'mtn_momo' ? 'border-[#014e93] bg-[#edf4fa]' : 'border-[#d9e0e6]'">
                            <input type="radio" name="payment_choice" value="mtn_momo" x-model="paymentMethod" class="sr-only">
                            <span class="block font-black text-xs text-[#01396b]">MTN MoMo</span>
                        </label>
                        <label class="p-4 rounded-xl border-2 text-center cursor-pointer transition-colors"
                               :class="paymentMethod === 'wave' ? 'border-[#014e93] bg-[#edf4fa]' : 'border-[#d9e0e6]'">
                            <input type="radio" name="payment_choice" value="wave" x-model="paymentMethod" class="sr-only">
                            <span class="block font-black text-xs text-[#01396b]">Wave CI</span>
                        </label>
                        <label class="p-4 rounded-xl border-2 text-center cursor-pointer transition-colors"
                               :class="paymentMethod === 'carte' ? 'border-[#014e93] bg-[#edf4fa]' : 'border-[#d9e0e6]'">
                            <input type="radio" name="payment_choice" value="carte" x-model="paymentMethod" class="sr-only">
                            <span class="block font-black text-xs text-[#01396b]">Carte Visa/MC</span>
                        </label>
                    </div>

                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start space-x-2">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>En confirmant votre inscription, vous recevrez instantanément votre numéro d'accréditation SIMA officiel et le récapitulatif de vos accès.</span>
                    </div>

                    <div class="pt-6 flex justify-between items-center">
                        <button type="button" @click="step = 5" class="text-sm font-bold text-[#5f6d7c] hover:text-[#01396b]">
                            &larr; Retour au récapitulatif
                        </button>
                        <button type="submit" class="sima-btn-yellow !py-4 !px-8 text-base">
                            VALIDER ET CONFIRMER MON PASS &rarr;
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </section>

@endsection
