<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dukuhs', function (Blueprint $table) {$table->id();
            $table->string('nama_dukuh');$table->string('label_zona')->nullable(); // Misal: Pusat Pemerintahan, Kawasan Heritage
            $table->string('kepala_dusun')->nullable();$table->string('cakupan_rw')->nullable(); // Misal: RW 01, RW 02
            $table->string('cakupan_rt')->nullable(); // Misal: RT 01 - RT 05$table->integer('jumlah_kk')->nullable();
            $table->integer('jumlah_jiwa')->nullable();$table->string('foto_gapura')->nullable();
            $table->string('rasio_foto')->default('16:9'); // 16:9, 4:3, 1:1, atau auto$table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(0);$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dukuhs');
    }
};