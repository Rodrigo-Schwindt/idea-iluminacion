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
        Schema::table('product_categories', function (Blueprint $table) {
            // Agregamos los campos de imagen para el carrusel después de custom5_image
            $table->string('custom_imageca1')->nullable()->after('custom5_image');
            $table->string('custom_imageca2')->nullable()->after('custom_imageca1');
            $table->string('custom_imageca3')->nullable()->after('custom_imageca2');
            $table->string('custom_imageca4')->nullable()->after('custom_imageca3');
            $table->string('custom_imageca5')->nullable()->after('custom_imageca4');
            $table->string('custom_imageca6')->nullable()->after('custom_imageca5');
            $table->string('custom_imageca7')->nullable()->after('custom_imageca6');
            $table->string('custom_imageca8')->nullable()->after('custom_imageca7');
            $table->string('custom_imageca9')->nullable()->after('custom_imageca8');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn([
                'custom_imageca1',
                'custom_imageca2',
                'custom_imageca3',
                'custom_imageca4',
                'custom_imageca5',
                'custom_imageca6',
                'custom_imageca7',
                'custom_imageca8',
                'custom_imageca9',
            ]);
        });
    }
};