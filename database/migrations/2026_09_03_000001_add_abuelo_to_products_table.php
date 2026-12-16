<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('abuelo_folder', 255)->nullable()->after('product_folder');
            $table->boolean('is_abuelo')->default(false)->after('abuelo_folder');
            $table->index('abuelo_folder');
            $table->index('is_abuelo');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['abuelo_folder']);
            $table->dropIndex(['is_abuelo']);
            $table->dropColumn(['abuelo_folder', 'is_abuelo']);
        });
    }
};
