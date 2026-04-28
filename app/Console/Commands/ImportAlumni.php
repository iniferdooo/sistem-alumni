<?php

namespace App\Console\Commands;

use App\Imports\AlumniImport;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;

class ImportAlumni extends Command
{
    protected $signature = 'alumni:import {file}';
    protected $description = 'Import data alumni dari file Excel';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File tidak ditemukan: $file");
            return;
        }

        $this->info("Mulai import dari: $file");
        $this->info("Mohon tunggu, proses ini bisa memakan waktu beberapa menit...");

        Excel::import(new AlumniImport, $file);

        $total = \App\Models\Alumni::count();
        $this->info("Import selesai! Total data: $total");
    }
}