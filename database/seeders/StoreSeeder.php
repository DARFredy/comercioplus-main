<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener todos los usuarios con rol comerciante
        $users = User::where('role', 'comerciante')->get();

        foreach ($users as $user) {
            // Crear una tienda para cada comerciante
            Store::create([
                'user_id' => $user->id,
                'name' => 'Tienda de ' . $user->name,
                'slug' => 'tienda-' . $user->id,
                'description' => 'Tienda de ejemplo',
                'direccion' => 'Dirección de ejemplo',
                'logo' => null,
                'cover_image' => null,
                'primary_color' => '#FF6000',
                'is_active' => true,
                'categoria_principal' => 'sin_categoria',
            ]);
        }
    }
}
