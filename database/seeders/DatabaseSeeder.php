<?php

namespace Database\Seeders;

use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\UmkmDesa;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@pakis-tayu.desa.id'],
            [
                'name' => 'Operator Pelayanan Desa Pakis',
                'no_wa' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_verifikasi' => 'verified',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kades@pakis-tayu.desa.id'],
            [
                'name' => 'Subiyanto (Kepala Desa Pakis)',
                'no_wa' => '081234567891',
                'password' => Hash::make('password123'),
                'role' => 'kades',
                'status_verifikasi' => 'verified',
            ]
        );

        $warga = User::updateOrCreate(
            ['nik' => '3318190101000001'],
            [
                'no_kk' => '3318190101000000',
                'name' => 'Budi Santoso',
                'email' => 'warga@contoh.id',
                'no_wa' => '085712345678',
                'password' => Hash::make('warga123'),
                'role' => 'warga',
                'status_verifikasi' => 'verified',
            ]
        );

        // 6 Dusun Autentik Desa Pakis, Kec. Tayu, Kab. Pati (7 RW / 26 RT)
        $daftarWilayah = [
            // RW 01 - Dukuh Krajan
            ['dusun' => 'Dukuh Krajan', 'rw' => '01', 'rt' => '01', 'ketua_rt' => 'Supriyadi'],
            ['dusun' => 'Dukuh Krajan', 'rw' => '01', 'rt' => '02', 'ketua_rt' => 'Slamet Riyadi'],
            ['dusun' => 'Dukuh Krajan', 'rw' => '01', 'rt' => '03', 'ketua_rt' => 'Haryanto'],
            ['dusun' => 'Dukuh Krajan', 'rw' => '01', 'rt' => '04', 'ketua_rt' => 'Sutrisno'],
            // RW 02 - Dukuh Jaten
            ['dusun' => 'Dukuh Jaten', 'rw' => '02', 'rt' => '01', 'ketua_rt' => 'Ahmad Fauzi'],
            ['dusun' => 'Dukuh Jaten', 'rw' => '02', 'rt' => '02', 'ketua_rt' => 'Khasanudin'],
            ['dusun' => 'Dukuh Jaten', 'rw' => '02', 'rt' => '03', 'ketua_rt' => 'Mulyono'],
            ['dusun' => 'Dukuh Jaten', 'rw' => '02', 'rt' => '04', 'ketua_rt' => 'Ngadiman'],
            // RW 03 - Dukuh Tanggung
            ['dusun' => 'Dukuh Tanggung', 'rw' => '03', 'rt' => '01', 'ketua_rt' => 'Suyono'],
            ['dusun' => 'Dukuh Tanggung', 'rw' => '03', 'rt' => '02', 'ketua_rt' => 'Darminto'],
            ['dusun' => 'Dukuh Tanggung', 'rw' => '03', 'rt' => '03', 'ketua_rt' => 'Sarwono'],
            ['dusun' => 'Dukuh Tanggung', 'rw' => '03', 'rt' => '04', 'ketua_rt' => 'Wahyudi'],
            // RW 04 - Dukuh Karang Tengah
            ['dusun' => 'Dukuh Karang Tengah', 'rw' => '04', 'rt' => '01', 'ketua_rt' => 'Puryanto'],
            ['dusun' => 'Dukuh Karang Tengah', 'rw' => '04', 'rt' => '02', 'ketua_rt' => 'Sukardi'],
            ['dusun' => 'Dukuh Karang Tengah', 'rw' => '04', 'rt' => '03', 'ketua_rt' => 'Sudarmaji'],
            ['dusun' => 'Dukuh Karang Tengah', 'rw' => '04', 'rt' => '04', 'ketua_rt' => 'Sugiarto'],
            // RW 05 - Dukuh Geta'an
            ['dusun' => "Dukuh Geta'an", 'rw' => '05', 'rt' => '01', 'ketua_rt' => 'Kasmadi'],
            ['dusun' => "Dukuh Geta'an", 'rw' => '05', 'rt' => '02', 'ketua_rt' => 'Rochmad'],
            ['dusun' => "Dukuh Geta'an", 'rw' => '05', 'rt' => '03', 'ketua_rt' => 'Joko Susilo'],
            ['dusun' => "Dukuh Geta'an", 'rw' => '05', 'rt' => '04', 'ketua_rt' => 'Tarjono'],
            // RW 06 - Dukuh Mbenguk
            ['dusun' => 'Dukuh Mbenguk', 'rw' => '06', 'rt' => '01', 'ketua_rt' => 'Mustofa'],
            ['dusun' => 'Dukuh Mbenguk', 'rw' => '06', 'rt' => '02', 'ketua_rt' => 'Sholikin'],
            ['dusun' => 'Dukuh Mbenguk', 'rw' => '06', 'rt' => '03', 'ketua_rt' => 'Kardi'],
            // RW 07 - Dukuh Krajan / Kawasan PG Pakis
            ['dusun' => 'Dukuh Krajan', 'rw' => '07', 'rt' => '01', 'ketua_rt' => 'Heri Santoso'],
            ['dusun' => 'Dukuh Krajan', 'rw' => '07', 'rt' => '02', 'ketua_rt' => 'Eko Prasetyo'],
            ['dusun' => 'Dukuh Krajan', 'rw' => '07', 'rt' => '03', 'ketua_rt' => 'Bambang Winarno'],
        ];

        foreach ($daftarWilayah as $w) {
            Wilayah::firstOrCreate(
                ['dusun' => $w['dusun'], 'rw' => $w['rw'], 'rt' => $w['rt']],
                ['ketua_rt' => $w['ketua_rt']]
            );
        }

        $krajan = Wilayah::where('dusun', 'Dukuh Krajan')->first();
        $getaan = Wilayah::where('dusun', "Dukuh Geta'an")->first();
        $jaten = Wilayah::where('dusun', 'Dukuh Jaten')->first();

        // Data Sample Penduduk agar profil & PDF langsung bekerja
        $samplePenduduk = [
            [
                'nik' => '3318190101000001',
                'no_kk' => '3318190101000000',
                'nama_lengkap' => 'Budi Santoso',
                'tempat_lahir' => 'Pati',
                'tanggal_lahir' => '1994-05-14',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'pendidikan' => 'SLTA / Sederajat',
                'pekerjaan' => 'Karyawan Pabrik Gula',
                'status_kawin' => 'Kawin',
                'wilayah_id' => $krajan?->id,
            ],
            [
                'nik' => '3318190202950002',
                'no_kk' => '3318190202950000',
                'nama_lengkap' => 'Siti Aminah',
                'tempat_lahir' => 'Pati',
                'tanggal_lahir' => '1988-08-21',
                'jenis_kelamin' => 'P',
                'agama' => 'Islam',
                'pendidikan' => 'SLTA / Sederajat',
                'pekerjaan' => 'Pedagang Pasar Pakis',
                'status_kawin' => 'Kawin',
                'wilayah_id' => $getaan?->id,
            ],
            [
                'nik' => '3318190303920003',
                'no_kk' => '3318190303920000',
                'nama_lengkap' => 'Ahmad Rifai',
                'tempat_lahir' => 'Pati',
                'tanggal_lahir' => '1990-11-03',
                'jenis_kelamin' => 'L',
                'agama' => 'Islam',
                'pendidikan' => 'S1',
                'pekerjaan' => 'Petani Tebu',
                'status_kawin' => 'Kawin',
                'wilayah_id' => $jaten?->id,
            ],
        ];

        foreach ($samplePenduduk as $p) {
            Penduduk::updateOrCreate(['nik' => $p['nik']], $p);
        }

        // Jenis Surat Administrasi Desa
        $jenisSuratData = [
            [
                'kode_klasifikasi' => '470',
                'nama_surat' => 'Surat Keterangan Domisili',
                'slug' => 'surat-keterangan-domisili',
                'syarat_dokumen' => 'Foto KTP Asli dan Kartu Keluarga (KK) warga Desa Pakis',
                'template_view' => 'pdf.surat_keterangan',
                'is_active' => true,
            ],
            [
                'kode_klasifikasi' => '503',
                'nama_surat' => 'Surat Keterangan Usaha (SKU)',
                'slug' => 'surat-keterangan-usaha',
                'syarat_dokumen' => 'Foto KTP, KK, dan Foto Tempat Usaha / Kios Pasar',
                'template_view' => 'pdf.surat_keterangan',
                'is_active' => true,
            ],
            [
                'kode_klasifikasi' => '401',
                'nama_surat' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'slug' => 'surat-keterangan-tidak-mampu',
                'syarat_dokumen' => 'Foto KTP, KK, dan Surat Pengantar Ketua RT/RW setempat',
                'template_view' => 'pdf.surat_keterangan',
                'is_active' => true,
            ],
            [
                'kode_klasifikasi' => '331',
                'nama_surat' => 'Surat Pengantar SKCK',
                'slug' => 'surat-pengantar-skck',
                'syarat_dokumen' => 'Foto KTP, KK, dan Akta Kelahiran / Ijazah Terakhir (untuk Polsek Tayu / Polres Pati)',
                'template_view' => 'pdf.surat_keterangan',
                'is_active' => true,
            ],
            [
                'kode_klasifikasi' => '474.1',
                'nama_surat' => 'Surat Keterangan Kelahiran',
                'slug' => 'surat-keterangan-kelahiran',
                'syarat_dokumen' => 'Surat Keterangan Lahir Bidan/RS, KTP Orang Tua, dan Kartu Keluarga',
                'template_view' => 'pdf.surat_keterangan',
                'is_active' => true,
            ],
            [
                'kode_klasifikasi' => '474.2',
                'nama_surat' => 'Surat Pengantar Nikah (N1–N4)',
                'slug' => 'surat-pengantar-nikah',
                'syarat_dokumen' => 'Foto KTP, KK, Akta Kelahiran, dan Surat Pengantar RT/RW (untuk KUA Kec. Tayu)',
                'template_view' => 'pdf.surat_keterangan',
                'is_active' => true,
            ],
        ];

        foreach ($jenisSuratData as $js) {
            JenisSurat::updateOrCreate(['slug' => $js['slug']], $js);
        }

        // APBDes Tahun Berjalan (Pendapatan & Belanja)
        $tahunAktif = (int) date('Y');
        $apbdesData = [
            ['tahun' => $tahunAktif, 'jenis' => 'pendapatan', 'bidang' => 'Dana Desa (APBN)', 'anggaran' => 865000000, 'realisasi' => 780000000, 'keterangan' => 'Transfer Pemerintah Pusat untuk pembangunan dan pemberdayaan'],
            ['tahun' => $tahunAktif, 'jenis' => 'pendapatan', 'bidang' => 'Alokasi Dana Desa (ADD)', 'anggaran' => 410000000, 'realisasi' => 385000000, 'keterangan' => 'Penghasilan tetap perangkat dan operasional pemdes'],
            ['tahun' => $tahunAktif, 'jenis' => 'pendapatan', 'bidang' => 'Pendapatan Asli Desa (PAD Pasar Pakis & BUMDes)', 'anggaran' => 245000000, 'realisasi' => 218000000, 'keterangan' => 'Retribusi kios Pasar Desa Pakis dan unit usaha desa'],
            ['tahun' => $tahunAktif, 'jenis' => 'belanja', 'bidang' => 'Penyelenggaraan Pemerintahan Desa', 'anggaran' => 465000000, 'realisasi' => 412000000, 'keterangan' => 'Pelayanan administrasi terpadu dan operasional balai desa'],
            ['tahun' => $tahunAktif, 'jenis' => 'belanja', 'bidang' => 'Pelaksanaan Pembangunan Desa', 'anggaran' => 640000000, 'realisasi' => 565000000, 'keterangan' => 'Peningkatan jalan lingkungan 6 dukuh, drainase, dan revitalisasi Pasar Pakis'],
            ['tahun' => $tahunAktif, 'jenis' => 'belanja', 'bidang' => 'Pembinaan Kemasyarakatan', 'anggaran' => 165000000, 'realisasi' => 142000000, 'keterangan' => 'Dukungan kegiatan kepemudaan, RT/RW, dan Sedekah Bumi Desa Pakis'],
            ['tahun' => $tahunAktif, 'jenis' => 'belanja', 'bidang' => 'Pemberdayaan Masyarakat', 'anggaran' => 195000000, 'realisasi' => 176000000, 'keterangan' => 'Pelatihan UMKM, ketahanan pangan, dan dukungan petani tebu'],
        ];

        foreach ($apbdesData as $item) {
            Apbdes::updateOrCreate(
                ['tahun' => $item['tahun'], 'jenis' => $item['jenis'], 'bidang' => $item['bidang']],
                ['anggaran' => $item['anggaran'], 'realisasi' => $item['realisasi'], 'keterangan' => $item['keterangan']]
            );
        }

        // Berita, Agenda & Pengumuman Desa Pakis
        $beritaData = [
            [
                'slug' => 'peluncuran-layanan-administrasi-mandiri-desa-pakis',
                'judul' => 'Peluncuran Layanan Administrasi Mandiri Online Desa Pakis',
                'kategori' => 'pengumuman',
                'gambar' => 'images/gapura-desa.jpg',
                'konten' => "Pemerintah Desa Pakis Kecamatan Tayu resmi menghadirkan Sistem Informasi Desa (SID) terintegrasi untuk mempercepat layanan surat keterangan warga.\n\nMelalui portal ini, warga dari 6 dusun (Krajan, Geta'an, Jaten, Karang Tengah, Mbenguk, dan Tanggung) dapat mendaftar menggunakan 16 digit NIK, mengajukan Surat Domisili, SKU, SKTM, hingga Pengantar SKCK dari rumah. Setelah surat berstatus 'Siap Diambil', warga cukup datang ke loket Balai Desa Pakis di Jl. Raya Tayu–Pati Km. 23,2 membawa KTP asli.",
                'published_at' => now()->subDays(1),
            ],
            [
                'slug' => 'karnaval-sedekah-bumi-dan-kirab-tumpeng-hasil-bumi-desa-pakis',
                'judul' => 'Kemeriahan Sedekah Bumi & Kirab Tumpeng Hasil Bumi Warga Desa Pakis',
                'kategori' => 'berita',
                'gambar' => 'images/karnaval-tumpeng.jpg',
                'konten' => "Tradisi tahunan Sedekah Bumi Desa Pakis kembali digelar meriah sebagai wujud syukur atas limpahan panen dan berkah bagi masyarakat.\n\nSalah satu sorotan utama datang dari warga RW 05 Dukuh Geta'an yang mengarak gunungan tumpeng hasil bumi melintasi kawasan SDN Pakis 02 dan jalan utama desa. Momentum budaya ini sekaligus menggerakkan perputaran ekonomi ratusan pedagang kaki lima dan UMKM lokal Kecamatan Tayu.",
                'published_at' => now()->subDays(4),
            ],
            [
                'slug' => 'optimalisasi-pasar-desa-pakis-sejak-1907-untuk-umkm-lokal',
                'judul' => 'Optimalisasi Pasar Desa Pakis (Berdiri 1907) sebagai Sentra UMKM Pagi',
                'kategori' => 'berita',
                'gambar' => 'images/pasar-pakis-1907.svg',
                'konten' => "Berdiri sejak tahun 1907, Pasar Desa Pakis terus ditata agar tetap menjadi urat nadi ekonomi kerakyatan di Kecamatan Tayu.\n\nSetiap pagi sejak pukul 04.30 WIB, los pasar dipadati petani, pedagang sayuran, serta perajin jajanan pasar tradisional. Pemerintah Desa bersama BUMDes dan KDMP Pakis berkomitmen memperkuat fasilitas sanitasi, penataan kios, dan promosi digital bagi pelaku UMKM desa.",
                'published_at' => now()->subDays(8),
            ],
            [
                'slug' => 'pelestarian-sejarah-pg-pakis-baru-1879-dan-kemitraan-petani-tebu',
                'judul' => 'Jejak Sejarah PG Pakis Baru (1879) & Sinergi Agroindustri Tebu Pati Utara',
                'kategori' => 'agenda',
                'gambar' => 'images/pg-pakis-1879.svg',
                'konten' => "Kompleks Pabrik Gula (PG) Pakis Baru yang berakar dari NV Suikerfabriek Pakkies sejak tahun 1879 menjadi salah satu cagar sejarah industri terpenting di Kabupaten Pati.\n\nSelain menjaga bangunan heritage berarsitektur Indische Empire, keberadaan pabrik yang kini dikelola PT Lajuperdana Indah ini terus bersinergi dengan petani tebu lokal di wilayah Pakis dan Tayu dalam mendukung swasembada gula nasional.",
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($beritaData as $b) {
            Berita::updateOrCreate(
                ['slug' => $b['slug']],
                [
                    'user_id' => $admin->id,
                    'judul' => $b['judul'],
                    'kategori' => $b['kategori'],
                    'gambar' => $b['gambar'],
                    'konten' => $b['konten'],
                    'published_at' => $b['published_at'],
                ]
            );
        }

        // Direktori UMKM & Potensi Ekonomi Desa Pakis
        $umkmData = [
            [
                'nama_usaha' => 'Olahan Hasil Bumi & Jajanan Pasar Pakis',
                'pemilik' => 'Ibu Siti Aminah',
                'kategori' => 'Kuliner & Pasar',
                'deskripsi' => 'Menyediakan aneka jajanan pasar pagi khas Tayu (getuk, klepon, kue lumpur, nasi pecel daun jati) di kawasan Pasar Desa Pakis.',
                'no_wa' => '6281234567890',
                'alamat_dusun' => 'Dukuh Krajan RT 01 / RW 01 (Pasar Pakis)',
                'foto_produk' => 'images/pasar-pakis-1907.svg',
            ],
            [
                'nama_usaha' => 'Gula Tebu & Produk Tani Makmur Pakis',
                'pemilik' => 'Kelompok Tani Tebu Mandiri',
                'kategori' => 'Agroindustri',
                'deskripsi' => 'Pemasok hasil perkebunan tebu rakyat dan olahan gula merah tebu murni dari lahan pertanian subur sekitar kawasan PG Pakis Baru.',
                'no_wa' => '6285711223344',
                'alamat_dusun' => 'Dukuh Jaten RT 02 / RW 02',
                'foto_produk' => 'images/agroindustri-tebu.svg',
            ],
            [
                'nama_usaha' => 'Warung Nasi Gandul & Soto Kemiri Mbak Rina',
                'pemilik' => 'Ibu Rina Kusuma',
                'kategori' => 'Kuliner Khas Pati',
                'deskripsi' => 'Sajian hangat Nasi Gandul khas Kabupaten Pati dan soto kemiri racikan bumbu rempah tradisional di tepi Jalan Raya Tayu–Pati.',
                'no_wa' => '6281399887766',
                'alamat_dusun' => 'Dukuh Krajan RT 03 / RW 01',
                'foto_produk' => 'images/pasar-pakis-1907.svg',
            ],
            [
                'nama_usaha' => 'Keripik Tempe & Camilan Desa Geta\'an',
                'pemilik' => 'Mas Eko Prasetyo',
                'kategori' => 'UMKM Pangan',
                'deskripsi' => 'Produksi rumahan keripik tempe renyah, keripik pisang, dan oleh-oleh khas Kecamatan Tayu kemasan higienis siap kirim.',
                'no_wa' => '6285644556677',
                'alamat_dusun' => "Dukuh Geta'an RT 02 / RW 05",
                'foto_produk' => 'images/karnaval-tumpeng.jpg',
            ],
        ];

        foreach ($umkmData as $u) {
            UmkmDesa::updateOrCreate(
                ['nama_usaha' => $u['nama_usaha']],
                $u
            );
        }

        // Contoh Pengajuan Surat & Pengaduan untuk demo dashboard
        $domisili = JenisSurat::where('slug', 'surat-keterangan-domisili')->first();
        if ($domisili && PengajuanSurat::count() === 0) {
            PengajuanSurat::create([
                'user_id' => $warga->id,
                'jenis_surat_id' => $domisili->id,
                'nomor_surat' => '470 / 001 / 33.18.19.2004 / ' . date('Y'),
                'keperluan' => 'Persyaratan administrasi perbankan dan pembukaan rekening BRI Unit Tayu.',
                'status' => 'siap_diambil',
                'catatan_admin' => 'Dokumen telah ditandatangani Kepala Desa Pakis. Silakan ambil di loket dengan membawa KTP asli.',
                'tanggal_siap' => now()->subHours(3),
            ]);
        }

        if (Pengaduan::count() === 0) {
            Pengaduan::create([
                'kode_tiket' => 'ADU-' . date('Ym') . '-PK01',
                'user_id' => $warga->id,
                'tipe_identitas' => 'nik_nama',
                'nama_pelapor' => 'Budi Santoso',
                'nik_pelapor' => '3318190101000001',
                'nik_hash' => hash('sha256', '3318190101000001'),
                'no_wa_pelapor' => '085712345678',
                'kategori' => 'Infrastruktur & Jalan',
                'judul' => 'Perbaikan Lampu Penerangan Jalan Dukuh Geta\'an – SDN Pakis 02',
                'isi_laporan' => 'Mohon peninjauan dua titik lampu penerangan jalan desa di sekitar pertigaan Dukuh Geta\'an dekat SDN Pakis 02 yang padam sejak hujan deras minggu lalu.',
                'lokasi' => "Dukuh Geta'an RW 05",
                'status' => 'diproses',
                'tanggapan_admin' => 'Terima kasih atas laporannya. Tim teknis desa sudah menjadwalkan pengecekan instalasi PJU minggu ini.',
            ]);
        }
    }
}
