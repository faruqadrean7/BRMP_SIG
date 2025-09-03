📂 Daftar Lengkap
🔹 1. Tabel / Migration (database/migrations)

create_tab_provinsi_table → tab_provinsi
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

create_tab_bulan_table → tab_bulan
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



create_tab_kabupaten_table → tab_kabupaten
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


create_tab_kecamatan_table → tab_kecamatan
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


create_kom_kacang_tanah_table → kom_kacang_tanah
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kom_kacang_tanah', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->decimal('provitas', 3, 2)->nullable();
            $table->json('opt_id')->nullable();
            $table->json('varietas_kacang_tanah_id')->nullable();
            $table->tinyInteger('pot_peningkatan_judgement')->nullable();
            $table->decimal('nilai_potensi', 3, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kom_kacang_tanah');
    }
};

create_kom_kedelai_table → kom_kedelai
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kom_kedelai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->decimal('provitas', 3, 2)->nullable();
            $table->json('opt_id')->nullable();
            $table->json('varietas_kedelai_id')->nullable();
            $table->tinyInteger('pot_peningkatan_judgement')->nullable();
            $table->decimal('nilai_potensi', 3, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kom_kedelai');
    }
};

create_kom_kacang_hijau_table → kom_kacang_hijau
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kom_kacang_hijau', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->decimal('provitas', 3, 2)->nullable();
            $table->json('opt_id')->nullable();
            $table->json('varietas_kacang_hijau_id')->nullable();
            $table->tinyInteger('pot_peningkatan_judgement')->nullable();
            $table->decimal('nilai_potensi', 3, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kom_kacang_hijau');
    }
};


create_org_pen_tan_table → org_pen_tan
<<?php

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
    $table->enum('jenis', ['Hama', 'Penyakit', 'Gulma', 'Vertebrata']);
    $table->timestamps();
});


    }

    public function down()
    {
        Schema::dropIfExists('org_pen_tan');
    }
};



create_varietas_kedelai_table → varietas_kedelai
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('varietas_kedelai', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_varietas');
            $table->year('tahun')->nullable();
            $table->string('sk')->nullable();
            $table->string('galur')->nullable();
            $table->string('asal')->nullable();
            $table->decimal('potensi_hasil', 4, 2)->nullable();
            $table->decimal('rata_hasil', 4, 2)->nullable();
            $table->string('umur_berbunga')->nullable();
            $table->string('umur_masak')->nullable();
            $table->string('tinggi_tanaman')->nullable();
            $table->string('warna_biji')->nullable();
            $table->string('bobot')->nullable();
            $table->decimal('kadar_lemak', 4, 2)->nullable();
            $table->decimal('kadar_protein', 4, 2)->nullable();
            $table->string('inventor')->nullable();
            $table->string('pengenal')->nullable();
            $table->uuid('org_pen_tan_id')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('varietas_kedelai');
    }
};


create_varietas_kacang_hijau_table → varietas_kacang_hijau
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('varietas_kacang_hijau', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_varietas');
            $table->year('tahun')->nullable();
            $table->string('sk')->nullable();
            $table->string('galur')->nullable();
            $table->string('asal')->nullable();
            $table->decimal('potensi_hasil', 4, 2)->nullable();
            $table->decimal('rata_hasil', 4, 2)->nullable();
            $table->string('umur_berbunga')->nullable();
            $table->string('umur_masak')->nullable();
            $table->string('tinggi_tanaman')->nullable();
            $table->string('warna_biji')->nullable();
            $table->string('bobot')->nullable();
            $table->decimal('kadar_lemak', 4, 2)->nullable();
            $table->decimal('kadar_protein', 4, 2)->nullable();
            $table->string('inventor')->nullable();
            $table->string('pengenal')->nullable();
            $table->uuid('org_pen_tan_id')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('varietas_kacang_hijau');
    }
};


