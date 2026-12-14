@extends('layouts.public')

@section('title', 'Potensi Desa & Direktori UMKM Pakis - Kec. Tayu, Kab. Pati')

@section('content')
<section class="bg-zinc-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Ekonomi Kerakyatan Desa Pakis</span>
            <h1 class="font-serif-title text-3xl sm:text-4xl font-bold mt-2">Pasar Desa Pakis (1907), Agroindustri &amp; UMKM</h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2 max-w-2xl">
                Dukung produk lokal warga Desa Pakis mulai dari kuliner pagi Pasar Pakis, hasil tani tebu, hingga olahan camilan khas Kecamatan Tayu.
            </p>
        </div>

        <form action="{{ route('public.umkm.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk atau usaha..." class="w-full md:w-64 rounded-full border-zinc-700 bg-zinc-900 text-white placeholder-zinc-400 text-xs px-4 py-2.5 focus:border-red-600 focus:ring-red-600">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-xs font-bold transition shrink-0">Cari</button>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <!-- Highlight 3 Pilar Ekonomi Desa Pakis -->
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 space-y-2">
            <span class="text-[11px] font-bold uppercase text-amber-700 bg-amber-100 px-2.5 py-1 rounded-full">Berdiri 1907</span>
            <h2 class="font-serif-title text-xl font-bold text-zinc-900 pt-1">Pasar Desa Pakis</h2>
            <p class="text-xs text-zinc-600 leading-relaxed">Sentra kuliner pagi &amp; transaksi kebutuhan pokok warga Tayu sejak 1907, menjadi penopang PAD dan ekonomi mikro desa.</p>
        </div>
        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 space-y-2">
            <span class="text-[11px] font-bold uppercase text-red-700 bg-red-100 px-2.5 py-1 rounded-full">Sejak 1879</span>
            <h2 class="font-serif-title text-xl font-bold text-zinc-900 pt-1">Agroindustri Tebu &amp; PG Pakis Baru</h2>
            <p class="text-xs text-zinc-600 leading-relaxed">Kemitraan petani tebu lokal dengan PG Pakis Baru (PT Lajuperdana Indah) yang menyerap tenaga kerja dan menghidupkan usaha pendukung.</p>
        </div>
        <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-6 space-y-2">
            <span class="text-[11px] font-bold uppercase text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-full">Kelembagaan Ekonomi</span>
            <h2 class="font-serif-title text-xl font-bold text-zinc-900 pt-1">BUMDes &amp; KDMP Pakis</h2>
            <p class="text-xs text-zinc-600 leading-relaxed">Penguatan ketahanan pangan desa, gerakan pangan murah, serta pendampingan perizinan NIB/SKU bagi pelaku UMKM lokal.</p>
        </div>
    </div>

    <!-- Filter Kategori UMKM -->
    <div class="flex flex-wrap gap-2 text-xs font-bold">
        <a href="{{ route('public.umkm.index', ['kategori' => 'semua', 'q' => $q]) }}"
           class="px-4 py-2 rounded-full transition {{ $kategori === 'semua' ? 'bg-zinc-950 text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200' }}">
            Semua Usaha
        </a>
        @foreach($kategoriList as $kat)
            <a href="{{ route('public.umkm.index', ['kategori' => $kat, 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ $kategori === $kat ? 'bg-red-600 text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200' }}">
                {{ $kat }}
            </a>
        @endforeach
    </div>

    <!-- Daftar UMKM -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($umkm as $u)
            <div class="bg-white border border-zinc-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="h-48 bg-zinc-100 relative overflow-hidden">
                        <img src="{{ asset($u->foto_produk ?: 'images/pasar-pakis-1907.svg') }}" alt="{{ $u->nama_usaha }}" class="w-full h-full object-cover">
                        <span class="absolute top-3 left-3 text-[10px] font-bold uppercase tracking-wider bg-zinc-950/80 text-amber-300 px-3 py-1 rounded-full">
                            {{ $u->kategori }}
                        </span>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-zinc-900">{{ $u->nama_usaha }}</h3>
                        <p class="text-xs text-zinc-500 mt-1">{{ $u->pemilik }} • {{ $u->alamat_dusun }}</p>
                        <p class="text-xs sm:text-sm text-zinc-600 mt-3 leading-relaxed">{{ $u->deskripsi }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $u->no_wa) }}" target="_blank" rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold py-3 rounded-xl transition">
                        Pesan / Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-zinc-50 border border-zinc-200 rounded-2xl p-10 text-center text-sm text-zinc-500">
                Belum ada data UMKM untuk kategori/pencarian ini.
            </div>
        @endforelse
    </div>
</section>
@endsection
