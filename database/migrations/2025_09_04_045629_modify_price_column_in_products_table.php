<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Solo modifica la columna 'price' si la tabla ya existe
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('price', 15, 2)->change();
            });
        }
    }

    public function down(): void
    {
        // Revertir el cambio si lo deseas
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('price', 10, 2)->change();
            });
        }
    }
};

