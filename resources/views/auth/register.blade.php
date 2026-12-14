@extends('layouts.public')

@section('title', 'Daftar Akun Warga (NIK) - Pemerintah Desa Pakis')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white border border-zinc-200 rounded-3xl shadow-xl overflow-hidden">
        <!-- Header Form -->
        <div class="bg-zinc-950 text-white px-8 py-7 border-b border-zinc-800">
            <span class="inline-block text-[11px] font-bold uppercase tracking-widest text-amber-400 bg-white/10 px-3 py-1 rounded-full mb-2">
                Layanan Mandiri Kependudukan
            </span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold">Registrasi Akun Warga Desa Pakis</h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-1.5">
                Isi data diri sesuai KTP/KK. Jika NIK &amp; No. KK sudah terdata di monografi desa, akun langsung terverifikasi otomatis.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-xl text-xs space-y-1">
                    <div class="font-bold">Periksa kembali data pendaftaran Anda:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Identitas Kependudukan -->
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="nik" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">NIK (16 Digit) *</label>
                    <input id="nik" type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required autofocus
                           placeholder="331819xxxxxxxxxx"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="no_kk" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Nomor KK (16 Digit) *</label>
                    <input id="no_kk" type="text" name="no_kk" value="{{ old('no_kk') }}" maxlength="16" required
                           placeholder="331819xxxxxxxxxx"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Nama Lengkap (Sesuai KTP) *</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Masukkan nama lengkap"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="no_wa" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">No. WhatsApp Aktif *</label>
                    <input id="no_wa" type="text" name="no_wa" value="{{ old('no_wa') }}" required
                           placeholder="Contoh: 081234567890"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <!-- Tempat, Tanggal Lahir & Jenis Kelamin -->
            <div class="grid sm:grid-cols-3 gap-5">
                <div>
                    <label for="tempat_lahir" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Tempat Lahir *</label>
                    <input id="tempat_lahir" type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                           placeholder="Contoh: Pati"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Tanggal Lahir *</label>
                    <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required
                            class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <!-- Pekerjaan & Wilayah Dusun/RW/RT -->
            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="pekerjaan" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Pekerjaan *</label>
                    <input id="pekerjaan" type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" required
                           placeholder="Contoh: Petani / Wiraswasta / Karyawan PG"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="wilayah_id" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Wilayah Dusun / RW / RT *</label>
                    <select id="wilayah_id" name="wilayah_id" required
                            class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                        <option value="">-- Pilih Dusun / RW / RT --</option>
                        @foreach($wilayahList as $w)
                            <option value="{{ $w->id }}" {{ (string) old('wilayah_id') === (string) $w->id ? 'selected' : '' }}>
                                {{ $w->dusun }} — RW {{ $w->rw }} / RT {{ $w->rt }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Akun Login & Unggah KTP -->
            <div class="border-t border-zinc-200 pt-6 grid sm:grid-cols-3 gap-5">
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Email Aktif *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Kata Sandi *</label>
                    <input id="password" type="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Ulangi Sandi *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           placeholder="Ketik ulang sandi"
                           class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div>
                <label for="foto_ktp" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Unggah Foto KTP / Kartu Keluarga *</label>
                <input id="foto_ktp" type="file" name="foto_ktp" accept="image/*" required
                       class="w-full text-xs text-zinc-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-zinc-900 file:text-white hover:file:bg-red-600 border border-zinc-300 rounded-xl p-1.5">
                <p class="text-[11px] text-zinc-400 mt-1">Format JPG/PNG maksimal 2 MB. Digunakan perangkat desa untuk verifikasi NIK.</p>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-zinc-600 hover:text-red-600">
                    Sudah punya akun NIK? Masuk di sini
                </a>
                <button type="submit" class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-8 py-3.5 rounded-xl transition shadow-md">
                    Daftar Akun Warga
                </button>
            </div>
        </form>
    </div>
</section>
@endsection
