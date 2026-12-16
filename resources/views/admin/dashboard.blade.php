@extends('layouts.public')

@section('title', 'Panel Administrasi Desa Pakis')

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">Panel Administrasi Desa Pakis</h1>
            <p class="text-xs text-zinc-400 mt-1">{{ auth()->user()->name }} &bull; Peran: {{ strtoupper(auth()->user()->role) }} &bull; Kode Wilayah 33.18.19.2004</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="{{ route('admin.dukuh.index') }}" class="bg-emerald-500 hover:bg-emerald-400 text-zinc-950 px-4 py-2.5 rounded-full text-xs font-extrabold transition">
                Kelola Data Dukuh
            </a>
            <a href="{{ route('admin.ibadah.index') }}" class="bg-white hover:bg-zinc-200 text-zinc-950 px-4 py-2.5 rounded-full text-xs font-extrabold transition">
                Kelola Tempat Ibadah
            </a>
            <a href="{{ route('admin.sekolah.index') }}" class="bg-amber-500 hover:bg-amber-400 text-zinc-950 px-4 py-2.5 rounded-full text-xs font-extrabold transition">
                Kelola Data Sekolah
            </a>
            <a href="{{ route('profile.edit') }}" class="bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">
                Profil Akun
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-xs font-bold transition">Keluar Sistem</button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ tab: 'surat', filterSurat: 'semua', cariSurat: '', filterAdu: 'semua' }">
    <!-- 4 Kartu Ringkasan -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 mb-8">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-zinc-200 shadow-sm cursor-pointer hover:border-amber-400 transition" @click="tab = 'warga'">
            <div class="text-[11px] sm:text-xs font-semibold text-zinc-500">Akun Menunggu Cek NIK</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['warga_pending'] }}</div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-zinc-200 shadow-sm cursor-pointer hover:border-red-400 transition" @click="tab = 'surat'">
            <div class="text-[11px] sm:text-xs font-semibold text-zinc-500">Permohonan Surat Aktif</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-red-600 mt-1">{{ $stats['surat_masuk'] }}</div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-zinc-200 shadow-sm cursor-pointer hover:border-zinc-400 transition" @click="tab = 'pengaduan'">
            <div class="text-[11px] sm:text-xs font-semibold text-zinc-500">Pengaduan Belum Selesai</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-zinc-900 mt-1">{{ $stats['pengaduan_baru'] }}</div>
        </div>
        <div class="bg-zinc-900 text-white p-4 sm:p-5 rounded-2xl shadow-sm cursor-pointer hover:bg-zinc-800 transition" @click="tab = 'penduduk'">
            <div class="text-[11px] sm:text-xs font-semibold text-zinc-400">Database Penduduk</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ number_format($stats['total_penduduk']) }}</div>
        </div>
    </div>

    <!-- Navigasi Pill Tab Admin -->
    <div class="flex flex-wrap gap-2 mb-6 text-xs font-bold">
        <button type="button" @click="tab = 'surat'" :class="tab === 'surat' ? 'bg-zinc-950 text-white' : 'bg-white text-zinc-600 border border-zinc-200'" class="px-4 sm:px-5 py-2.5 rounded-full transition">1. Layanan Surat ({{ $suratList->count() }})</button>
        <button type="button" @click="tab = 'warga'" :class="tab === 'warga' ? 'bg-zinc-950 text-white' : 'bg-white text-zinc-600 border border-zinc-200'" class="px-4 sm:px-5 py-2.5 rounded-full transition">2. Verifikasi NIK Warga ({{ $wargaList->count() }})</button>
        <button type="button" @click="tab = 'pengaduan'" :class="tab === 'pengaduan' ? 'bg-zinc-950 text-white' : 'bg-white text-zinc-600 border border-zinc-200'" class="px-4 sm:px-5 py-2.5 rounded-full transition">3. Pengaduan Privat ({{ $pengaduanList->count() }})</button>
        <button type="button" @click="tab = 'penduduk'" :class="tab === 'penduduk' ? 'bg-zinc-950 text-white' : 'bg-white text-zinc-600 border border-zinc-200'" class="px-4 sm:px-5 py-2.5 rounded-full transition">4. Data &amp; Import Penduduk</button>
        <button type="button" @click="tab = 'publikasi'" :class="tab === 'publikasi' ? 'bg-zinc-950 text-white' : 'bg-white text-zinc-600 border border-zinc-200'" class="px-4 sm:px-5 py-2.5 rounded-full transition">5. Berita, APBDes, UMKM &amp; Fasilitas</button>
    </div>

    <!-- TAB 1: MANAJEMEN SURAT -->
    <div x-show="tab === 'surat'" class="bg-white p-4 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="font-bold text-lg text-zinc-900">Antrean Pengajuan Surat Warga</h2>
            <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                <input type="text" x-model="cariSurat" placeholder="Cari nama / NIK pemohon..." class="w-full sm:w-auto border-zinc-300 rounded-xl text-xs focus:border-red-600 focus:ring-red-600">
                <select x-model="filterSurat" class="w-full sm:w-auto border-zinc-300 rounded-xl text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                    <option value="semua">Semua Status</option>
                    <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                    <option value="sedang_diproses">Sedang Diproses</option>
                    <option value="siap_diambil">Siap Diambil</option>
                    <option value="sudah_diambil">Sudah Diambil</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
        </div>

        @forelse($suratList as $s)
            <div
                x-show="(filterSurat === 'semua' || filterSurat === @js($s->status)) && (@js(strtolower(($s->user->name ?? '') . ' ' . ($s->user->nik ?? '') . ' ' . ($s->jenisSurat->nama_surat ?? '')))).includes(cariSurat.toLowerCase())"
                class="border border-zinc-200 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row justify-between gap-5"
            >
                <div class="space-y-1.5 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-bold uppercase bg-red-50 text-red-600 px-2.5 py-0.5 rounded-full">{{ $s->jenisSurat->nama_surat }}</span>
                        @if($s->nomor_surat)
                            <span class="text-[11px] font-mono bg-zinc-100 text-zinc-700 px-2.5 py-0.5 rounded-full break-all">{{ $s->nomor_surat }}</span>
                        @endif
                    </div>
                    <div class="font-bold text-base text-zinc-900">{{ $s->user->name }}</div>
                    <div class="text-xs text-zinc-500 break-words">
                        NIK: <strong class="text-zinc-800">{{ $s->user->nik }}</strong>
                        &bull; No. KK: {{ $s->user->no_kk }}
                        &bull; WA: {{ $s->user->no_wa ?? '-' }}
                    </div>
                    <div class="text-sm text-zinc-700 pt-1">Keperluan: {{ $s->keperluan }}</div>
                    @if(!empty($s->data_tambahan['keterangan_tambahan']))
                        <div class="text-xs text-zinc-500">Keterangan Tambahan: {{ $s->data_tambahan['keterangan_tambahan'] }}</div>
                    @endif
                    <div class="flex flex-wrap gap-4 pt-1">
                        @if($s->user->foto_ktp_kk)
                            <a href="{{ asset('storage/' . $s->user->foto_ktp_kk) }}" target="_blank" class="text-xs font-bold text-red-600 hover:underline">Cek Foto KTP/KK &rarr;</a>
                        @endif
                        @if($s->lampiran_syarat)
                            <a href="{{ asset('storage/' . $s->lampiran_syarat) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:underline">Unduh Lampiran Syarat &rarr;</a>
                        @endif
                    </div>
                </div>

                <form action="{{ route('admin.surat.update', $s) }}" method="POST" class="flex flex-col gap-2.5 w-full lg:w-auto lg:min-w-[290px]">
                    @csrf @method('PATCH')
                    <select name="status" class="w-full border-zinc-300 rounded-xl text-xs font-bold focus:border-red-600 focus:ring-red-600">
                        <option value="menunggu_verifikasi" @selected($s->status === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                        <option value="sedang_diproses" @selected($s->status === 'sedang_diproses')>Sedang Diproses (NIK Valid)</option>
                        <option value="siap_diambil" @selected($s->status === 'siap_diambil')>Siap Diambil di Balai Desa</option>
                        <option value="sudah_diambil" @selected($s->status === 'sudah_diambil')>Sudah Diambil Warga</option>
                        <option value="ditolak" @selected($s->status === 'ditolak')>Tolak Pengajuan</option>
                    </select>
                    <input type="text" name="nomor_surat" value="{{ $s->nomor_surat }}" placeholder="Nomor Surat (otomatis jika dikosongkan)" class="w-full border-zinc-300 rounded-xl text-xs">
                    <input type="text" name="catatan_admin" value="{{ $s->catatan_admin }}" placeholder="Catatan / Alasan tolak (opsional)" class="w-full border-zinc-300 rounded-xl text-xs">
                    <div class="flex gap-2">
                        <button type="submit" class="flex-grow bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-xl text-xs font-bold transition">Simpan Status</button>
                        <a href="{{ route('admin.surat.cetak', $s) }}" target="_blank" class="bg-zinc-900 hover:bg-zinc-800 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition shrink-0">Cetak PDF</a>
                    </div>
                </form>
            </div>
        @empty
            <p class="text-sm text-zinc-500">Belum ada pengajuan surat masuk.</p>
        @endforelse
    </div>

    <!-- TAB 2: VERIFIKASI AKUN NIK WARGA -->
    <div x-show="tab === 'warga'" x-cloak class="bg-white p-4 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-4">
        <h2 class="font-bold text-lg text-zinc-900">Verifikasi Pendaftaran Akun NIK Warga</h2>
        @forelse($wargaList as $w)
            <div class="border border-zinc-200 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-zinc-900">{{ $w->name }}</span>
                        <span class="text-xs text-zinc-500">({{ $w->nik }})</span>
                        @if($w->penduduk)
                            <span class="text-[10px] font-bold bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">Terdata di Monografi Penduduk</span>
                        @endif
                    </div>
                    <div class="text-xs text-zinc-500 break-words">
                        KK: {{ $w->no_kk }} &bull; WA: {{ $w->no_wa ?? '-' }} &bull; Status:
                        <strong class="{{ $w->status_verifikasi === 'verified' ? 'text-emerald-700' : ($w->status_verifikasi === 'rejected' ? 'text-red-600' : 'text-amber-600') }}">
                            {{ strtoupper($w->status_verifikasi) }}
                        </strong>
                    </div>
                    @if($w->foto_ktp_kk)
                        <a href="{{ asset('storage/' . $w->foto_ktp_kk) }}" target="_blank" class="text-xs font-bold text-red-600 hover:underline inline-block">Buka Lampiran KTP/KK &rarr;</a>
                    @endif
                </div>
                <form action="{{ route('admin.warga.verifikasi', $w) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:w-auto">
                    @csrf @method('PATCH')
                    <input type="text" name="catatan_verifikasi" value="{{ $w->catatan_verifikasi }}" placeholder="Catatan verifikasi (opsional)" class="w-full sm:w-auto border-zinc-300 rounded-xl text-xs">
                    <div class="flex gap-2">
                        <button name="status_verifikasi" value="verified" class="flex-1 sm:flex-none bg-zinc-900 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition">Validasi Warga</button>
                        <button name="status_verifikasi" value="rejected" class="flex-1 sm:flex-none bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition">Tolak</button>
                    </div>
                </form>
            </div>
        @empty
            <p class="text-sm text-zinc-500">Belum ada akun warga terdaftar.</p>
        @endforelse
    </div>

    <!-- TAB 3: PENGADUAN PRIVAT -->
    <div x-show="tab === 'pengaduan'" x-cloak class="bg-white p-4 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-lg text-zinc-900">Kotak Pengaduan &amp; Aspirasi Privat Warga</h2>
                <p class="text-xs text-zinc-500">Identitas pelapor menjaga privasi sesuai mode yang dipilih warga saat melapor.</p>
            </div>
            <select x-model="filterAdu" class="w-full sm:w-auto border-zinc-300 rounded-xl text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                <option value="semua">Semua Status ({{ $pengaduanList->count() }})</option>
                <option value="menunggu">Menunggu Verifikasi</option>
                <option value="diproses">Sedang Diproses</option>
                <option value="selesai">Selesai</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </div>

        @forelse($pengaduanList as $p)
            <div
                x-show="filterAdu === 'semua' || filterAdu === @js(strtolower($p->status))"
                x-data="{
                    status: @js($p->status),
                    tanggapan: @js($p->tanggapan_admin ?? ''),
                    templates: [
                        {
                            label: 'Diterima & Diverifikasi',
                            status: 'diproses',
                            teks: 'Terima kasih atas laporan Anda. Pengaduan telah diterima dan diverifikasi oleh Perangkat Desa Pakis untuk segera ditindaklanjuti.'
                        },
                        {
                            label: 'Tinjau Lapangan (Kadus/RT)',
                            status: 'diproses',
                            teks: 'Laporan telah diteruskan kepada Kepala Dusun dan Ketua RT/RW setempat untuk dilakukan pengecekan langsung di lokasi.'
                        },
                        {
                            label: 'Selesai Ditindaklanjuti',
                            status: 'selesai',
                            teks: 'Pengaduan Anda telah selesai ditindaklanjuti oleh Pemerintah Desa Pakis. Terima kasih atas partisipasi Anda dalam membangun desa.'
                        },
                        {
                            label: 'Selesai (Musyawarah)',
                            status: 'selesai',
                            teks: 'Permasalahan yang dilaporkan telah diselesaikan melalui koordinasi dan musyawarah Perangkat Desa Pakis bersama pihak terkait.'
                        },
                        {
                            label: 'Bukti/Lokasi Kurang Jelas',
                            status: 'ditolak',
                            teks: 'Mohon maaf, laporan belum dapat diproses karena keterangan lokasi atau bukti pendukung kurang jelas. Silakan ajukan ulang atau datang ke Balai Desa Pakis.'
                        },
                        {
                            label: 'Di Luar Kewenangan Desa',
                            status: 'ditolak',
                            teks: 'Mohon maaf, hal yang dilaporkan merupakan kewenangan instansi tingkat Kecamatan/Kabupaten. Pemerintah Desa Pakis siap membantu surat pengantar jika diperlukan.'
                        }
                    ],
                    syncSelectValue(targetStatus) {
                        const el = this.$refs.statusSelect;
                        if (!el) return targetStatus;
                        const found = Array.from(el.options).find(o => o.value.toLowerCase() === targetStatus.toLowerCase());
                        return found ? found.value : targetStatus;
                    },
                    onStatusChange() {
                        const cocok = this.templates.find(t => t.status === this.status.toLowerCase());
                        if (cocok) {
                            this.tanggapan = cocok.teks;
                        }
                    },
                    pilihTemplate(item) {
                        this.status = this.syncSelectValue(item.status);
                        this.tanggapan = item.teks;
                    }
                }"
                class="border border-zinc-200 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row justify-between gap-5"
            >
                <!-- Detail Laporan Warga -->
                <div class="space-y-2 min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-mono font-bold bg-zinc-900 text-white px-2.5 py-0.5 rounded-full">
                            {{ $p->kode_tiket ?? 'ADU-' . $p->id }}
                        </span>
                        @if(!empty($p->kategori))
                            <span class="text-[11px] font-bold uppercase bg-red-50 text-red-600 px-2.5 py-0.5 rounded-full">
                                {{ $p->kategori }}
                            </span>
                        @endif
                        <span class="text-[11px] text-zinc-400">
                            {{ $p->created_at?->format('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <h3 class="font-bold text-base text-zinc-900">{{ $p->judul }}</h3>

                    <div class="text-xs text-zinc-500">
                        Pelapor:
                        <strong class="text-zinc-800">
                            @if(($p->mode_identitas ?? '') === 'anonim')
                                Anonim (Identitas Disembunyikan)
                            @elseif(($p->mode_identitas ?? '') === 'nik')
                                Warga Terverifikasi (Mode NIK Terenkripsi)
                            @else
                                {{ $p->nama_pelapor ?? 'Anonim' }}
                            @endif
                        </strong>
                        @if(!empty($p->lokasi))
                            &bull; Lokasi: <span class="text-zinc-700 font-medium">{{ $p->lokasi }}</span>
                        @endif
                    </div>

                    <p class="text-sm text-zinc-700 whitespace-pre-line pt-1">{{ $p->isi_laporan }}</p>

                    @if($p->foto_bukti)
                        <div class="pt-1">
                            <a href="{{ asset('storage/' . $p->foto_bukti) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:underline">
                                Lihat Foto Bukti Lampiran &rarr;
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Form Tindak Lanjut Admin -->
                <form action="{{ route('admin.pengaduan.update', $p) }}" method="POST" class="flex flex-col gap-3 w-full lg:w-[380px] shrink-0 bg-zinc-50 p-4 rounded-xl border border-zinc-200/80">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Status Pengaduan</label>
                        <select
                            x-ref="statusSelect"
                            name="status"
                            x-model="status"
                            @change="onStatusChange()"
                            class="w-full rounded-xl border-zinc-300 text-xs font-bold focus:border-red-600 focus:ring-red-600"
                        >
                            <option value="menunggu">Menunggu Verifikasi</option>
                            <option value="diproses">Sedang Diproses</option>
                            <option value="selesai">Selesai</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-[11px] font-bold text-zinc-700">Template Tanggapan Cepat:</label>
                            <button
                                type="button"
                                @click="tanggapan = ''"
                                class="text-[11px] font-semibold text-zinc-400 hover:text-red-600 transition"
                            >
                                Kosongkan
                            </button>
                        </div>

                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(item, idx) in templates" :key="idx">
                                <button
                                    type="button"
                                    @click="pilihTemplate(item)"
                                    :class="tanggapan === item.teks
                                        ? 'bg-zinc-900 text-white border-zinc-900'
                                        : 'bg-white hover:bg-red-50 text-zinc-700 hover:text-red-700 border-zinc-200'"
                                    class="text-[11px] font-semibold px-2.5 py-1 rounded-lg border transition text-left"
                                    x-text="item.label"
                                ></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">
                            Tanggapan Resmi Pemerintah Desa
                            <span class="font-normal text-zinc-400">(bisa diedit manual)</span>
                        </label>
                        <textarea
                            name="tanggapan_admin"
                            rows="3"
                            x-model="tanggapan"
                            placeholder="Pilih status atau klik salah satu template di atas..."
                            class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600"
                        ></textarea>
                    </div>

                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-xl text-xs font-bold transition">
                        Simpan Tanggapan Pengaduan
                    </button>
                </form>
            </div>
        @empty
            <p class="text-sm text-zinc-500">Belum ada pengaduan warga yang masuk.</p>
        @endforelse
    </div>

    <!-- TAB 4: DATA & IMPORT EXCEL PENDUDUK -->
    <div x-show="tab === 'penduduk'" x-cloak class="bg-white p-4 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-6">
        <div>
            <h2 class="font-bold text-lg text-zinc-900">Import Data Kependudukan Desa Pakis (Excel)</h2>
            <p class="text-xs text-zinc-600 mt-1">Unggah file Excel (.xlsx / .csv) dengan header kolom: <code class="bg-zinc-100 px-1.5 py-0.5 rounded break-all">no_kk, nik, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, pendidikan, pekerjaan, dusun, rw, rt</code>.</p>
            <form action="{{ route('admin.penduduk.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center mt-4">
                @csrf
                <input type="file" name="file_excel" required class="border border-zinc-300 p-2 rounded-xl text-xs">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition">Import Sekarang</button>
            </form>
        </div>

        <div class="border-t border-zinc-100 pt-5">
            <h3 class="font-bold text-sm text-zinc-900 mb-3">Daftar Penduduk Terdata ({{ $pendudukList->total() }} Jiwa)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left min-w-[600px]">
                    <thead class="bg-zinc-950 text-white uppercase">
                        <tr>
                            <th class="p-3 rounded-tl-xl">NIK</th>
                            <th class="p-3">Nama Lengkap</th>
                            <th class="p-3">L/P</th>
                            <th class="p-3">Pekerjaan</th>
                            <th class="p-3 rounded-tr-xl">Wilayah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200">
                        @forelse($pendudukList as $pend)
                            <tr class="hover:bg-zinc-50">
                                <td class="p-3 font-mono text-zinc-700">{{ $pend->nik }}</td>
                                <td class="p-3 font-semibold text-zinc-900">{{ $pend->nama_lengkap }}</td>
                                <td class="p-3">{{ $pend->jenis_kelamin }}</td>
                                <td class="p-3 text-zinc-600">{{ $pend->pekerjaan ?? '-' }}</td>
                                <td class="p-3 text-zinc-600">{{ $pend->wilayah ? "{$pend->wilayah->dusun} RT {$pend->wilayah->rt}/RW {$pend->wilayah->rw}" : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-zinc-500">Belum ada data penduduk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $pendudukList->links() }}
            </div>
        </div>
    </div>

    <!-- TAB 5: PUBLIKASI BERITA, APBDES, UMKM & FASILITAS DESA -->
    <div x-show="tab === 'publikasi'" x-cloak class="space-y-6 sm:space-y-8">
        <!-- Banner Pintas Kelola Sekolah & Tempat Ibadah -->
        <div class="bg-zinc-900 text-white p-5 sm:p-6 rounded-2xl border border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Fasilitas Pendidikan &amp; Keagamaan</span>
                <h3 class="font-serif-title text-lg sm:text-xl font-bold mt-0.5">Kelola Data Sekolah, Masjid &amp; Mushola</h3>
                <p class="text-xs text-zinc-400 mt-1">Tambah, edit, atur rasio foto, atau hapus data pendidikan dan sarana ibadah yang tampil di halaman Profil Desa.</p>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="{{ route('admin.sekolah.index') }}" class="bg-amber-500 hover:bg-amber-400 text-zinc-950 px-4 py-2.5 rounded-xl text-xs font-extrabold transition">Kelola Sekolah &rarr;</a>
                <a href="{{ route('admin.ibadah.index') }}" class="bg-white hover:bg-zinc-200 text-zinc-950 px-4 py-2.5 rounded-xl text-xs font-extrabold transition">Kelola Tempat Ibadah &rarr;</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-5 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-3">
                @csrf
                <h3 class="font-bold text-base text-zinc-900">Tambah Berita / Pengumuman</h3>
                <input type="text" name="judul" placeholder="Judul Berita" required class="w-full border-zinc-300 rounded-xl text-xs">
                <select name="kategori" class="w-full border-zinc-300 rounded-xl text-xs">
                    <option value="berita">Berita Desa</option>
                    <option value="agenda">Agenda Kegiatan</option>
                    <option value="pengumuman">Pengumuman</option>
                </select>
                <textarea name="konten" rows="4" placeholder="Isi berita..." required class="w-full border-zinc-300 rounded-xl text-xs"></textarea>
                <input type="file" name="gambar" accept="image/*" class="w-full text-[11px] text-zinc-600">
                <button type="submit" class="w-full bg-zinc-900 hover:bg-red-600 text-white py-2.5 rounded-xl text-xs font-bold transition">Publikasikan</button>
            </form>

            <form action="{{ route('admin.apbdes.store') }}" method="POST" class="bg-white p-5 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-3">
                @csrf
                <h3 class="font-bold text-base text-zinc-900">Input Realisasi APBDes</h3>
                <input type="number" name="tahun" value="{{ date('Y') }}" required class="w-full border-zinc-300 rounded-xl text-xs">
                <select name="jenis" class="w-full border-zinc-300 rounded-xl text-xs">
                    <option value="belanja">Belanja Desa</option>
                    <option value="pendapatan">Pendapatan Desa</option>
                </select>
                <input type="text" name="bidang" placeholder="Nama Bidang (Misal: Pembangunan Desa)" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="number" name="anggaran" placeholder="Pagu Anggaran (Rp)" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="number" name="realisasi" placeholder="Realisasi (Rp)" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="text" name="keterangan" placeholder="Keterangan singkat (opsional)" class="w-full border-zinc-300 rounded-xl text-xs">
                <button type="submit" class="w-full bg-zinc-900 hover:bg-red-600 text-white py-2.5 rounded-xl text-xs font-bold transition">Simpan APBDes</button>
            </form>

            <form action="{{ route('admin.umkm.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-5 sm:p-6 rounded-2xl border border-zinc-200 shadow-sm space-y-3">
                @csrf
                <h3 class="font-bold text-base text-zinc-900">Tambah Direktori UMKM Desa</h3>
                <input type="text" name="nama_usaha" placeholder="Nama Usaha" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="text" name="pemilik" placeholder="Nama Pemilik" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="text" name="kategori" placeholder="Kategori (Kuliner / Agroindustri / Jasa)" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="text" name="no_wa" placeholder="No WA (Contoh: 628123456789)" required class="w-full border-zinc-300 rounded-xl text-xs">
                <input type="text" name="alamat_dusun" placeholder="Dusun / RT / RW" class="w-full border-zinc-300 rounded-xl text-xs">
                <textarea name="deskripsi" rows="2" placeholder="Deskripsi produk..." required class="w-full border-zinc-300 rounded-xl text-xs"></textarea>
                <input type="file" name="foto_produk" accept="image/*" class="w-full text-[11px] text-zinc-600">
                <button type="submit" class="w-full bg-zinc-900 hover:bg-red-600 text-white py-2.5 rounded-xl text-xs font-bold transition">Simpan UMKM</button>
            </form>
        </div>

        <!-- Daftar Konten Tersimpan dengan Opsi Hapus -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
            <div class="bg-white p-5 rounded-2xl border border-zinc-200 space-y-3">
                <h4 class="font-bold text-sm text-zinc-900">Daftar Berita ({{ $beritaList->count() }})</h4>
                @foreach($beritaList as $b)
                    <div class="flex items-start justify-between gap-2 border-b border-zinc-100 pb-2">
                        <span class="text-zinc-700 font-medium line-clamp-2">{{ $b->judul }}</span>
                        <form action="{{ route('admin.berita.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-bold shrink-0">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-5 rounded-2xl border border-zinc-200 space-y-3">
                <h4 class="font-bold text-sm text-zinc-900">Daftar APBDes ({{ $apbdesList->count() }})</h4>
                @foreach($apbdesList as $a)
                    <div class="flex items-start justify-between gap-2 border-b border-zinc-100 pb-2">
                        <div>
                            <div class="font-medium text-zinc-800">{{ $a->bidang }}</div>
                            <div class="text-[10px] text-zinc-400">{{ $a->tahun }} &bull; {{ strtoupper($a->jenis) }}</div>
                        </div>
                        <form action="{{ route('admin.apbdes.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus pos APBDes ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-bold shrink-0">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="bg-white p-5 rounded-2xl border border-zinc-200 space-y-3">
                <h4 class="font-bold text-sm text-zinc-900">Daftar UMKM ({{ $umkmList->count() }})</h4>
                @foreach($umkmList as $u)
                    <div class="flex items-start justify-between gap-2 border-b border-zinc-100 pb-2">
                        <div>
                            <div class="font-medium text-zinc-800">{{ $u->nama_usaha }}</div>
                            <div class="text-[10px] text-zinc-400">{{ $u->pemilik }}</div>
                        </div>
                        <form action="{{ route('admin.umkm.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus UMKM ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline font-bold shrink-0">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection