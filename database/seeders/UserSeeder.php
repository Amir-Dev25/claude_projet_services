<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1 Gérant ──────────────────────────────────────────────────────────
        User::create([
            'name'     => 'Youssef Berrada',
            'email'    => 'gerant@domicile.ma',
            'password' => Hash::make('password123'),
            'role'     => 'gerant',
            'telephone'=> '0661234567',
            'adresse'  => 'Av. Mohammed V, Casablanca',
        ]);

        // ── 3 Employés ────────────────────────────────────────────────────────
        // (les liens avec le gérant sont faits dans EmployeeSeeder)
        User::create([
            'name'     => 'Karim Tazi',
            'email'    => 'karim@domicile.ma',
            'password' => Hash::make('password123'),
            'role'     => 'employee',
            'telephone'=> '0672345678',
            'adresse'  => 'Rue Zerktouni, Casablanca',
        ]);

        User::create([
            'name'     => 'Fatima Rachidi',
            'email'    => 'fatima@domicile.ma',
            'password' => Hash::make('password123'),
            'role'     => 'employee',
            'telephone'=> '0683456789',
            'adresse'  => 'Bd Anfa, Casablanca',
        ]);

        User::create([
            'name'     => 'Amine Saidi',
            'email'    => 'amine@domicile.ma',
            'password' => Hash::make('password123'),
            'role'     => 'employee',
            'telephone'=> '0694567890',
            'adresse'  => 'Rue Ibn Rochd, Casablanca',
        ]);

        // ── 3 Clients ─────────────────────────────────────────────────────────
        User::create([
            'name'     => 'Nadia Benali',
            'email'    => 'nadia@gmail.com',
            'password' => Hash::make('password123'),
            'role'     => 'client',
            'telephone'=> '0611112222',
            'adresse'  => 'Quartier Maarif, Casablanca',
        ]);

        User::create([
            'name'     => 'Hassan Ouali',
            'email'    => 'hassan@gmail.com',
            'password' => Hash::make('password123'),
            'role'     => 'client',
            'telephone'=> '0622223333',
            'adresse'  => 'Hay Riad, Rabat',
        ]);

        User::create([
            'name'     => 'Salma Idrissi',
            'email'    => 'salma@gmail.com',
            'password' => Hash::make('password123'),
            'role'     => 'client',
            'telephone'=> '0633334444',
            'adresse'  => 'Les Orangers, Rabat',
        ]);

        $this->command->info('✅ UserSeeder : 1 gérant, 3 employés, 3 clients créés.');
    }
}
