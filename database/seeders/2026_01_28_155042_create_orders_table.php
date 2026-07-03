<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // 00001203
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            
            // Totales
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('iva', 10, 2);
            $table->decimal('total', 10, 2);
            
            // Información de entrega
            $table->enum('delivery_type', ['retiro', 'reparto', 'convenir'])->nullable();
            $table->text('message')->nullable();
            $table->enum('payment_method', ['mercadopago', 'transferencia', 'efectivo'])->nullable();
            $table->string('attachment')->nullable(); // Ruta del archivo adjunto
            
            // Dirección de entrega (copia de cliente al momento de compra)
            $table->string('delivery_address')->nullable();
            $table->string('delivery_postal_code')->nullable();
            
            // Estado y fechas
            $table->enum('status', ['pendiente', 'proceso', 'enviado', 'entregado', 'cancelado'])->default('pendiente');
            $table->date('purchase_date'); // Fecha de compra
            $table->date('delivery_date')->nullable(); // Fecha de entrega (la pone admin)
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};