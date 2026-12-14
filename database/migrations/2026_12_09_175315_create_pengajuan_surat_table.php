<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jenis_surat_id')->constrained('jenis_surat')->restrictOnDelete();
            $table->string('nomor_surat', 100)->nullable()->unique();
            $table->text('keperluan');
            $table->json('data_tambahan')->nullable();
            $table->string('lampiran_syarat')->nullable();
            $table->enum('status', [
                'menunggu_verifikasi',
                'ditolak',
                'sedang_diproses',
                'siap_diambil',
                'sudah_diambil',
            ])->default('menunggu_verifikasi');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('tanggal_siap')->nullable();
            $table->timestamp('tanggal_diambil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
    }
};