<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnrichmentLog extends Model
{
    use HasFactory;
    protected $table = 'enrichment_log';
    protected $fillable = [
        'alumni_id', 'field_dicari', 'hasil',
        'ditemukan', 'terverifikasi', 'bukti_url', 'checked_at',
    ];

    protected $casts = [
        'ditemukan'     => 'boolean',
        'terverifikasi' => 'boolean',
        'checked_at'    => 'datetime',
    ];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}