create_varietas_kacang_tanah_table → varietas_kacang_tanah
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('varietas_kacang_tanah', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_varietas');
            $table->year('tahun')->nullable();
            $table->string('sk')->nullable();
            $table->string('galur')->nullable();
            $table->string('asal')->nullable();
            $table->decimal('potensi_hasil', 4, 2)->nullable();
            $table->decimal('rata_hasil', 4, 2)->nullable();
            $table->string('umur_berbunga')->nullable();
            $table->string('umur_masak')->nullable();
            $table->string('tinggi_tanaman')->nullable();
            $table->string('warna_biji')->nullable();
            $table->string('bobot')->nullable();
            $table->decimal('kadar_lemak', 4, 2)->nullable();
            $table->decimal('kadar_protein', 4, 2)->nullable();
            $table->string('inventor')->nullable();
            $table->string('pengenal')->nullable();
            $table->uuid('org_pen_tan_id')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('varietas_kacang_tanah');
    }
};


create_deteksi_hama_table → deteksi_hama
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


create_kacang_tanah_varietas_pivot_table → pivot kacang_tanah_varietas
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kacang_tanah_varietas_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('kom_kacang_tanah_id');
            $table->uuid('varietas_kacang_tanah_id');
            $table->timestamps();
            
            $table->foreign('kom_kacang_tanah_id')->references('id')->on('kom_kacang_tanah')->onDelete('cascade');
            $table->foreign('varietas_kacang_tanah_id')->references('id')->on('varietas_kacang_tanah')->onDelete('cascade');
            
            $table->unique(['kom_kacang_tanah_id', 'varietas_kacang_tanah_id'], 'kt_var_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kacang_tanah_varietas_pivot');
    }
};


create_kedelai_opt_pivot_table → pivot kedelai_opt
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kedelai_opt_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('kom_kedelai_id');
            $table->uuid('org_pen_tan_id');
            $table->timestamps();
            
            $table->foreign('kom_kedelai_id')->references('id')->on('kom_kedelai')->onDelete('cascade');
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('cascade');
            
            $table->unique(['kom_kedelai_id', 'org_pen_tan_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kedelai_opt_pivot');
    }
};


create_kedelai_varietas_pivot_table → pivot kedelai_varietas
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kedelai_varietas_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('kom_kedelai_id');
            $table->uuid('varietas_kedelai_id');
            $table->timestamps();
            
            $table->foreign('kom_kedelai_id')->references('id')->on('kom_kedelai')->onDelete('cascade');
            $table->foreign('varietas_kedelai_id')->references('id')->on('varietas_kedelai')->onDelete('cascade');
            
            $table->unique(['kom_kedelai_id', 'varietas_kedelai_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kedelai_varietas_pivot');
    }
};



create_kacang_hijau_opt_pivot_table → pivot kacang_hijau_opt
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kacang_hijau_opt_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('kom_kacang_hijau_id');
            $table->uuid('org_pen_tan_id');
            $table->timestamps();
            
            $table->foreign('kom_kacang_hijau_id')->references('id')->on('kom_kacang_hijau')->onDelete('cascade');
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('cascade');
            
            $table->unique(['kom_kacang_hijau_id', 'org_pen_tan_id'], 'kh_opt_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kacang_hijau_opt_pivot');
    }
};

create_kacang_hijau_varietas_pivot_table → pivot kacang_hijau_varietas
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kacang_hijau_varietas_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('kom_kacang_hijau_id');
            $table->uuid('varietas_kacang_hijau_id');
            $table->timestamps();
            
            $table->foreign('kom_kacang_hijau_id')->references('id')->on('kom_kacang_hijau')->onDelete('cascade');
            $table->foreign('varietas_kacang_hijau_id')->references('id')->on('varietas_kacang_hijau')->onDelete('cascade');
            
            $table->unique(['kom_kacang_hijau_id', 'varietas_kacang_hijau_id'], 'kh_var_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kacang_hijau_varietas_pivot');
    }
};

create_kacang_tanah_opt_pivot_table → pivot kacang_tanah_opt
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kacang_tanah_opt_pivot', function (Blueprint $table) {
            $table->id();
            $table->uuid('kom_kacang_tanah_id');
            $table->uuid('org_pen_tan_id');
            $table->timestamps();
            
            $table->foreign('kom_kacang_tanah_id')->references('id')->on('kom_kacang_tanah')->onDelete('cascade');
            $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('cascade');
            
            $table->unique(['kom_kacang_tanah_id', 'org_pen_tan_id'], 'kt_opt_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kacang_tanah_opt_pivot');
    }
};

