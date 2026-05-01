<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Remplir la base de données avec des données de test.
     *
     * Ordre d'exécution IMPORTANT (respect des clés étrangères) :
     *  1. UserSeeder     → crée gérant, employés, clients
     *  2. ServiceSeeder  → crée les services disponibles
     *  3. EmployeeSeeder → lie chaque employé à un gérant + service
     *  4. CommandeSeeder → crée les commandes liées aux clients + services
     *  5. PaiementSeeder → crée les paiements liés aux commandes
     */
    public function run(): void
    {
        $this->command->info('🚀 Début du remplissage de la base de données...');
        $this->command->newLine();

        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            EmployeeSeeder::class,
            CommandeSeeder::class,
            PaiementSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('🎉 Base de données remplie avec succès ! Vous pouvez maintenant tester avec Postman.');
    }
}
