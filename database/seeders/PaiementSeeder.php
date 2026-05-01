<?php

namespace Database\Seeders;

use App\Models\Commande;
use App\Models\Paiement;
use Illuminate\Database\Seeder;

class PaiementSeeder extends Seeder
{
    public function run(): void
    {
        // On paie uniquement les commandes TERMINÉES ou EN COURS
        $commandes = Commande::whereIn('statut', ['terminee', 'en_cours'])->get();

        if ($commandes->isEmpty()) {
            $this->command->error('❌ Aucune commande éligible. Exécutez CommandeSeeder d\'abord.');
            return;
        }

        $methodes = ['cash', 'en_ligne', 'virement'];

        foreach ($commandes as $commande) {
            // Déterminer le montant selon le service
            $montant = $commande->service?->prix ?? 100.00;

            // Les commandes terminées sont payées, les en_cours peuvent être en attente
            $statutPaiement = ($commande->statut === 'terminee') ? 'paye' : 'en_attente';

            // Choisir une méthode de paiement réaliste
            $methode = $methodes[array_rand($methodes)];

            // Date de paiement : pour les payés, c'est la date de la commande + quelques heures
            $datePaiement = ($statutPaiement === 'paye')
                ? $commande->date_heure->addHours(rand(1, 3))
                : null;

            Paiement::create([
                'commande_id'   => $commande->id,
                'montant'       => $montant,
                'methode'       => $methode,
                'statut'        => $statutPaiement,
                'date_paiement' => $datePaiement,
                'reference'     => 'PAY-' . strtoupper(uniqid()),
            ]);
        }

        $this->command->info('✅ PaiementSeeder : ' . $commandes->count() . ' paiements créés.');
    }
}
