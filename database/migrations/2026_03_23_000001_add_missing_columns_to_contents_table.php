<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Migrations\Blueprint as MigrationBlueprint;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            if (!Schema::hasColumn('contents', 'content4')) {
                $table->text('content4')->nullable()->after('content3');
            }
            if (!Schema::hasColumn('contents', 'content6')) {
                $table->text('content6')->nullable()->after('content5');
            }
            if (!Schema::hasColumn('contents', 'content7')) {
                $table->text('content7')->nullable()->after('content6');
            }
            if (!Schema::hasColumn('contents', 'proyecto_id')) {
                $table->unsignedBigInteger('proyecto_id')->nullable()->after('order');
            }
            if (!Schema::hasColumn('contents', 'tipo')) {
                $table->string('tipo')->nullable()->after('proyecto_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumnIfExists('content4');
            $table->dropColumnIfExists('content6');
            $table->dropColumnIfExists('content7');
            $table->dropColumnIfExists('proyecto_id');
            $table->dropColumnIfExists('tipo');
        });
    }
};
