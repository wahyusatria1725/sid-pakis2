@extends('layouts.public')

@section('content')
<div class="bg-zinc-950 text-white py-12">
    <div class="max-w-3xl mx-auto px-4">
        <span class="text-xs font-bold uppercase tracking-widest text-red-500">Saluran Aspirasi Privat</span>
        <h1 class="font-serif-title text-3xl font-bold mt-2">Formulir Pengaduan Warga Desa Pakis</h1>
        <p class="text-xs sm:text-sm text-zinc-400 mt-2">Isi laporan bersifat tertutup dari publik dan hanya dapat diakses oleh Admin Desa serta pelapor.</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 py-10" x-data="{ tipe: 'anonim' }">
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
                <label class="block text-xs font-bold text-zinc-900">NIK untuk Pelacakan Riwayat (Opsional & Terenkripsi SHA-256)</label>
                <p class="text-xs text-zinc-500 mt-1 mb-3 leading-relaxed">
                    Jika diisi, NIK diubah menjadi kode hash satu arah sehingga <strong>tidak terlihat di dashboard Admin</strong>, namun Anda tetap bisa melacak seluruh riwayat pengaduan cukup dengan mengetikkan NIK tanpa menghafal Kode Tiket.
                </p>
                <input type="text" name="nik_pelacak" maxlength="16" placeholder="Masukkan 16 digit NIK (opsional)" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div x-show="tipe === 'nama' || tipe === 'nik_nama'">
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Lengkap Pelapor</label>
                <input type="text" name="nama_pelapor" value="{{ auth()->user()->name ?? '' }}" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div x-show="tipe === 'nik' || tipe === 'nik_nama'">
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">NIK Pelapor (16 Digit)</label>
                <input type="text" name="nik_pelapor" maxlength="16" value="{{ auth()->user()->nik ?? '' }}" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1.5">Kategori Laporan</label>
                    <select name="kategori" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
                        <option value="Infrastruktur & Jalan">Infrastruktur & Jalan</option>
                        <option value="Pelayanan Publik">Pelayanan Publik</option>
                        <option value="Bantuan Sosial">Bantuan Sosial</option>
                        <option value="Keamanan & Lingkungan">Keamanan & Lingkungan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1.5">Lokasi Kejadian (Dusun / RT / RW)</label>
                    <input type="text" name="lokasi" list="daftarDusunPakis" placeholder="Contoh: Dukuh Geta'an RW 05 / Dukuh Krajan RT 02 RW 01" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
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
                <input type="text" name="judul" required class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Isi Detail Laporan</label>
                <textarea name="isi_laporan" rows="4" required class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-zinc-700 mb-1.5">Foto Bukti Pendukung (Opsional, Maks 2MB)</label>
                <input type="file" name="foto_bukti" accept="image/*" class="text-xs text-zinc-600">
            </div>

            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3.5 rounded-xl font-bold text-sm transition shadow-sm">
                Kirim Pengaduan Sekarang
            </button>
        </form>
    </div>
</div>
@endsection