<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function create()
    {
        $passes = [
            [
                'id' => 'etudiant',
                'name' => 'Pass Étudiant & Jeune Créateur',
                'price' => 10000,
                'price_label' => '10 000 FCFA',
                'description' => 'Idéal pour les étudiants en art/musique et les jeunes artistes en début de carrière.',
                'features' => [
                    'Accès aux Conférences & Panels',
                    'Accès à l\'espace Showcase SIMA Live',
                    'Kit d\'accueil digital du participant',
                    'Attestation de présence'
                ]
            ],
            [
                'id' => 'professionnel',
                'name' => 'Pass Professionnel (Recommandé)',
                'price' => 35000,
                'price_label' => '35 000 FCFA',
                'description' => 'Pour managers, producteurs, artistes confirmés, tourneurs et professionnels de l\'écosystème.',
                'features' => [
                    'Accès complet au Marché Professionnel & Stands',
                    'Accès prioritaire à toutes les Conférences',
                    'Accès à l\'Espace Lounge B2B & Networking',
                    'Inscription dans l\'annuaire officiel des participants',
                    'Accès aux Showcases SIMA Live'
                ]
            ],
            [
                'id' => 'vip',
                'name' => 'Pass VIP & All Access',
                'price' => 75000,
                'price_label' => '75 000 FCFA',
                'description' => 'Expérience exclusive, networking privilégié avec les intervenants et accès aux réceptions privées.',
                'features' => [
                    'Tous les avantages du Pass Professionnel',
                    'Accès au salon VIP avec buffet & boissons',
                    'Invitation officielle à la Soirée de Gala SIMA 2026',
                    'Sièges réservés aux premiers rangs des plénières',
                    '1 Masterclass BOOST by SIMA incluse'
                ]
            ],
            [
                'id' => 'exposant',
                'name' => 'Pack Exposant B2B',
                'price' => 250000,
                'price_label' => '250 000 FCFA',
                'description' => 'Pour labels, distributeurs, régies publicitaires, médias et institutions voulant un stand dédié.',
                'features' => [
                    'Stand d\'exposition aménagé de 9m² au Marché SIMA',
                    '3 Accréditations All Access pour votre équipe',
                    'Logo sur le guide officiel et les écrans du salon',
                    'Session de pitch de 15 minutes sur la scène B2B',
                    'Accès illimité au Lounge VIP'
                ]
            ]
        ];

        return view('inscription', compact('passes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pass_type' => 'required|string',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'country' => 'required|string|max:100',
            'organization' => 'nullable|string|max:150',
            'job_title' => 'nullable|string|max:150',
            'selected_sessions' => 'nullable|array',
        ]);

        // Détermination du montant selon le pass
        $priceMap = [
            'etudiant' => 10000,
            'professionnel' => 35000,
            'vip' => 75000,
            'exposant' => 250000,
        ];

        $totalAmount = $priceMap[$validated['pass_type']] ?? 35000;

        $registration = Registration::create([
            'registration_code' => Registration::generateCode(),
            'pass_type' => $validated['pass_type'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'country' => $validated['country'],
            'organization' => $validated['organization'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'selected_sessions' => $validated['selected_sessions'] ?? [],
            'total_amount' => $totalAmount,
            'status' => 'confirmed',
        ]);

        return redirect()->route('reservations', ['code' => $registration->registration_code])
            ->with('success', 'Félicitations ! Votre inscription au SIMA 2026 a été enregistrée avec succès. Voici votre pass et votre récapitulatif.');
    }

    public function recover(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $registration = Registration::where('email', trim($request->input('email')))->latest()->first();

        if ($registration) {
            return redirect()->route('reservations', ['code' => $registration->registration_code])
                ->with('success', 'Identifiant retrouvé pour cette adresse email : ' . $registration->registration_code);
        }

        return back()->with('error', 'Aucune inscription trouvée pour l\'adresse email indiquée. Veuillez vérifier ou vous inscrire.');
    }
}

