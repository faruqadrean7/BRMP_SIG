<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tab_bulan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bulan');
            $table->integer('angka_bulan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tab_bulan');
    }
};

