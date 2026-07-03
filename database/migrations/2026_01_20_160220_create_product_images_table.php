<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('pimcore_image_id')->nullable();
            $table->string('image_url'); 
            $table->string('filename')->nullable();
            $table->integer('order')->default(0); 
            $table->string('type')->default('gallery'); 
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};