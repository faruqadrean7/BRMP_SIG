<?php

// 4. create_tab_bulan_table.php (Diperbaiki)
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tab_bulan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bulan');
            $table->integer('angka_bulan');
            $table->timestamps();
            $table->softDeletes();
        });

        // Pivot table untuk many-to-many dengan kecamatan
        Schema::create('kecamatan_bulan_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('tab_kecamatan_id');
            $table->unsignedBigInteger('tab_bulan_id');
            $table->string('tipe')->nullable(); // bulan_hujan, bulan_kering, dll
            $table->timestamps();

            $table->foreign('tab_kecamatan_id')->references('id')->on('tab_kecamatan')->onDelete('cascade');
            $table->foreign('tab_bulan_id')->references('id')->on('tab_bulan')->onDelete('cascade');
            $table->unique(['tab_kecamatan_id', 'tab_bulan_id', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kecamatan_bulan_pivot');
        Schema::dropIfExists('tab_bulan');
    }
};