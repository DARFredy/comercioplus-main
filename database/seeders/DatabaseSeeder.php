<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Orden importante:
        // 1️⃣ Roles
        // 2️⃣ Usuarios (con roles asignados)
        // 3️⃣ Categorías
        // 4️⃣ Tiendas (Store)
        // 5️⃣ Productos (Product)

        $this->call([
            RolesSeeder::class,
            UsersWithRolesSeeder::class,
            CategorySeeder::class,
            StoreSeeder::class,       // Seeder de tiendas
            ProductSeeder::class,     // Productos vinculados a la tienda
        ]);
    }
}
