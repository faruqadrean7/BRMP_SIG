<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
Schema::create('tab_kecamatan', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->unsignedBigInteger('tab_kabupaten_id'); // ganti foreignId()
    $table->string('nama_kecamatan');
    $table->decimal('latitude', 10, 8)->nullable();
    $table->decimal('longitude', 11, 8)->nullable();
    $table->decimal('ip_lahan', 4, 2)->nullable();
    $table->decimal('kdr_p', 4, 2)->nullable();
    $table->decimal('kdr_c', 4, 2)->nullable();
    $table->decimal('kdr_k', 4, 2)->nullable();
    $table->decimal('ktk', 4, 2)->nullable();
    $table->json('bulan_hujan_id')->nullable();
    $table->json('rek_waktu_tanam_id')->nullable();
    $table->uuid('kom_kedelai_id')->nullable();
    $table->uuid('kom_kacang_tanah_id')->nullable();
    $table->uuid('kom_kacang_hijau_id')->nullable();
    $table->integer('zoom_level')->default(14);
    $table->timestamps();
    $table->softDeletes();

    $table->foreign('tab_kabupaten_id')
          ->references('id')
          ->on('tab_kabupaten')
          ->onDelete('cascade');
});

    }

    public function down()
    {
        Schema::dropIfExists('tab_kecamatan');
    }
};
