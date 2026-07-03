<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->string('title1')->nullable()->after('content7');
            $table->string('title2')->nullable()->after('title1');
            $table->string('title3')->nullable()->after('title2');
            $table->string('title4')->nullable()->after('title3');
            $table->string('title5')->nullable()->after('title4');
            $table->string('title6')->nullable()->after('title5');
            $table->string('title7')->nullable()->after('title6');
            $table->string('wssp')->nullable()->after('title7');
        });
    }

    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropColumn([
                'title1',
                'title2',
                'title3',
                'title4',
                'title5',
                'title6',
                'title7',
                'wssp'
            ]);
        });
    }
};
