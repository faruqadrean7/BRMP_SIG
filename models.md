<?php
// app/Models/Gejala.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Gejala extends Model
{
    protected $table = 'gejala';
    protected $primaryKey = 'id_gejala';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_gejala',
        'gejala',
        'daerah',
        'jenis_tanaman',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function penyakit(): BelongsToMany
    {
        return $this->belongsToMany(
            Penyakit::class,
            'basis_pengetahuan',
            'id_gejala',
            'id_penyakit'
        )->withPivot('bobot');
    }

    public function scopeByDaerah($query, $daerah)
    {
        return $query->where('daerah', $daerah);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

// app/Models/Penyakit.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    protected $table = 'penyakit';
    protected $primaryKey = 'id_penyakit';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_penyakit',
        'nama_penyakit',
        'jenis_tanaman',
        'terjangkit',
        'kultur_teknis',
        'fisik_mekanis',
        'kimiawi',
        'hayati',
        'deskripsi',
        'gambar',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function gejala(): BelongsToMany
    {
        return $this->belongsToMany(
            Gejala::class,
            'basis_pengetahuan',
            'id_penyakit',
            'id_gejala'
        )->withPivot('bobot');
    }

    public function diagnosis(): HasMany
    {
        return $this->hasMany(Diagnosis::class, 'penyakit_terdeteksi', 'id_penyakit');
    }

    public function scopeHama($query)
    {
        return $query->where('terjangkit', 'Hama');
    }

    public function scopePenyakit($query)
    {
        return $query->where('terjangkit', 'Penyakit');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Method untuk mendapatkan solusi pengendalian
    public function getSolusiPengendalian(): array
    {
        return [
            'kultur_teknis' => $this->kultur_teknis,
            'fisik_mekanis' => $this->fisik_mekanis,
            'kimiawi' => $this->kimiawi,
            'hayati' => $this->hayati,
        ];
    }
}

// app/Models/Insektisida.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insektisida extends Model
{
    protected $table = 'insektisida';
    protected $primaryKey = 'id_insektisida';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_insektisida',
        'hama_sasaran',
        'nama_insektisida',
        'bahan_aktif',
        'cara_aplikasi',
        'dosis',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByHama($query, $namaHama)
    {
        return $query->where('hama_sasaran', 'like', '%' . $namaHama . '%');
    }
}

// app/Models/BasisPengetahuan.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BasisPengetahuan extends Model
{
    protected $table = 'basis_pengetahuan';

    protected $fillable = [
        'id_penyakit',
        'id_gejala',
        'bobot'
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'id_penyakit', 'id_penyakit');
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class, 'id_gejala', 'id_gejala');
    }
}

// app/Models/Diagnosis.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diagnosis extends Model
{
    protected $table = 'diagnosis';

    protected $fillable = [
        'user_id',
        'nama_pengguna',
        'lokasi',
        'gejala_dipilih',
        'hasil_diagnosis',
        'penyakit_terdeteksi',
        'tingkat_keyakinan',
        'catatan',
        'status',
        'tanggal_diagnosis'
    ];

    protected $casts = [
        'gejala_dipilih' => 'array',
        'hasil_diagnosis' => 'array',
        'tingkat_keyakinan' => 'decimal:2',
        'tanggal_diagnosis' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class, 'penyakit_terdeteksi', 'id_penyakit');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('tanggal_diagnosis', now()->month)
                    ->whereYear('tanggal_diagnosis', now()->year);
    }
}

// app/Models/Feedback.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'diagnosis_id',
        'rating_akurasi',
        'rating_solusi',
        'komentar',
        'berhasil_diatasi',
        'metode_digunakan'
    ];

    protected $casts = [
        'berhasil_diatasi' => 'boolean',
    ];

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class);
    }

    public function scopePositive($query)
    {
        return $query->where('rating_akurasi', '>=', 4)
                    ->where('rating_solusi', '>=', 4);
    }
}

// app/Models/Kontak.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontak';
    protected $primaryKey = 'id_kontak';

    protected $fillable = [
        'nama_kontak',
        'email_kontak',
        'telepon_kontak',
        'pesan',
        'status'
    ];

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBaru($query)
    {
        return $query->where('status', 'baru');
    }
}

// app/Models/Pengunjung.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    protected $table = 'pengunjung';

    protected $fillable = [
        'ip_address',
        'user_agent',
        'waktu_kunjungan',
        'halaman_dikunjungi'
    ];

    protected $casts = [
        'waktu_kunjungan' => 'datetime',
    ];

    public function scopeToday($query)
    {
        return $query->whereDate('waktu_kunjungan', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('waktu_kunjungan', now()->month)
                    ->whereYear('waktu_kunjungan', now()->year);
    }

    public function scopeUniqueVisitors($query)
    {
        return $query->distinct('ip_address');
    }
}