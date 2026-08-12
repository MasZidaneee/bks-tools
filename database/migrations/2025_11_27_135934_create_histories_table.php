<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // user yang memproses
            $table->string('filename');                       // nama file asli
            $table->json('ia_pages')->nullable();             // halaman IA
            $table->json('laporan_pages')->nullable();        // halaman laporan
            $table->json('result_files')->nullable();         // link download hasil
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('histories');
    }
};