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