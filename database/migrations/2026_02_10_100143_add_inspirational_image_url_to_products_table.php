<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Se agrega como string y nullable por si no todos los productos tienen esta imagen
            // Lo ideal es colocarlo después de 'is_active' para mantener el orden del modelo
            $table->string('inspirational_image_url')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('inspirational_image_url');
        });
    }
};