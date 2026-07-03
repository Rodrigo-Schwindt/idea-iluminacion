<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cliente_download', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('download_id')->constrained('downloads')->onDelete('cascade');
            $table->integer('download_count')->default(0); 
            $table->timestamp('last_downloaded_at')->nullable(); 
            $table->timestamps();
            
            $table->unique(['cliente_id', 'download_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cliente_download');
    }
};