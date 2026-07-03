<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            // Datos del producto al momento de la compra
            $table->string('product_code');
            $table->string('product_name');
            $table->string('product_image')->nullable();
            
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2); // Precio unitario
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->decimal('subtotal', 10, 2); // quantity * unit_price
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total', 10, 2); // subtotal - discount_amount
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};