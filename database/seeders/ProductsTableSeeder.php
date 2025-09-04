<?php
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use App\Models\Store;
use App\Models\Category;

return new class extends Seeder {
    public function run() {
        $user = User::first(); // Ejemplo: primer usuario
        $store = $user->store; // La tienda del usuario
        $category = Category::first(); // Primera categoría

        Product::create([
            'name' => 'Producto de prueba',
            'price' => 9999.99,
            'description' => 'Descripción de prueba',
            'image' => null,
            'category_id' => $category->id,
            'store_id' => $store->id,
            'user_id' => $user->id,
            'stock' => 10,
        ]);
    }
};

