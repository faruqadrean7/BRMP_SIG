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
        'menyerang_tanaman',
        'jenis',
        'kultur',
        'gejala',
        'kimiawi',
        'hayati',
        'fisik_mekanis',
        'gambar',
    ];

    protected $casts = [
        'menyerang_tanaman' => 'array',
    ];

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

    public function deteksiHama(): HasMany
    {
        return $this->hasMany(DeteksiHama::class);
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
}