create_notifications_table → notifications
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

tanaman
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('tanaman', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama_tanaman');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanamen');
    }
};


gejala
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('gejala', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('deskripsi');
    $table->enum('bagian_tanaman', ['akar', 'batang', 'daun', 'polong'])->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gejalas');
    }
};


pengendalian
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('pengendalian', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->enum('jenis', ['Kultur teknis', 'Mekanis', 'Kimiawi', 'Hayati']);
    $table->text('deskripsi');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengendalians');
    }
};


penyakit_gejalas
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('penyakit_gejala', function (Blueprint $table) {
    $table->uuid('org_pen_tan_id');
    $table->uuid('gejala_id');
    $table->primary(['org_pen_tan_id', 'gejala_id']);

    $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('cascade');
    $table->foreign('gejala_id')->references('id')->on('gejala')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyakit_gejalas');
    }
};


insektisidas
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('insektisida', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('nama');
    $table->string('bahan_aktif');
    $table->string('sasaran')->nullable(); // OPT target
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insektisidas');
    }
};


laporan_deteksis
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('laporan_deteksi', function (Blueprint $table) {
    $table->id();
    $table->uuid('user_id')->nullable();
    $table->uuid('tanaman_id')->nullable();
    $table->uuid('org_pen_tan_id')->nullable(); // hasil analisis admin

    $table->string('foto_path');
    $table->text('deskripsi')->nullable();
    $table->enum('status', ['pending', 'confirmed'])->default('pending');
    $table->string('lokasi')->nullable();
    $table->timestamps();

    $table->foreign('tanaman_id')->references('id')->on('tanaman')->onDelete('set null');
    $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_deteksis');
    }
};


penyakit_pengendalians
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('penyakit_pengendalian', function (Blueprint $table) {
    $table->uuid('org_pen_tan_id');
    $table->uuid('pengendalian_id');
    $table->primary(['org_pen_tan_id', 'pengendalian_id']);

    $table->foreign('org_pen_tan_id')->references('id')->on('org_pen_tan')->onDelete('cascade');
    $table->foreign('pengendalian_id')->references('id')->on('pengendalian')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyakit_pengendalians');
    }
};



------------------------------------------------------------------------------------------------------------------------------


🔹 2. Model (app/Models)

User.php → users

TabProvinsi.php → tab_provinsi
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TabProvinsi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tab_provinsi';

    protected $fillable = [
        'nama_provinsi',
        'latitude',
        'longitude',
        'kode_provinsi',
        'deskripsi',
        'ibu_kota',
        'zoom_level',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'zoom_level' => 'integer',
    ];

    public function kabupaten(): HasMany
    {
        return $this->hasMany(TabKabupaten::class, 'tab_provinsi_id');
    }

    public function kecamatan()
    {
        return $this->hasManyThrough(TabKecamatan::class, TabKabupaten::class, 'tab_provinsi_id', 'tab_kabupaten_id');
    }
}

TabKabupaten.php → tab_kabupaten
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TabKabupaten extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tab_kabupaten';

    protected $fillable = [
        'tab_provinsi_id',
        'nama_kabupaten',
        'latitude',
        'longitude',
        'kode_kabupaten',
        'deskripsi',
        'zoom_level',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'zoom_level' => 'integer',
    ];

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(TabProvinsi::class, 'tab_provinsi_id');
    }

    public function kecamatan(): HasMany
    {
        return $this->hasMany(TabKecamatan::class, 'tab_kabupaten_id');
    }
}

