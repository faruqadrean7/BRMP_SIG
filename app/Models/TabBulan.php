<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TabBulan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tab_bulan';

    protected $fillable = [
        'nama_bulan',
        'angka_bulan',
    ];

    protected $casts = [
        'angka_bulan' => 'integer',
    ];

    // Relasi many-to-many dengan TabKecamatan melalui pivot table
    public function kecamatan(): BelongsToMany
    {
        return $this->belongsToMany(TabKecamatan::class, 'kecamatan_bulan_pivot', 'tab_bulan_id', 'tab_kecamatan_id')
                    ->withPivot('tipe');
    }
}