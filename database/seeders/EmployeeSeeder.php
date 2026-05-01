<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer le gérant et les employés créés dans UserSeeder
        $gerant    = User::where('role', 'gerant')->first();
        $employees = User::where('role', 'employee')->get();
        $services  = Service::all();

        if ($gerant === null) {
            $this->command->error('❌ Aucun gérant trouvé. Vérifiez que UserSeeder a été exécuté.');
            return;
        }

        if ($employees->isEmpty()) {
            $this->command->error('❌ Aucun employé trouvé. Vérifiez que UserSeeder a été exécuté.');
            return;
        }

        // Données spécifiques à chaque employé
        $employeeData = [
            [
                'specialite'   => 'Ménage & Repassage',
                'service_id'   => $services->where('nom', 'Ménage à domicile')->first()?->id ?? $services->first()?->id,
                'disponible'   => true,
                'note_moyenne' => 4.8,
            ],
            [
                'specialite'   => 'Garde d\'enfants & Cuisine',
                'service_id'   => $services->where('nom', 'Garde d\'enfants')->first()?->id ?? $services->first()?->id,
                'disponible'   => true,
                'note_moyenne' => 4.5,
            ],
            [
                'specialite'   => 'Livraison & Courses',
                'service_id'   => $services->where('nom', 'Livraison express')->first()?->id ?? $services->first()?->id,
                'disponible'   => false,
                'note_moyenne' => 4.2,
            ],
        ];

        foreach ($employees as $index => $employee) {
            $data = $employeeData[$index] ?? $employeeData[0];

            Employee::create([
                'user_id'     => $employee->id,
                'gerant_id'   => $gerant->id,
                'service_id'  => $data['service_id'],
                'specialite'  => $data['specialite'],
                'disponible'  => $data['disponible'],
                'note_moyenne'=> $data['note_moyenne'],
            ]);
        }

        $this->command->info('✅ EmployeeSeeder : ' . $employees->count() . ' employés liés au gérant.');
    }
}
