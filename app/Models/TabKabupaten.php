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