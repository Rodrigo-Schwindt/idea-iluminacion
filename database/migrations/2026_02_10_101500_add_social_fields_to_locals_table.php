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
        Schema::table('locals', function (Blueprint $table) {
            // Los agregamos como nullable por si algún local no tiene redes
            $table->string('mail')->nullable()->after('latitud');
            $table->string('insta')->nullable()->after('mail');
            $table->string('web')->nullable()->after('insta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locals', function (Blueprint $table) {
            $table->dropColumn(['mail', 'insta', 'web']);
        });
    }
};