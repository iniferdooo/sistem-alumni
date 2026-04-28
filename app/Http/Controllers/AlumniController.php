<?php

namespace App\Http\Controllers;

use App\Imports\AlumniImport;
use App\Models\Alumni;
use App\Models\AlumniEnrichment;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AlumniController extends Controller
{
    public function index()
    {
        $total        = Alumni::count();
        $ditemukan    = AlumniEnrichment::count();
        $terverifikasi = AlumniEnrichment::where('status_verifikasi', 'terverifikasi')->count();

        $coverage = $total > 0 ? round(($ditemukan / $total) * 100, 2) : 0;
        $accuracy = $ditemukan > 0 ? round(($terverifikasi / $ditemukan) * 100, 2) : 0;

        $alumni = Alumni::with('enrichment')->paginate(50);

        return view('alumni.index', compact(
            'total', 'ditemukan', 'terverifikasi',
            'coverage', 'accuracy', 'alumni'
        ));
    }

    public function uploadForm()
    {
        return view('alumni.upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:51200',
        ]);

        Excel::import(new AlumniImport, $request->file('file'));

        return redirect()->route('alumni.index')
                         ->with('success', 'Data alumni berhasil diimport!');
    }
    public function show($id)
{
    $alumni = Alumni::with('enrichment', 'logs')->findOrFail($id);
    return view('alumni.show', compact('alumni'));
}

public function verify(Request $request, $id)
{
    $alumni = Alumni::findOrFail($id);
    $enrichment = $alumni->enrichment;

    if (!$enrichment) {
        return back()->with('error', 'Belum ada data enrichment!');
    }

    $enrichment->update([
        'status_verifikasi' => $request->status,
    ]);

    return back()->with('success', 'Status verifikasi diperbarui!');
}

public function updateEnrichment(Request $request, $id)
{
    $alumni = Alumni::findOrFail($id);

    $data = $request->only([
        'linkedin_url', 'instagram_url', 'facebook_url', 'tiktok_url',
        'email', 'no_hp', 'tempat_kerja', 'alamat_kerja',
        'posisi_jabatan', 'tipe_pekerjaan', 'sosmed_tempat_kerja',
    ]);
    $data['enriched_at'] = now();
    $data['sumber_data'] = 'manual';

    if ($alumni->enrichment) {
        $alumni->enrichment->update($data);
    } else {
        $data['alumni_id'] = $id;
        $data['status_verifikasi'] = 'belum';
        \App\Models\AlumniEnrichment::create($data);
    }

    return back()->with('success', 'Data enrichment diperbarui!');
}
public function ditemukan()
{
    $total = Alumni::count();
    
    $ditemukan = AlumniEnrichment::whereNotNull('linkedin_url')
        ->orWhereNotNull('instagram_url')
        ->orWhereNotNull('facebook_url')
        ->orWhereNotNull('tiktok_url')
        ->orWhereNotNull('email')
        ->orWhereNotNull('no_hp')
        ->orWhereNotNull('tempat_kerja')
        ->orWhereNotNull('sosmed_tempat_kerja')
        ->count();

    $terverifikasi = AlumniEnrichment::where('status_verifikasi', 'terverifikasi')->count();
    $coverage = $total > 0 ? round(($ditemukan / $total) * 100, 2) : 0;
    $accuracy = $ditemukan > 0 ? round(($terverifikasi / $ditemukan) * 100, 2) : 0;

    $alumni = Alumni::with('enrichment')
        ->whereHas('enrichment', function($q) {
            $q->whereNotNull('linkedin_url')
              ->orWhereNotNull('instagram_url')
              ->orWhereNotNull('facebook_url')
              ->orWhereNotNull('tiktok_url')
              ->orWhereNotNull('email')
              ->orWhereNotNull('no_hp')
              ->orWhereNotNull('tempat_kerja')
              ->orWhereNotNull('sosmed_tempat_kerja');
        })
        ->paginate(50);

    return view('alumni.ditemukan', compact(
        'total', 'ditemukan', 'terverifikasi',
        'coverage', 'accuracy', 'alumni'
    ));
}
}