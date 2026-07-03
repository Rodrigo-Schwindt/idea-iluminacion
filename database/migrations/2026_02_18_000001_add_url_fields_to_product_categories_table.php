<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('custom_url')->nullable()->after('custom_image');
            $table->string('custom1_url')->nullable()->after('custom1_image');
            $table->string('custom2_url')->nullable()->after('custom2_image');
        });
    }

    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn(['custom_url', 'custom1_url', 'custom2_url']);
        });
    }
};
