<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
Schema::create('alumni_enrichment', function (Blueprint $table) {
    $table->id();
    $table->foreignId('alumni_id')->constrained('alumni')->cascadeOnDelete();
    $table->string('linkedin_url')->nullable();
    $table->string('instagram_url')->nullable();
    $table->string('facebook_url')->nullable();
    $table->string('tiktok_url')->nullable();
    $table->string('email')->nullable();
    $table->string('no_hp', 20)->nullable();
    $table->string('tempat_kerja')->nullable();
    $table->text('alamat_kerja')->nullable();
    $table->string('posisi_jabatan')->nullable();
    $table->enum('tipe_pekerjaan', ['PNS','Swasta','Wirausaha','Tidak Diketahui'])
          ->default('Tidak Diketahui');
    $table->string('sosmed_tempat_kerja')->nullable();
    $table->string('sumber_data')->nullable();
    $table->enum('status_verifikasi', ['belum','terverifikasi','tidak_valid'])
          ->default('belum');
    $table->timestamp('enriched_at')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_enrichment');
    }
};
