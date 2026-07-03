<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            
       
            $table->string('category_banner')->nullable();
            $table->string('category_title')->nullable();
            $table->text('category_description')->nullable();
            
         
            $table->string('custom_title')->nullable();
            $table->text('custom_description')->nullable();
            $table->text('custom_description1')->nullable();
            $table->text('custom_description2')->nullable();
            $table->string('custom_image')->nullable();
            
          
            $table->string('buddy_title')->nullable();
            $table->string('buddy_image')->nullable();
            $table->string('buddy_image2')->nullable();
            $table->string('buddy_title2')->nullable();
            $table->text('buddy_description')->nullable();
            
            $table->string('buddy2_title')->nullable();
            $table->string('buddy2_image')->nullable();
            $table->string('buddy2_image2')->nullable();
            $table->string('buddy2_title2')->nullable();
            $table->text('buddy2_description')->nullable();
            
            $table->string('buddy3_title')->nullable();
            $table->string('buddy3_image')->nullable();
            $table->string('buddy3_image2')->nullable();
            $table->string('buddy3_title2')->nullable();
            $table->text('buddy3_description')->nullable();
            
            
            $table->string('custom1_title')->nullable();
            $table->text('custom1_description')->nullable();
            $table->string('custom1_image')->nullable();
            
            $table->string('custom2_title')->nullable();
            $table->text('custom2_description')->nullable();
            $table->string('custom2_image')->nullable();
            
            $table->string('custom3_title')->nullable();
            $table->text('custom3_description')->nullable();
            $table->string('custom3_image')->nullable();
            
            $table->string('custom4_image')->nullable();
            $table->string('custom5_image')->nullable();
            
            
            $table->string('download')->nullable();
            $table->string('download2')->nullable();
            $table->string('download3')->nullable();
            $table->string('download4')->nullable();
            
           
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('product_categories')->insert([
            ['name' => 'XENIA', 'slug' => 'xenia', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'FREDO', 'slug' => 'fredo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'ABO', 'slug' => 'abo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BUDDY', 'slug' => 'buddy', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'WIPI', 'slug' => 'wipi', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};