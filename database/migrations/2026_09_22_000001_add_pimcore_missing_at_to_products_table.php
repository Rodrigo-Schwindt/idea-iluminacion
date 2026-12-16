<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->timestamp('pimcore_missing_at')->nullable()->after('last_sync_at');
            $table->index('pimcore_missing_at');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['pimcore_missing_at']);
            $table->dropColumn('pimcore_missing_at');
        });
    }
};
