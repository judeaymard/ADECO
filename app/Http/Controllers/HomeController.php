<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 3 Piliers Officiels
        $pillars = [
            [
                'id' => '01',
                'title' => 'Connecter',
                'description' => 'Mettre en relation artistes, producteurs et décideurs.',
                'link' => '#speakers',
                'link_text' => 'Découvrir le réseau'
            ],
            [
                'id' => '02',
                'title' => 'Accélérer',
                'description' => 'Donner de la vitesse aux projets et aux talents.',
                'link' => '#programme',
                'link_text' => 'Voir les opportunités'
            ],
            [
                'id' => '03',
                'title' => 'Transformer',
                'description' => 'Bâtir une industrie musicale africaine solide et influente.',
                'link' => '#entites',
                'link_text' => 'Comprendre notre vision'
            ],
        ];

        // 8 Speakers Officiels extraits du site original avec images haute fidélité
        $speakers = [
            [
                'id' => '01',
                'name' => 'HIRO',
                'role' => 'Artiste / Producteur',
                'country' => 'RDC / France',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/IMG_7592_Vnf6nYBup.webp'
            ],
            [
                'id' => '02',
                'name' => 'Lionel Talon',
                'role' => 'Promoteur Centre Communautaire EYA · WELOVEEYA Festival · Président Fondation EYA · Dir. EYA Record Limited',
                'country' => 'Bénin',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/WhatsApp-Image-2026-11-09-at-09.44.42_SnNLg2X-e.webp'
            ],
            [
                'id' => '03',
                'name' => 'Marc-André NIANG',
                'role' => 'Directeur Général · Warner Music Africa',
                'country' => 'Afrique de l\'Ouest',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/marc-andre_LLmUBJW9n.webp'
            ],
            [
                'id' => '04',
                'name' => 'Pit Baccardi',
                'role' => 'Co-fondateur du SIMA · Artiste interprète · Producteur',
                'country' => 'Cameroun / France',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/WhatsApp-Image-2026-10-30-at-13.53.15_pH1Ep9W8W.webp'
            ],
            [
                'id' => '05',
                'name' => 'Salif TRAORÉ (A\'Salfo)',
                'role' => 'PDG de GAOU Productions · Commissaire Général du FEMUA',
                'country' => 'Côte d\'Ivoire',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/WhatsApp-Image-2026-10-28-at-14.32.43.jpeg_dTKKw6dhQ.webp'
            ],
            [
                'id' => '06',
                'name' => 'Suspect 95',
                'role' => 'Artiste interprète & Auteur',
                'country' => 'Côte d\'Ivoire',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/EG-sus__fd4sbWLQ.webp'
            ],
            [
                'id' => '07',
                'name' => 'TIAKOLA',
                'role' => 'Artiste interprète & Compositeur',
                'country' => 'Congo / France',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/Copy-of-04B_HAcfTPLPz.webp'
            ],
            [
                'id' => '08',
                'name' => 'AL SOUARE',
                'role' => 'Journaliste culturel · Gérant de l\'agence NORD-SUD COMMUNICATION',
                'country' => 'Guinée / International',
                'avatar' => 'https://ik.imagekit.io/hd7ierhag/sima/speakers/Al-souare-Journaliste-culturel-Ge-rant-de-l-agence-NORD-SUD-COMMUNICATION__xoVV4agkS.webp'
            ],
        ];

        // Stats officielles exactes
        $stats = [
            ['value' => '+10 000', 'label' => 'Participants'],
            ['value' => '+300', 'label' => 'Experts'],
            ['value' => '+200', 'label' => 'Partenaires'],
            ['value' => '+50', 'label' => 'Pays'],
        ];

        // 4 Entités Officielles
        $entities = [
            [
                'id' => '01',
                'name' => 'Fondation SIMA',
                'badge' => 'Transmission',
                'desc' => 'Agir pour la transmission et l’inclusion.'
            ],
            [
                'id' => '02',
                'name' => 'Salon SIMA',
                'badge' => 'Le Marché',
                'desc' => 'Le rendez-vous de l’industrie musicale.'
            ],
            [
                'id' => '03',
                'name' => 'Boost by SIMA',
                'badge' => 'Académie',
                'desc' => 'Former et accélérer les talents.'
            ],
            [
                'id' => '04',
                'name' => 'Boost Event',
                'badge' => 'Expériences',
                'desc' => 'Créer des expériences qui rassemblent.'
            ],
        ];

        // Partenaires avec logos officiels ImageKit
        $partners = [
            ['name' => 'AGER ALIMENT', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/Artboard-11-copy-25_A4s2s7pQuN.webp'],
            ['name' => 'AMBASSADE DE FRANCE', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/Artboard-11-copy_ZTlhuMzZi.webp'],
            ['name' => 'BÉNIN', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/Artboard-11-copy-27_8ToGa0RUBi.webp'],
            ['name' => 'BOAD', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/Artboard-11-copy-11_508wZvlR8.webp'],
            ['name' => 'BUBEDRA', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/logoBubedra_ejYNy2gpS.webp'],
            ['name' => 'CASTEL BEER', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/Artboard-11-copy-20_taUIBQ561.webp'],
            ['name' => 'CELTIS', 'logo' => 'https://ik.imagekit.io/hd7ierhag/sima/partners/Artboard-11-copy-26_aD3K97bFD.webp'],
        ];

        return view('home', compact('pillars', 'speakers', 'stats', 'entities', 'partners'));
    }
}