TabKecamatan.php → tab_kecamatan
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TabKecamatan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'tab_kecamatan';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'tab_kabupaten_id',
        'nama_kecamatan',
        'latitude',
        'longitude',
        'ip_lahan',
        'kdr_p',
        'kdr_c',
        'kdr_k',
        'ktk',
        'bulan_hujan_id',
        'rek_waktu_tanam_id',
        'kom_kedelai_id',
        'kom_kacang_tanah_id',
        'kom_kacang_hijau_id',
        'zoom_level',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'ip_lahan' => 'decimal:2',
        'kdr_p' => 'decimal:2',
        'kdr_c' => 'decimal:2',
        'kdr_k' => 'decimal:2',
        'ktk' => 'decimal:2',
        'bulan_hujan_id' => 'array',
        'rek_waktu_tanam_id' => 'array',
        'zoom_level' => 'integer',
    ];

    public function kabupaten(): BelongsTo
    {
        return $this->belongsTo(TabKabupaten::class, 'tab_kabupaten_id');
    }

    public function komoditasKedelai(): BelongsTo
    {
        return $this->belongsTo(KomKedelai::class, 'kom_kedelai_id');
    }

    public function komoditasKacangTanah(): BelongsTo
    {
        return $this->belongsTo(KomKacangTanah::class, 'kom_kacang_tanah_id');
    }

    public function komoditasKacangHijau(): BelongsTo
    {
        return $this->belongsTo(KomKacangHijau::class, 'kom_kacang_hijau_id');
    }
}

TabBulan.php → tab_bulan
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TabBulan extends Model
{
    use HasFactory;

    protected $table = 'tab_bulan';

    protected $fillable = [
        'nama_bulan',
        'angka_bulan',
    ];

    protected $casts = [
        'angka_bulan' => 'integer',
    ];
}

KomKacangTanah.php → kom_kacang_tanah
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KomKacangTanah extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'kom_kacang_tanah';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'provitas',
        'opt_id',
        'varietas_kacang_tanah_id',
        'pot_peningkatan_judgement',
        'nilai_potensi',
    ];

    protected $casts = [
        'provitas' => 'decimal:2',
        'opt_id' => 'array',
        'varietas_kacang_tanah_id' => 'array',
        'pot_peningkatan_judgement' => 'integer',
        'nilai_potensi' => 'decimal:2',
    ];

    public function kecamatan(): HasMany
    {
        return $this->hasMany(TabKecamatan::class, 'kom_kacang_tanah_id');
    }

    public function organisme(): BelongsToMany
    {
        return $this->belongsToMany(OrgPenTan::class, 'kacang_tanah_opt_pivot', 'kom_kacang_tanah_id', 'org_pen_tan_id');
    }

    public function varietas(): BelongsToMany
    {
        return $this->belongsToMany(VarietasKacangTanah::class, 'kacang_tanah_varietas_pivot', 'kom_kacang_tanah_id', 'varietas_kacang_tanah_id');
    }
}

KomKedelai.php → kom_kedelai
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KomKedelai extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'kom_kedelai';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'provitas',
        'opt_id',
        'varietas_kedelai_id',
        'pot_peningkatan_judgement',
        'nilai_potensi',
    ];

    protected $casts = [
        'provitas' => 'decimal:2',
        'opt_id' => 'array',
        'varietas_kedelai_id' => 'array',
        'pot_peningkatan_judgement' => 'integer',
        'nilai_potensi' => 'decimal:2',
    ];

    public function kecamatan(): HasMany
    {
        return $this->hasMany(TabKecamatan::class, 'kom_kedelai_id');
    }

    public function organisme(): BelongsToMany
    {
        return $this->belongsToMany(OrgPenTan::class, 'kedelai_opt_pivot', 'kom_kedelai_id', 'org_pen_tan_id');
    }

    public function varietas(): BelongsToMany
    {
        return $this->belongsToMany(VarietasKedelai::class, 'kedelai_varietas_pivot', 'kom_kedelai_id', 'varietas_kedelai_id');
    }
}

KomKacangHijau.php → kom_kacang_hijau
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KomKacangHijau extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'kom_kacang_hijau';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'provitas',
        'opt_id',
        'varietas_kacang_hijau_id',
        'pot_peningkatan_judgement',
        'nilai_potensi',
    ];

    protected $casts = [
        'provitas' => 'decimal:2',
        'opt_id' => 'array',
        'varietas_kacang_hijau_id' => 'array',
        'pot_peningkatan_judgement' => 'integer',
        'nilai_potensi' => 'decimal:2',
    ];

    public function kecamatan(): HasMany
    {
        return $this->hasMany(TabKecamatan::class, 'kom_kacang_hijau_id');
    }

    public function organisme(): BelongsToMany
    {
        return $this->belongsToMany(OrgPenTan::class, 'kacang_hijau_opt_pivot', 'kom_kacang_hijau_id', 'org_pen_tan_id');
    }

    public function varietas(): BelongsToMany
    {
        return $this->belongsToMany(VarietasKacangHijau::class, 'kacang_hijau_varietas_pivot', 'kom_kacang_hijau_id', 'varietas_kacang_hijau_id');
    }
}

