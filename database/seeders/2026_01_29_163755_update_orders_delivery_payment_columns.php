<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Cambiar delivery_type a VARCHAR más grande
            $table->string('delivery_type', 255)->change();
            
            // Cambiar payment_method a VARCHAR más grande
            $table->string('payment_method', 255)->change();
            
            // Agregar columnas para los IDs (opcional pero recomendado)
            $table->string('delivery_type_id', 50)->nullable()->after('delivery_type');
            $table->string('payment_method_id', 50)->nullable()->after('payment_method');
            
            // Agregar costo de entrega
            $table->decimal('delivery_cost', 10, 2)->default(0)->after('iva');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_type_id', 'payment_method_id', 'delivery_cost']);
        });
    }
};