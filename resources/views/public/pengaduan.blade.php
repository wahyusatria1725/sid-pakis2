@extends('layouts.public')

@section('content')
<div class="bg-zinc-950 text-white py-12">
    <div class="max-w-3xl mx-auto px-4">
        <span class="text-xs font-bold uppercase tracking-widest text-red-500">Saluran Aspirasi Privat</span>
        <h1 class="font-serif-title text-3xl font-bold mt-2">Formulir Pengaduan Warga Desa Pakis</h1>
        <p class="text-xs sm:text-sm text-zinc-400 mt-2">Isi laporan bersifat tertutup dari publik dan hanya dapat diakses oleh Admin Desa serta pelapor.</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 py-10" x-data="{
    tipe: '{{ old('tipe_identitas', 'anonim') }}',
    namaFile: '',
    ukuranFile: '',
    previewUrl: null,
    pilihFoto(event, sumber) {
        const file = event.target.files[0];
        if (!file) {
            return;
        }

        // Kosongkan input lainnya agar hanya 1 file yang dikirim
        if (sumber === 'kamera' && this.$refs.inputGaleri) {
            this.$refs.inputGaleri.value = '';
        } else if (sumber === 'galeri' && this.$refs.inputKamera) {
            this.$refs.inputKamera.value = '';
        }

        this.namaFile = file.name;
        this.ukuranFile = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

        if (this.previewUrl) {
            URL.revokeObjectURL(this.previewUrl);
        }

        const ext = file.name.split('.').pop().toLowerCase();
        if (['heic', 'heif'].includes(ext)) {
            this.previewUrl = null;
        } else {
            this.previewUrl = URL.createObjectURL(file);
        }
    },
    hapusFoto() {
        if (this.previewUrl) {
            URL.revokeObjectURL(this.previewUrl);
        }
        this.namaFile = '';
        this.ukuranFile = '';
        this.previewUrl = null;
        if (this.$refs.inputKamera) this.$refs.inputKamera.value = '';
        if (this.$refs.inputGaleri) this.$refs.inputGaleri.value = '';
    }
}">
    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-zinc-200">
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-6 text-xs">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label class="block font-bold text-xs uppercase tracking-wider text-zinc-700 mb-3">1. Pilih Mode Identitas Pengirim</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 text-xs">
                    <label class="border p-3.5 rounded-xl cursor-pointer flex items-center gap-2 transition" :class="tipe === 'anonim' ? 'border-zinc-900 bg-zinc-900 text-white font-bold' : 'border-zinc-200 hover:bg-zinc-50'">
                        <input type="radio" name="tipe_identitas" value="anonim" x-model="tipe" class="text-red-600 focus:ring-red-600"> Anonim
                    </label>
                    <label class="border p-3.5 rounded-xl cursor-pointer flex items-center gap-2 transition" :class="tipe === 'nama' ? 'border-zinc-900 bg-zinc-900 text-white font-bold' : 'border-zinc-200 hover:bg-zinc-50'">
                        <input type="radio" name="tipe_identitas" value="nama" x-model="tipe" class="text-red-600 focus:ring-red-600"> Nama Saja
                    </label>
                    <label class="border p-3.5 rounded-xl cursor-pointer flex items-center gap-2 transition" :class="tipe === 'nik' ? 'border-zinc-900 bg-zinc-900 text-white font-bold' : 'border-zinc-200 hover:bg-zinc-50'">
                        <input type="radio" name="tipe_identitas" value="nik" x-model="tipe" class="text-red-600 focus:ring-red-600"> NIK Saja
                    </label>
                    <label class="border p-3.5 rounded-xl cursor-pointer flex items-center gap-2 transition" :class="tipe === 'nik_nama' ? 'border-zinc-900 bg-zinc-900 text-white font-bold' : 'border-zinc-200 hover:bg-zinc-50'">
                        <input type="radio" name="tipe_identitas" value="nik_nama" x-model="tipe" class="text-red-600 focus:ring-red-600"> NIK + Nama
                    </label>
                </div>
            </div>

            <!-- Opsi Enkripsi SHA-256 untuk Mode Anonim -->
            <div x-show="tipe === 'anonim'" class="bg-zinc-50 p-5 rounded-xl border border-zinc-200">
                <label class="block text-xs font-bold text-zinc-900">NIK untuk Pelacakan Riwayat (Opsional &amp; Terenkripsi SHA-256)</label>
                <p class="text-xs text-zinc-500 mt-1 mb-3 leading-relaxed">
                    Jika diisi, NIK diubah menjadi kode hash satu arah sehingga <strong>tidak terlihat di dashboard Admin</strong>, namun Anda tetap bisa melacak seluruh riwayat pengaduan cukup dengan mengetikkan NIK tanpa menghafal Kode Tiket.
                </p>
                <input type="text" name="nik_pelacak" value="{{ old('nik_pelacak') }}" maxlength="16" placeholder="Masukkan 16 digit NIK (opsional)" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div x-show="tipe === 'nama' || tipe === 'nik_nama'">
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Lengkap Pelapor</label>
                <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor', auth()->user()->name ?? '') }}" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div x-show="tipe === 'nik' || tipe === 'nik_nama'">
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">NIK Pelapor (16 Digit)</label>
                <input type="text" name="nik_pelapor" maxlength="16" value="{{ old('nik_pelapor', auth()->user()->nik ?? '') }}" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1.5">Kategori Laporan</label>
                    <select name="kategori" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
                        <option value="Infrastruktur & Jalan" @selected(old('kategori') === 'Infrastruktur & Jalan')>Infrastruktur &amp; Jalan</option>
                        <option value="Pelayanan Publik" @selected(old('kategori') === 'Pelayanan Publik')>Pelayanan Publik</option>
                        <option value="Bantuan Sosial" @selected(old('kategori') === 'Bantuan Sosial')>Bantuan Sosial</option>
                        <option value="Keamanan & Lingkungan" @selected(old('kategori') === 'Keamanan & Lingkungan')>Keamanan &amp; Lingkungan</option>
                        <option value="Lainnya" @selected(old('kategori') === 'Lainnya')>Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1.5">Lokasi Kejadian (Dusun / RT / RW)</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" list="daftarDusunPakis" placeholder="Contoh: Dukuh Geta'an RW 05 / Dukuh Krajan RT 02 RW 01" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
                    <datalist id="daftarDusunPakis">
                        @foreach($wilayah ?? [] as $w)
                            <option value="{{ $w->dusun }} RT {{ $w->rt }} / RW {{ $w->rw }}">
                        @endforeach
                        <option value="Area Pasar Desa Pakis">
                        <option value="Sekitar PG Pakis Baru / Jl. Raya Tayu–Pati">
                        <option value="SDN Pakis 01 / SDN Pakis 02">
                    </datalist>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Judul Pengaduan</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Isi Detail Laporan</label>
                <textarea name="isi_laporan" rows="4" required class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">{{ old('isi_laporan') }}</textarea>
            </div>

            <!-- Upload Foto: Tombol Kamera Langsung & Tombol Galeri Terpisah -->
            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">
                    Foto Bukti Pendukung <span class="font-normal text-zinc-400">(Opsional &bull; Maks. 20 MB)</span>
                </label>

                <!-- Input Khusus Kamera Langsung -->
                <input
                    x-ref="inputKamera"
                    type="file"
                    name="foto_bukti"
                    accept="image/*"
                    capture="environment"
                    @change="pilihFoto($event, 'kamera')"
                    class="hidden"
                >

                <!-- Input Khusus Galeri / Semua Format Gambar -->
                <input
                    x-ref="inputGaleri"
                    type="file"
                    name="foto_bukti"
                    accept="image/*,.heic,.heif"
                    @change="pilihFoto($event, 'galeri')"
                    class="hidden"
                >

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button
                        type="button"
                        @click="$refs.inputKamera.click()"
                        class="flex items-center justify-center gap-2 border-2 border-zinc-900 bg-zinc-900 hover:bg-red-600 hover:border-red-600 text-white rounded-xl py-3 px-4 text-xs font-bold transition cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Ambil Foto (Kamera)</span>
                    </button>

                    <button
                        type="button"
                        @click="$refs.inputGaleri.click()"
                        class="flex items-center justify-center gap-2 border-2 border-dashed border-zinc-300 hover:border-red-500 bg-zinc-50 hover:bg-red-50/40 text-zinc-800 rounded-xl py-3 px-4 text-xs font-bold transition cursor-pointer"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>Pilih dari Galeri</span>
                    </button>
                </div>

                <p class="text-[11px] text-zinc-500 mt-1.5">
                    Mendukung semua format gambar (JPG, JPEG, PNG, WEBP, HEIC, HEIF, GIF, BMP).
                </p>

                <!-- Pratinjau File Terpilih -->
                <div x-show="namaFile !== ''" x-cloak class="mt-3 p-3 bg-zinc-50 border border-zinc-200 rounded-xl flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Pratinjau foto bukti" class="w-12 h-12 rounded-lg object-cover border border-zinc-300 shrink-0">
                        </template>
                        <template x-if="!previewUrl">
                            <div class="w-12 h-12 rounded-lg bg-zinc-900 text-white flex items-center justify-center text-[10px] font-bold shrink-0">
                                FOTO
                            </div>
                        </template>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-zinc-900 truncate" x-text="namaFile"></div>
                            <div class="text-[11px] text-zinc-500" x-text="ukuranFile"></div>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="hapusFoto()"
                        class="text-xs font-bold text-red-600 hover:text-red-700 px-2.5 py-1 rounded-lg hover:bg-red-50 shrink-0 transition"
                    >
                        Hapus
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3.5 rounded-xl font-bold text-sm transition shadow-sm">
                Kirim Pengaduan Sekarang
            </button>
        </form>
    </div>
</div>
@endsection