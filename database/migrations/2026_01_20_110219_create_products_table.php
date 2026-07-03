// database/migrations/xxxx_create_products_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            $table->string('pimcore_id')->unique(); 
            $table->string('code')->unique(); 
            $table->string('key')->nullable(); 
            $table->string('name')->nullable(); 
            $table->decimal('price', 10, 2)->nullable();
            $table->string('category')->nullable();
            $table->string('brand')->nullable();
            $table->json('pimcore_data')->nullable(); 
            
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->string('custom_image')->nullable();
            
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
            
            $table->index('code');
            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};