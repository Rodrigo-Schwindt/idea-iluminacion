<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('inspirations', function (Blueprint $table) {
            $table->string('order', 3)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('inspirations', function (Blueprint $table) {
            $table->integer('order')->nullable()->change();
        });
    }
};