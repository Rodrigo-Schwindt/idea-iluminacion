<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('catalog_url')->nullable()->after('inspirational_image_url');
            $table->text('cad_url')->nullable()->after('catalog_url');
            $table->text('photometric_url')->nullable()->after('cad_url');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['catalog_url', 'cad_url', 'photometric_url']);
        });
    }
};
