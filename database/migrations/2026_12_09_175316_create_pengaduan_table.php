<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tipe_identitas', ['anonim', 'nama', 'nik', 'nik_nama']);
            $table->string('nama_pelapor')->nullable();
            $table->string('nik_pelapor', 16)->nullable();
            $table->string('nik_hash', 64)->nullable()->index();
            $table->string('no_wa_pelapor', 20)->nullable();
            $table->string('kategori', 100);
            $table->string('judul');
            $table->text('isi_laporan');
            $table->string('lokasi')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'ditolak'])->default('menunggu');
            $table->text('tanggapan_admin')->nullable();
            $table->string('foto_tindak_lanjut')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};