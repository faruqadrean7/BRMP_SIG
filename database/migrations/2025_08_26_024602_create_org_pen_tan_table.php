<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('org_pen_tan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_opt');
            $table->json('menyerang_tanaman')->nullable();
            $table->enum('jenis', ['Hama', 'Penyakit', 'Gulma', 'Vertebrata']);
            $table->text('kultur')->nullable();
            $table->text('gejala')->nullable();
            $table->text('kimiawi')->nullable();
            $table->text('hayati')->nullable();
            $table->text('fisik_mekanis')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('org_pen_tan');
    }
};
