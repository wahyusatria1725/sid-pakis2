<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dukuhs', function (Blueprint $table) {
            if (!Schema::hasColumn('dukuhs', 'label_zona')) {
                $table->string('label_zona')->nullable()->after('nama_dukuh');
            }
            if (!Schema::hasColumn('dukuhs', 'kepala_dusun')) {
                $table->string('kepala_dusun')->nullable()->after('label_zona');
            }
            if (!Schema::hasColumn('dukuhs', 'cakupan_rw')) {
                $table->string('cakupan_rw')->nullable()->after('kepala_dusun');
            }
            if (!Schema::hasColumn('dukuhs', 'cakupan_rt')) {
                $table->string('cakupan_rt')->nullable()->after('cakupan_rw');
            }
            if (!Schema::hasColumn('dukuhs', 'jumlah_kk')) {
                $table->integer('jumlah_kk')->nullable()->after('cakupan_rt');
            }
            if (!Schema::hasColumn('dukuhs', 'jumlah_jiwa')) {
                $table->integer('jumlah_jiwa')->nullable()->after('jumlah_kk');
            }
            if (!Schema::hasColumn('dukuhs', 'foto_gapura')) {
                $table->string('foto_gapura')->nullable()->after('jumlah_jiwa');
            }
            if (!Schema::hasColumn('dukuhs', 'rasio_foto')) {
                $table->string('rasio_foto')->default('16:9')->after('foto_gapura');
            }
            if (!Schema::hasColumn('dukuhs', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('rasio_foto');
            }
            if (!Schema::hasColumn('dukuhs', 'urutan')) {
                $table->integer('urutan')->default(0)->after('deskripsi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dukuhs', function (Blueprint $table) {
            $cols = array_filter([
                'label_zona', 'kepala_dusun', 'cakupan_rw', 'cakupan_rt',
                'jumlah_kk', 'jumlah_jiwa', 'foto_gapura', 'rasio_foto',
                'deskripsi', 'urutan',
            ], fn ($col) => Schema::hasColumn('dukuhs', $col));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};