OrgPenTan.php → org_pen_tan
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OrgPenTan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'org_pen_tan';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama_opt',
        'jenis',
        'gambar',
    ];

    /*
     * Relasi ke tabel lain
     */

    public function varietasKedelai(): HasMany
    {
        return $this->hasMany(VarietasKedelai::class);
    }

    public function varietasKacangTanah(): HasMany
    {
        return $this->hasMany(VarietasKacangTanah::class);
    }

    public function varietasKacangHijau(): HasMany
    {
        return $this->hasMany(VarietasKacangHijau::class);
    }

    public function laporanDeteksi(): HasMany
    {
        return $this->hasMany(LaporanDeteksi::class);
    }

    public function komoditasKedelai(): BelongsToMany
    {
        return $this->belongsToMany(KomKedelai::class, 'kedelai_opt_pivot', 'org_pen_tan_id', 'kom_kedelai_id');
    }

    public function komoditasKacangTanah(): BelongsToMany
    {
        return $this->belongsToMany(KomKacangTanah::class, 'kacang_tanah_opt_pivot', 'org_pen_tan_id', 'kom_kacang_tanah_id');
    }

    public function komoditasKacangHijau(): BelongsToMany
    {
        return $this->belongsToMany(KomKacangHijau::class, 'kacang_hijau_opt_pivot', 'org_pen_tan_id', 'kom_kacang_hijau_id');
    }

    public function gejala()
    {
        return $this->belongsToMany(Gejala::class, 'penyakit_gejala', 'org_pen_tan_id', 'gejala_id');
    }

    public function pengendalian()
    {
        return $this->belongsToMany(Pengendalian::class, 'penyakit_pengendalian', 'org_pen_tan_id', 'pengendalian_id');
    }
}


VarietasKedelai.php → varietas_kedelai
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VarietasKedelai extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'varietas_kedelai';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama_varietas',
        'tahun',
        'sk',
        'galur',
        'asal',
        'potensi_hasil',
        'rata_hasil',
        'umur_berbunga',
        'umur_masak',
        'tinggi_tanaman',
        'warna_biji',
        'bobot',
        'kadar_lemak',
        'kadar_protein',
        'inventor',
        'pengenal',
        'org_pen_tan_id',
        'gambar',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'potensi_hasil' => 'decimal:2',
        'rata_hasil' => 'decimal:2',
        'kadar_lemak' => 'decimal:2',
        'kadar_protein' => 'decimal:2',
    ];

    public function organisme(): BelongsTo
    {
        return $this->belongsTo(OrgPenTan::class, 'org_pen_tan_id');
    }

    public function komoditas(): BelongsToMany
    {
        return $this->belongsToMany(KomKedelai::class, 'kedelai_varietas_pivot', 'varietas_kedelai_id', 'kom_kedelai_id');
    }
}

VarietasKacangTanah.php → varietas_kacang_tanah
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VarietasKacangTanah extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'varietas_kacang_tanah';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama_varietas',
        'tahun',
        'sk',
        'galur',
        'asal',
        'potensi_hasil',
        'rata_hasil',
        'umur_berbunga',
        'umur_masak',
        'tinggi_tanaman',
        'warna_biji',
        'bobot',
        'kadar_lemak',
        'kadar_protein',
        'inventor',
        'pengenal',
        'org_pen_tan_id',
        'gambar',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'potensi_hasil' => 'decimal:2',
        'rata_hasil' => 'decimal:2',
        'kadar_lemak' => 'decimal:2',
        'kadar_protein' => 'decimal:2',
    ];

    public function organisme(): BelongsTo
    {
        return $this->belongsTo(OrgPenTan::class, 'org_pen_tan_id');
    }

    public function komoditas(): BelongsToMany
    {
        return $this->belongsToMany(KomKacangTanah::class, 'kacang_tanah_varietas_pivot', 'varietas_kacang_tanah_id', 'kom_kacang_tanah_id');
    }
}


