<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('deteksi_hama', function (Blueprint $table) {
            $table->id();
            $table->string('gambar_path');
            $table->string('hasil_deteksi')->nullable();
            $table->decimal('confidence_score', 5, 4)->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'needs_review'])->default('pending');
            $table->json('ai_response')->nullable();
            $table->string('user_location')->nullable();
            $table->uuid('org_pen_tan_id')->nullable();
            $table->timestamps();
            
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('deteksi_hama');
    }
};
