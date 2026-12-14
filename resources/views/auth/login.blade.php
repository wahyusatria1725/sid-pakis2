@extends('layouts.public')

@section('title', 'Masuk Portal Desa Pakis - Kec. Tayu, Kab. Pati')

@section('content')
<section class="relative py-12 sm:py-16 overflow-hidden">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 bg-white border border-zinc-200 rounded-3xl shadow-xl overflow-hidden">
            <!-- Sisi Kiri: Visual Identitas Desa Pakis -->
            <div class="lg:col-span-5 relative bg-zinc-950 text-white p-8 flex flex-col justify-between min-h-[280px]">
                <div class="absolute inset-0 bg-cover bg-center opacity-35" style="background-image: url('{{ asset('images/gapura-desa.jpg') }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-zinc-950/75 to-zinc-950/60"></div>

                <div class="relative z-10 flex items-center gap-3">
                    <div class="bg-white p-1 rounded-xl shrink-0">
                        <img src="{{ asset('images/logo-desa.jpg') }}" alt="Logo Desa Pakis" class="h-10 w-auto rounded-lg">
                    </div>
                    <div>
                        <div class="text-xs font-extrabold uppercase tracking-wider">Pemerintah Desa Pakis</div>
                        <div class="text-[11px] text-zinc-400">Kec. Tayu, Kab. Pati</div>
                    </div>
                </div>

                <div class="relative z-10 space-y-3 mt-10">
                    <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-amber-400 bg-white/10 px-3 py-1 rounded-full border border-white/15">
                        Akses Layanan Terpadu
                    </span>
                    <h1 class="font-serif-title text-2xl sm:text-3xl font-bold leading-snug">
                        Portal Layanan Warga &amp; Perangkat Desa
                    </h1>
                    <p class="text-xs text-zinc-300 leading-relaxed">
                        Masuk menggunakan 16 digit NIK untuk pengajuan surat keterangan mandiri, atau email resmi bagi Perangkat Desa / Kepala Desa.
                    </p>
                </div>

                <div class="relative z-10 pt-6 border-t border-white/10 text-[11px] text-zinc-400">
                    Butuh bantuan? Kunjungi loket Balai Desa Pakis (Senin–Jumat, 08.00–14.00 WIB).
                </div>
            </div>

            <!-- Sisi Kanan: Form Login -->
            <div class="lg:col-span-7 p-8 sm:p-10">
                <div class="mb-6">
                    <h2 class="font-serif-title text-2xl font-bold text-zinc-900">Masuk ke Akun Anda</h2>
                    <p class="text-xs text-zinc-500 mt-1">Masukkan NIK 16 digit (Warga) atau Email (Admin / Kades)</p>
                </div>

                @if (session('status'))
                    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">NIK atau Email</label>
                        <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus
                               placeholder="Contoh: 331819xxxxxxxxxx atau admin@pakis-tayu.desa.id"
                               class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                        @error('login')
                            <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-zinc-700 mb-1.5">Kata Sandi</label>
                        <input id="password" type="password" name="password" required
                               placeholder="Masukkan kata sandi"
                               class="w-full rounded-xl border-zinc-300 text-sm focus:border-red-600 focus:ring-red-600">
                        @error('password')
                            <p class="text-xs text-red-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-zinc-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-zinc-300 text-red-600 focus:ring-red-600">
                            <span>Ingat perangkat ini</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-zinc-500 hover:text-red-600 font-medium">Lupa kata sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold text-sm py-3.5 rounded-xl transition shadow-md">
                        Masuk Sekarang
                    </button>

                    <div class="pt-4 border-t border-zinc-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-600">
                        <span>Belum punya akun warga?</span>
                        <a href="{{ route('register') }}" class="font-bold text-red-600 hover:underline">
                            Daftar Akun NIK Gratis &rarr;
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
