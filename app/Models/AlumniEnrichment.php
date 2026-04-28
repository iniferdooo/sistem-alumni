<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniEnrichment extends Model
{
    use HasFactory;
    protected $table = 'alumni_enrichment';
    protected $fillable = [
        'alumni_id',
        'linkedin_url', 'instagram_url', 'facebook_url', 'tiktok_url',
        'email', 'no_hp',
        'tempat_kerja', 'alamat_kerja', 'posisi_jabatan', 'tipe_pekerjaan',
        'sosmed_tempat_kerja', 'sumber_data', 'status_verifikasi', 'enriched_at',
    ];

    protected $casts = [
        'enriched_at' => 'datetime',
    ];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}