<?php

namespace App\Imports;

use App\Models\Alumni;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class AlumniImport implements ToModel, WithHeadingRow, WithChunkReading, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        if (empty($row['nama_lulusan'])) {
            return null;
        }

        // Skip kalau NIM sudah ada
        if (!empty($row['nim']) && Alumni::where('nim', $row['nim'])->exists()) {
            return null;
        }

        return new Alumni([
            'nama_lengkap'  => $row['nama_lulusan'] ?? null,
            'nim'           => $row['nim'] ?? null,
            'angkatan'      => $row['tahun_masuk'] ?? null,
            'fakultas'      => $row['fakultas'] ?? null,
            'program_studi' => $row['program_studi'] ?? null,
            'tanggal_lulus' => $row['tanggal_lulus'] ?? null,
        ]);
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}