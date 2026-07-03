<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('codigo_agrupa', 50)->nullable()->after('code');
            $table->index('codigo_agrupa');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['codigo_agrupa']);
            $table->dropColumn('codigo_agrupa');
        });
    }
};