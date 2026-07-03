<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('pimcore_image_url')->nullable()->after('brand');
            $table->string('pimcore_image_filename')->nullable()->after('pimcore_image_url');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['pimcore_image_url', 'pimcore_image_filename']);
        });
    }
};