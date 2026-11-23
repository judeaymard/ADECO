<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function formations()
    {
        $formations = [
            [
                'id' => 1,
                'title' => 'Management d\'Artistes & Stratégie de Carrière 360°',
                'badge' => 'BOOST PRO',
                'duration' => '2 Jours (14 heures)',
                'level' => 'Intermédiaire à Avancé',
                'price' => '50 000 FCFA',
                'description' => 'Maîtrisez la gestion quotidienne d\'un artiste : négociation de contrats de tournées, relations presse, gestion d\'image, planning de sortie et pilotage financier.',
                'trainer' => 'Directeur de Label International',
                'topics' => ['Contrats & Droit à l\'image', 'Stratégie de Release', 'Touring & Booking', 'Financement de projets']
            ],
            [
                'id' => 2,
                'title' => 'Distribution Digitale, Pitching Playlist & Monétisation Streaming',
                'badge' => 'BOOST DIGITAL',
                'duration' => '1 Jour (7 heures)',
                'level' => 'Tous niveaux',
                'price' => '35 000 FCFA',
                'description' => 'Comprendre le fonctionnement des DSPs (Spotify, Apple Music, Boomplay, Audiomack), optimiser les métadonnées ISRC/ISWC et pitcher efficacement aux curateurs de playlists.',
                'trainer' => 'Spécialiste DSP & Distribution',
                'topics' => ['Métadonnées & Ingestion', 'Pitch Spotify/Apple', 'YouTube Content ID', 'TikTok Music Strategy']
            ],
            [
                'id' => 3,
                'title' => 'Production Musicale, Beatmaking & Mixage aux Standards Mondiaux',
                'badge' => 'BOOST STUDIO',
                'duration' => '2 Jours (14 heures)',
                'level' => 'Avancé',
                'price' => '60 000 FCFA',
                'description' => 'Session studio intensive axée sur le beatmaking contemporain (Afrobeats, Amapiano, Coupé-Décalé), le traitement vocal, l\'égalisation et les normes LUFS pour le streaming.',
                'trainer' => 'Producteur multi-platine',
                'topics' => ['Design Sonore & Rythmique', 'Vocal Production & Autotune', 'Mixage In-The-Box', 'Mastering pour DSPs']
            ],
            [
                'id' => 4,
                'title' => 'Droit d\'Auteur, Sociétés de Gestion Collective & Synchronisation',
                'badge' => 'BOOST JURIDIQUE',
                'duration' => '1 Jour (7 heures)',
                'level' => 'Professionnel',
                'price' => '45 000 FCFA',
                'description' => 'Tout savoir sur le rôle du BURIDA et des sociétés soeurs (SACEM, BMI), la perception des droits d\'auteur à l\'international et les opportunités de synchro pour le cinéma et la publicité.',
                'trainer' => 'Juriste spécialisé Propriété Intellectuelle',
                'topics' => ['Droits patrimoniaux & moraux', 'Perception internationale', 'Contrats de Synchro', 'Clearance d\'échantillons (Samples)']
            ],
        ];

        return view('formations', compact('formations'));
    }

    public function programme()
    {
        return view('programme');
    }

    public function speakers()
    {
        return view('speakers');
    }

    public function reservations(Request $request)
    {
        $code = $request->input('code');
        $registration = null;

        if ($code) {
            $registration = Registration::where('registration_code', strtoupper(trim($code)))
                ->orWhere('email', trim($code))
                ->first();
        }

        return view('reservations', compact('registration', 'code'));
    }

    public function identifiantPerdu()
    {
        return view('identifiant-perdu');
    }

    public function confidentialite()
    {
        return view('confidentialite');
    }
}

