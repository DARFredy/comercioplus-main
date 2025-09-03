<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            
            // Relación con usuarios
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Información de la tienda
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('direccion')->nullable();
            
            // Imágenes
            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('background')->nullable(); // nueva columna opcional
            
            // Colores y estado
            $table->string('primary_color')->default('#FF6000');
            $table->boolean('is_active')->default(true);
            
            // Categoría principal con valor por defecto
            $table->string('categoria_principal')->default('sin_categoria');
            
            // Fechas de creación y actualización
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stores');
    }
};
