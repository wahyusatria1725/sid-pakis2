@extends('layouts.public')

@section('title', 'Berita & Pengumuman Desa Pakis - Kec. Tayu, Kab. Pati')

@section('content')
<section class="bg-zinc-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Kabar &amp; Informasi Resmi</span>
            <h1 class="font-serif-title text-3xl sm:text-4xl font-bold mt-2">Berita, Agenda &amp; Pengumuman Desa</h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2">Informasi kegiatan pemerintahan, tradisi Sedekah Bumi, Pasar Pakis, dan layanan warga.</p>
        </div>

        <form action="{{ route('public.berita.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="hidden" name="kategori" value="{{ $kategori }}">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari berita atau pengumuman..." class="w-full md:w-64 rounded-full border-zinc-700 bg-zinc-900 text-white placeholder-zinc-400 text-xs px-4 py-2.5 focus:border-red-600 focus:ring-red-600">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-xs font-bold transition shrink-0">Cari</button>
        </form>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <!-- Filter Kategori -->
    <div class="flex flex-wrap gap-2 text-xs font-bold">
        @foreach(['semua' => 'Semua Kategori', 'berita' => 'Berita Desa', 'pengumuman' => 'Pengumuman', 'agenda' => 'Agenda & Sejarah'] as $key => $label)
            <a href="{{ route('public.berita.index', ['kategori' => $key, 'q' => $q]) }}"
               class="px-4 py-2 rounded-full transition {{ $kategori === $key ? 'bg-zinc-950 text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Grid Artikel -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($berita as $b)
            <article class="bg-white border border-zinc-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <a href="{{ route('public.berita.show', $b->slug) }}" class="block h-48 bg-zinc-100 overflow-hidden relative">
                        <img src="{{ asset($b->gambar ?: 'images/gapura-desa.jpg') }}" alt="{{ $b->judul }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-zinc-950/80 text-amber-300">
                            {{ $b->kategori }}
                        </span>
                    </a>
                    <div class="p-6">
                        <div class="text-[11px] text-zinc-400 font-medium">
                            {{ $b->published_at?->translatedFormat('d F Y') ?? $b->created_at->format('d M Y') }}
                        </div>
                        <h2 class="font-bold text-lg text-zinc-900 mt-1.5 leading-snug">
                            <a href="{{ route('public.berita.show', $b->slug) }}" class="hover:text-red-600 transition">{{ $b->judul }}</a>
                        </h2>
                        <p class="text-xs text-zinc-600 mt-2.5 leading-relaxed line-clamp-3">{{ strip_tags($b->konten) }}</p>
                    </div>
                </div>
                <div class="px-6 pb-6">
                    <a href="{{ route('public.berita.show', $b->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:text-red-700">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-zinc-50 border border-zinc-200 rounded-2xl p-10 text-center text-sm text-zinc-500">
                Belum ada berita atau pengumuman yang sesuai dengan pencarian Anda.
            </div>
        @endforelse
    </div>

    <div>
        {{ $berita->links() }}
    </div>
</section>
@endsection
