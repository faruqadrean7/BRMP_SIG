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