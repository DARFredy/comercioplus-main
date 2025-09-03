<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener todos los usuarios con rol "comerciante" y sus tiendas
        $merchants = User::where('role', 'comerciante')->with('store')->get();

        // Obtener todas las categorías
        $categories = Category::all();

        if ($merchants->count() === 0 || $categories->count() === 0) {
            $this->command->info('No hay comerciantes o categorías para asignar productos.');
            return;
        }

        foreach ($merchants as $merchant) {
            $store = $merchant->store;

            if (!$store) {
                $this->command->info("El comerciante {$merchant->name} no tiene tienda, se omite.");
                continue;
            }

            foreach ($categories as $category) {
                Product::create([
                    'name' => 'Producto de ejemplo para ' . $category->name,
                    'description' => 'Descripción detallada del producto para la categoría ' . $category->name,
                    'price' => rand(1000, 10000) / 100,
                    'stock' => rand(1, 100),
                    'image' => null,
                    'category_id' => $category->id,
                    'offer' => (bool) rand(0, 1),
                    'average_rating' => rand(0, 50) / 10,
                    'user_id' => $merchant->id,
                    'store_id' => $store->id, // ⚡ Aquí se asegura que tenga tienda
                ]);
            }
        }
    }
}
