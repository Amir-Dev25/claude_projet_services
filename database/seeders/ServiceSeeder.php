<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nom'         => 'Ménage à domicile',
                'description' => 'Nettoyage complet de votre domicile : sols, surfaces, sanitaires, cuisine et salons. Service professionnel garanti.',
                'prix'        => 150.00,
                'categorie'   => 'Nettoyage',
                'image'       => 'menage.jpg',
                'disponible'  => true,
            ],
            [
                'nom'         => 'Garde d\'enfants',
                'description' => 'Service de garde et d\'encadrement pour enfants de 1 à 12 ans. Personnel qualifié et de confiance.',
                'prix'        => 80.00,
                'categorie'   => 'Garde',
                'image'       => 'garde_enfants.jpg',
                'disponible'  => true,
            ],
            [
                'nom'         => 'Cuisine à domicile',
                'description' => 'Préparation de repas sains et équilibrés à votre domicile selon vos préférences culinaires.',
                'prix'        => 200.00,
                'categorie'   => 'Cuisine',
                'image'       => 'cuisine.jpg',
                'disponible'  => true,
            ],
            [
                'nom'         => 'Livraison express',
                'description' => 'Service de livraison rapide de vos achats, colis et courses à votre adresse.',
                'prix'        => 50.00,
                'categorie'   => 'Livraison',
                'image'       => 'livraison.jpg',
                'disponible'  => true,
            ],
            [
                'nom'         => 'Repassage',
                'description' => 'Repassage soigneux de vos vêtements et linge de maison à domicile.',
                'prix'        => 100.00,
                'categorie'   => 'Nettoyage',
                'image'       => 'repassage.jpg',
                'disponible'  => true,
            ],
            [
                'nom'         => 'Jardinage',
                'description' => 'Entretien de jardin, taille de haies, arrosage et aménagement paysager.',
                'prix'        => 180.00,
                'categorie'   => 'Extérieur',
                'image'       => 'jardinage.jpg',
                'disponible'  => false,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        $this->command->info('✅ ServiceSeeder : ' . count($services) . ' services créés.');
    }
}