VarietasKacangHijau.php → varietas_kacang_hijau
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VarietasKacangHijau extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'varietas_kacang_hijau';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama_varietas',
        'tahun',
        'sk',
        'galur',
        'asal',
        'potensi_hasil',
        'rata_hasil',
        'umur_berbunga',
        'umur_masak',
        'tinggi_tanaman',
        'warna_biji',
        'bobot',
        'kadar_lemak',
        'kadar_protein',
        'inventor',
        'pengenal',
        'org_pen_tan_id',
        'gambar',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'potensi_hasil' => 'decimal:2',
        'rata_hasil' => 'decimal:2',
        'kadar_lemak' => 'decimal:2',
        'kadar_protein' => 'decimal:2',
    ];

    public function organisme(): BelongsTo
    {
        return $this->belongsTo(OrgPenTan::class, 'org_pen_tan_id');
    }

    public function komoditas(): BelongsToMany
    {
        return $this->belongsToMany(KomKacangHijau::class, 'kacang_hijau_varietas_pivot', 'varietas_kacang_hijau_id', 'kom_kacang_hijau_id');
    }
}

DeteksiHama.php → deteksi_hama
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeteksiHama extends Model
{
    use HasFactory;

    protected $table = 'deteksi_hama';

    protected $fillable = [
        'gambar_path',
        'hasil_deteksi',
        'confidence_score',
        'status',
        'ai_response',
        'user_location',
        'org_pen_tan_id',
    ];

    protected $casts = [
        'confidence_score' => 'decimal:4',
        'ai_response' => 'array',
    ];

    public function organisme(): BelongsTo
    {
        return $this->belongsTo(OrgPenTan::class, 'org_pen_tan_id');
    }
}

(Pivot table biasanya tidak dibuat model khusus, cukup relasi belongsToMany).

tanaman
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tanaman extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'tanaman';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama_tanaman',
    ];

    public function laporanDeteksi(): HasMany
    {
        return $this->hasMany(LaporanDeteksi::class);
    }
}

gejala
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'gejala';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'deskripsi',
        'bagian_tanaman',
    ];

    public function organisme(): BelongsToMany
    {
        return $this->belongsToMany(OrgPenTan::class, 'penyakit_gejala', 'gejala_id', 'org_pen_tan_id');
    }
}


pengendalian
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pengendalian extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'pengendalian';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'jenis',
        'deskripsi',
    ];

    public function organisme(): BelongsToMany
    {
        return $this->belongsToMany(OrgPenTan::class, 'penyakit_pengendalian', 'pengendalian_id', 'org_pen_tan_id');
    }
}


penyakit_gejalas
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PenyakitGejala extends Pivot
{
    protected $table = 'penyakit_gejala';

    protected $fillable = [
        'org_pen_tan_id',
        'gejala_id',
    ];
}


insektisidas
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Insektisida extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'insektisida';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama',
        'bahan_aktif',
        'sasaran',
    ];
}


laporan_deteksis
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanDeteksi extends Model
{
    use HasFactory;

    protected $table = 'laporan_deteksi';

    protected $fillable = [
        'user_id',
        'tanaman_id',
        'org_pen_tan_id',
        'foto_path',
        'deskripsi',
        'status',
        'lokasi',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tanaman(): BelongsTo
    {
        return $this->belongsTo(Tanaman::class);
    }

    public function organisme(): BelongsTo
    {
        return $this->belongsTo(OrgPenTan::class, 'org_pen_tan_id');
    }
}


penyakit_pengendalians
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PenyakitPengendalian extends Pivot
{
    protected $table = 'penyakit_pengendalian';

    protected $fillable = [
        'org_pen_tan_id',
        'pengendalian_id',
    ];
}

------------------------------------------------------------------------------------------------------------------------------

