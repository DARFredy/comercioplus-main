<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersWithRolesSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario comerciante
        $comerciante = User::firstOrCreate(
            ['email' => 'comerciante@example.com'],
            [
                'name' => 'Comerciante Demo',
                'password' => Hash::make('12345678'),
                'role' => 'comerciante',
            ]
        );
        $comerciante->assignRole('comerciante');

        // Usuario cliente
        $cliente = User::firstOrCreate(
            ['email' => 'cliente@example.com'],
            [
                'name' => 'Cliente Demo',
                'password' => Hash::make('12345678'),
                'role' => 'cliente',
            ]
        );
        $cliente->assignRole('cliente');
    }
}
