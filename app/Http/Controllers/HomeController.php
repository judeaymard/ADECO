<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pillars = [
            [
                'id' => '01',
                'title' => 'Marché Professionnel',
                'description' => 'Un espace commercial international dédié aux rencontres B2B, stands de labels, distributeurs numériques, tourneurs et éditeurs musicaux.',
                'link' => route('programme'),
                'link_text' => 'Explorer le marché'
            ],
            [
                'id' => '02',
                'title' => 'Conférences & Panels',
                'description' => 'Des débats stratégiques animés par des leaders mondiaux de l\'industrie sur le streaming, les droits d\'auteur, l\'IA et le touring en Afrique.',
                'link' => route('programme'),
                'link_text' => 'Voir les thématiques'
            ],
            [
                'id' => '03',
                'title' => 'Formations & Ateliers',
                'description' => 'Le programme BOOST by SIMA propose des masterclasses certifiantes pour perfectionner vos compétences techniques, juridiques et managériales.',
                'link' => route('formations'),
                'link_text' => 'Découvrir les ateliers'
            ],
        ];

        $speakers = [
            [
                'name' => 'Salif Traoré (A\'Salfo)',
                'role' => 'Directeur Général, Gaou Productions / Commissaire Général du FEMUA',
                'country' => 'Côte d\'Ivoire',
                'flag' => '🇨🇮',
                'topic' => 'Industries Créatives & Développement',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'David Monsoh',
                'role' => 'Fondateur, Obouo Music & BBlack Africa',
                'country' => 'France / Côte d\'Ivoire',
                'flag' => '🇨🇮',
                'topic' => 'Production & Stratégie Internationale',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'Franck-Alcide Kacou',
                'role' => 'Directeur Général, Universal Music Africa',
                'country' => 'Côte d\'Ivoire',
                'flag' => '🇨🇮',
                'topic' => 'Distribution & Streaming Mondial',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'Paola Audrey Ndengue',
                'role' => 'Entrepreneure Média, Co-fondatrice Fashizblack',
                'country' => 'Cameroun / Côte d\'Ivoire',
                'flag' => '🇨🇲',
                'topic' => 'Branding, Image & Monétisation',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'Efe Omorogbe',
                'role' => 'CEO, Now Muzik / Hypertek Digital',
                'country' => 'Nigéria',
                'flag' => '🇳🇬',
                'topic' => 'Afrobeats & Dynamiques Internationales',
                'avatar' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'Binetou Sylla',
                'role' => 'Productrice & Directrice, Syllart Records',
                'country' => 'Sénégal / France',
                'flag' => '🇸🇳',
                'topic' => 'Patrimoine Musical & Droits Voisins',
                'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'Eric Kouam',
                'role' => 'Co-fondateur, Empire Company',
                'country' => 'Cameroun',
                'flag' => '🇨🇲',
                'topic' => 'Découverte de Talents & Publishing',
                'avatar' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=500&auto=format&fit=crop&q=80'
            ],
            [
                'name' => 'José Da Silva',
                'role' => 'Fondateur, Lusafrica Music',
                'country' => 'Cap-Vert / France',
                'flag' => '🇨🇻',
                'topic' => 'Touring Global & Export Africain',
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=500&auto=format&fit=crop&q=80'
            ],
        ];

        $stats = [
            ['value' => '5 000+', 'label' => 'Participants Attendus', 'icon' => 'users'],
            ['value' => '25+', 'label' => 'Pays Représentés', 'icon' => 'globe'],
            ['value' => '60+', 'label' => 'Speakers Internationaux', 'icon' => 'microphone'],
            ['value' => '30+', 'label' => 'Sessions & Masterclasses', 'icon' => 'academic-cap'],
        ];

        $entities = [
            [
                'name' => 'SIMA Expo',
                'badge' => 'Marché B2B',
                'desc' => 'Le salon professionnel avec plus de 80 stands d\'exposition, espaces networking et rendez-vous d\'affaires one-to-one.'
            ],
            [
                'name' => 'SIMA Boost',
                'badge' => 'Académie & Ateliers',
                'desc' => 'Le volet formation accélérée dispensé par des experts certifiés pour professionnaliser la chaîne de valeur musicale.'
            ],
            [
                'name' => 'SIMA Live',
                'badge' => 'Showcases & Concerts',
                'desc' => 'La vitrine scénique où les talents émergents et confirmés d\'Afrique se produisent devant programmateurs et labels.'
            ],
            [
                'name' => 'SIMA Pro',
                'badge' => 'Réseautage & Pitchs',
                'desc' => 'Plateforme d\'échange privilégiée pour investisseurs, banques, institutions publiques et fonds de développement culturel.'
            ],
        ];

        $scheduleDays = [
            'jeudi' => [
                'date' => 'Jeudi 23 Avril 2026',
                'sessions' => [
                    [
                        'time' => '09h00 - 10h30',
                        'room' => 'Grande Scène',
                        'tag' => 'Cérémonie & Plénière',
                        'title' => 'Ouverture officielle & Plénière d\'orientation : L\'Afrique, nouvel épicentre musical mondial',
                        'speakers' => 'Salif Traoré (A\'Salfo), Franck-Alcide Kacou'
                    ],
                    [
                        'time' => '11h00 - 12h30',
                        'room' => 'Salle B2B',
                        'tag' => 'Conférence',
                        'title' => 'Monétisation digitale & streaming : Quels modèles équitables pour les créateurs africains ?',
                        'speakers' => 'David Monsoh, Efe Omorogbe'
                    ],
                    [
                        'time' => '14h00 - 16h30',
                        'room' => 'Espace Masterclass',
                        'tag' => 'Formation BOOST',
                        'title' => 'Publishing, contrats d\'édition et synchronisation pour le cinéma et le gaming',
                        'speakers' => 'Binetou Sylla, Paola Audrey Ndengue'
                    ],
                    [
                        'time' => '17h00 - 19h00',
                        'room' => 'Lounge B2B',
                        'tag' => 'Networking',
                        'title' => 'Cocktail de bienvenue & Pitchs de labels indépendants',
                        'speakers' => 'Délégations internationales'
                    ],
                ]
            ],
            'vendredi' => [
                'date' => 'Vendredi 24 Avril 2026',
                'sessions' => [
                    [
                        'time' => '09h30 - 11h00',
                        'room' => 'Grande Scène',
                        'tag' => 'Panel Stratégique',
                        'title' => 'Touring et spectacle vivant en Afrique : Défis d\'infrastructures et billetterie digitale',
                        'speakers' => 'José Da Silva, Eric Kouam'
                    ],
                    [
                        'time' => '11h30 - 13h00',
                        'room' => 'Salle B2B',
                        'tag' => 'Innovation',
                        'title' => 'Intelligence Artificielle et Création Sonore : Menace ou accélérateur de créativité ?',
                        'speakers' => 'Franck-Alcide Kacou, Experts Tech'
                    ],
                    [
                        'time' => '14h30 - 17h00',
                        'room' => 'Espace Masterclass',
                        'tag' => 'Atelier Technique',
                        'title' => 'Mixage et mastering aux standards internationaux pour le streaming',
                        'speakers' => 'Ingénieurs du son certifiés'
                    ],
                    [
                        'time' => '18h30 - 22h00',
                        'room' => 'Scène Extérieure',
                        'tag' => 'SIMA Live',
                        'title' => 'Showcases Officiels SIMA 2026 (8 artistes émergents en live)',
                        'speakers' => 'Sélection SIMA Live'
                    ],
                ]
            ],
            'samedi' => [
                'date' => 'Samedi 25 Avril 2026',
                'sessions' => [
                    [
                        'time' => '10h00 - 12h00',
                        'room' => 'Grande Scène',
                        'tag' => 'Table Ronde Finance',
                        'title' => 'Financements bancaires et fonds d\'investissement dans les industries culturelles',
                        'speakers' => 'Représentants BAD, Banques partenaires'
                    ],
                    [
                        'time' => '14h00 - 16h00',
                        'room' => 'Espace Masterclass',
                        'tag' => 'Remise Certificats',
                        'title' => 'Restitution des ateliers BOOST & Remise des certifications professionnelles',
                        'speakers' => 'Formateurs BOOST by SIMA'
                    ],
                    [
                        'time' => '16h30 - 18h00',
                        'room' => 'Grande Scène',
                        'tag' => 'Clôture',
                        'title' => 'Cérémonie de clôture et publication de la feuille de route SIMA 2027',
                        'speakers' => 'Comité d\'Organisation SIMA'
                    ],
                    [
                        'time' => '20h00 - 23h30',
                        'room' => 'Palais de la Culture',
                        'tag' => 'Gala & Concert',
                        'title' => 'Soirée de Gala SIMA 2026 & Concert de prestige',
                        'speakers' => 'Headliners Africains'
                    ],
                ]
            ]
        ];

        return view('home', compact('pillars', 'speakers', 'stats', 'entities', 'scheduleDays'));
    }
}

