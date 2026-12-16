<?php

use App\Models\TempatIbadah;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempat_ibadahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tempat');
            $table->string('jenis')->default('Masjid');
            $table->string('lokasi_dukuh')->nullable();
            $table->string('pengurus')->nullable();
            $table->integer('tahun_berdiri')->nullable();
            $table->integer('kapasitas')->nullable();
            $table->string('foto')->nullable();
            $table->string('rasio_foto')->default('16:9');
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        TempatIbadah::insert([
            [
                'nama_tempat' => 'Masjid Besar Asasut Taqwa Pakis',
                'jenis' => 'Masjid',
                'lokasi_dukuh' => 'Dusun Krajan, Desa Pakis',
                'pengurus' => 'Takmir Masjid Asasut Taqwa',
                'rasio_foto' => '16:9',
                'keterangan' => 'Masjid utama desa yang menjadi pusat kegiatan ibadah berjamaah, shalat Jumat, hari besar Islam, dan syiar keagamaan warga Desa Pakis.',
                'urutan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_tempat' => 'Kompleks Perguruan Islam Raudlatut Tholibin',
                'jenis' => 'Pesantren',
                'lokasi_dukuh' => 'Desa Pakis, Kec. Tayu',
                'pengurus' => 'Yayasan Raudlatut Tholibin',
                'rasio_foto' => '16:9',
                'keterangan' => 'Kompleks masjid dan lembaga pendidikan Islam (MI/MTs/MA & pesantren) yang menjadi pusat pembinaan generasi muda desa.',
                'urutan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_ibadahs');
    }
};