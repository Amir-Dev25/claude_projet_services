<?php

namespace Database\Seeders;

use App\Models\Commande;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommandeSeeder extends Seeder
{
    public function run(): void
    {
        $clients   = User::where('role', 'client')->get();
        $employees = User::where('role', 'employee')->get();
        $services  = Service::all();

        if ($clients->isEmpty() || $services->isEmpty()) {
            $this->command->error('❌ Clients ou services manquants. Exécutez UserSeeder et ServiceSeeder d\'abord.');
            return;
        }

        // Adresses réalistes marocaines
        $adresses = [
            '12 Rue Hassan II, Casablanca',
            '47 Bd Mohammed V, Rabat',
            '8 Av. des FAR, Casablanca',
            '23 Rue Ibn Khaldoun, Marrakech',
            '55 Quartier Maarif, Casablanca',
            '17 Hay Riad, Rabat',
            '3 Rue Chaouen, Fès',
            '91 Av. Bir Anzarane, Casablanca',
        ];

        // ── Commandes TERMINÉES (avec employee assigné) ───────────────────────
        $commandesTerminees = [
            [
                'client_id'   => $clients[0]->id,
                'service_id'  => $services->where('nom', 'Ménage à domicile')->first()?->id ?? $services[0]->id,
                'employee_id' => $employees[0]->id,
                'adresse'     => $adresses[0],
                'date_heure'  => now()->subDays(10)->setTime(9, 0),
                'statut'      => 'terminee',
                'notes'       => 'Nettoyage complet avant déménagement.',
            ],
            [
                'client_id'   => $clients[1]->id,
                'service_id'  => $services->where('nom', 'Cuisine à domicile')->first()?->id ?? $services[0]->id,
                'employee_id' => $employees[1]->id,
                'adresse'     => $adresses[1],
                'date_heure'  => now()->subDays(7)->setTime(11, 0),
                'statut'      => 'terminee',
                'notes'       => 'Repas pour 8 personnes, pas d\'alcool.',
            ],
            [
                'client_id'   => $clients[2]->id,
                'service_id'  => $services->where('nom', 'Livraison express')->first()?->id ?? $services[0]->id,
                'employee_id' => $employees[2]->id,
                'adresse'     => $adresses[2],
                'date_heure'  => now()->subDays(5)->setTime(14, 0),
                'statut'      => 'terminee',
                'notes'       => 'Livraison urgente de médicaments.',
            ],
        ];

        // ── Commandes EN COURS (avec employee assigné) ────────────────────────
        $commandesEnCours = [
            [
                'client_id'   => $clients[0]->id,
                'service_id'  => $services->where('nom', 'Garde d\'enfants')->first()?->id ?? $services[0]->id,
                'employee_id' => $employees[0]->id,
                'adresse'     => $adresses[3],
                'date_heure'  => now()->addHours(2),
                'statut'      => 'en_cours',
                'notes'       => 'Deux enfants de 3 et 6 ans, allergie aux noix.',
            ],
            [
                'client_id'   => $clients[1]->id,
                'service_id'  => $services->where('nom', 'Repassage')->first()?->id ?? $services[0]->id,
                'employee_id' => $employees[1]->id,
                'adresse'     => $adresses[4],
                'date_heure'  => now()->addHours(4),
                'statut'      => 'en_cours',
                'notes'       => 'Environ 20 chemises à repasser.',
            ],
        ];

        // ── Commandes EN ATTENTE (sans employee) ──────────────────────────────
        $commandesEnAttente = [
            [
                'client_id'   => $clients[2]->id,
                'service_id'  => $services->where('nom', 'Ménage à domicile')->first()?->id ?? $services[0]->id,
                'employee_id' => null,
                'adresse'     => $adresses[5],
                'date_heure'  => now()->addDays(2)->setTime(10, 0),
                'statut'      => 'en_attente',
                'notes'       => 'Accès par interphone, code 4521.',
            ],
            [
                'client_id'   => $clients[0]->id,
                'service_id'  => $services->where('nom', 'Jardinage')->first()?->id ?? $services[0]->id,
                'employee_id' => null,
                'adresse'     => $adresses[6],
                'date_heure'  => now()->addDays(3)->setTime(8, 0),
                'statut'      => 'en_attente',
                'notes'       => 'Grand jardin, prévoir le matériel.',
            ],
            [
                'client_id'   => $clients[1]->id,
                'service_id'  => $services->where('nom', 'Cuisine à domicile')->first()?->id ?? $services[0]->id,
                'employee_id' => null,
                'adresse'     => $adresses[7],
                'date_heure'  => now()->addDays(1)->setTime(12, 0),
                'statut'      => 'en_attente',
                'notes'       => null,
            ],
        ];

        // Insérer toutes les commandes
        $toutes = array_merge($commandesTerminees, $commandesEnCours, $commandesEnAttente);

        foreach ($toutes as $commande) {
            Commande::create($commande);
        }

        $this->command->info('✅ CommandeSeeder : ' . count($toutes) . ' commandes créées (3 terminées, 2 en cours, 3 en attente).');
    }
}
