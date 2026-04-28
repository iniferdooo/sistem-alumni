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
Schema::create('enrichment_log', function (Blueprint $table) {
    $table->id();
    $table->foreignId('alumni_id')->constrained('alumni')->cascadeOnDelete();
    $table->string('field_dicari');
    $table->text('hasil')->nullable();
    $table->boolean('ditemukan')->default(false);
    $table->boolean('terverifikasi')->default(false);
    $table->string('bukti_url')->nullable();
    $table->timestamp('checked_at')->useCurrent();
    $table->index(['alumni_id', 'field_dicari']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrichment_log');
    }
};
