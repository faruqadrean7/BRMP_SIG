<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
Schema::create('tab_kabupaten', function (Blueprint $table) {
    $table->id(); // BIGINT UNSIGNED PK
    $table->unsignedBigInteger('tab_provinsi_id');
    $table->foreign('tab_provinsi_id')->references('id')->on('tab_provinsi')->onDelete('cascade');

    $table->string('nama_kabupaten');
    $table->decimal('latitude', 10, 8)->nullable();
    $table->decimal('longitude', 11, 8)->nullable();
    $table->string('kode_kabupaten', 10)->nullable();
    $table->text('deskripsi')->nullable();
    $table->integer('zoom_level')->default(12);
    $table->timestamps();
    $table->softDeletes();
});
    }

    public function down()
    {
        Schema::dropIfExists('tab_kabupaten');
    }
};
