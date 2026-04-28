<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumniController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    
    // PINDAHKAN KE SINI (DI ATAS {id})
    Route::get('/alumni/ditemukan', [AlumniController::class, 'ditemukan'])->name('alumni.ditemukan');
    
    Route::get('/alumni/upload', [AlumniController::class, 'uploadForm'])->name('alumni.upload');
    Route::post('/alumni/upload', [AlumniController::class, 'upload'])->name('alumni.upload.post');
});

// Route yang pakai {id} harus selalu di paling bawah dari grup /alumni/
Route::get('/alumni/{id}', [AlumniController::class, 'show'])->name('alumni.show');
Route::post('/alumni/{id}/verify', [AlumniController::class, 'verify'])->name('alumni.verify');
Route::post('/alumni/{id}/enrichment', [AlumniController::class, 'updateEnrichment'])->name('alumni.enrichment.update');

require __DIR__.'/auth.php';
