<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('oculto_por_jerarquia')->default(false)->after('is_active');
            $table->index('oculto_por_jerarquia');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['oculto_por_jerarquia']);
            $table->dropColumn('oculto_por_jerarquia');
        });
    }
};
