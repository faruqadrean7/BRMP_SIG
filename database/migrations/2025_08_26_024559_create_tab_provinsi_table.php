<?php

// 1. Migration: create_tab_provinsi_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tab_provinsi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_provinsi');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('kode_provinsi', 10)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('ibu_kota')->nullable();
            $table->integer('zoom_level')->default(10);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tab_provinsi');
    }
};