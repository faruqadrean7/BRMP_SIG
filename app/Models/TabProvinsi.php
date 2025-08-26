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