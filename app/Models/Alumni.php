<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';
protected $fillable = [
    'nama_lengkap', 'nim', 'angkatan',
    'program_studi', 'fakultas', 'tanggal_lulus',
];

    public function enrichment()
    {
        return $this->hasOne(AlumniEnrichment::class);
    }

    public function logs()
    {
        return $this->hasMany(EnrichmentLog::class);
    }
}