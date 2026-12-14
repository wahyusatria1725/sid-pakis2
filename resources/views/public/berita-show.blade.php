@extends('layouts.public')

@section('title', $artikel->judul . ' - Portal Desa Pakis')

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <a href="{{ route('public.berita.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-zinc-500 hover:text-red-600">
            &larr; Kembali ke Daftar Berita
        </a>
    </div>

    <div class="bg-white border border-zinc-200 rounded-3xl overflow-hidden shadow-sm">
        <div class="h-64 sm:h-96 bg-zinc-900 relative overflow-hidden">
            <img src="{{ asset($artikel->gambar ?: 'images/gapura-desa.jpg') }}" alt="{{ $artikel->judul }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/75 via-transparent to-transparent"></div>
            <span class="absolute bottom-5 left-6 text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full bg-red-600 text-white">
                {{ $artikel->kategori }}
            </span>
        </div>

        <div class="p-7 sm:p-10 space-y-6">
            <div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-zinc-500">
                    <span>Dipublikasikan {{ $artikel->published_at?->translatedFormat('d F Y') ?? $artikel->created_at->format('d M Y') }}</span>
                    <span>•</span>
                    <span>Oleh {{ $artikel->author->name ?? 'Admin Pemerintah Desa Pakis' }}</span>
                </div>
                <h1 class="font-serif-title text-2xl sm:text-4xl font-bold text-zinc-900 mt-3 leading-tight">
                    {{ $artikel->judul }}
                </h1>
            </div>

            <div class="border-t border-zinc-100 pt-6 text-sm sm:text-base text-zinc-700 leading-relaxed space-y-4">
                {!! nl2br(e($artikel->konten)) !!}
            </div>
        </div>
    </div>

    @if($beritaLainnya->isNotEmpty())
        <div class="mt-12">
            <h2 class="font-serif-title text-2xl font-bold text-zinc-900 mb-5">Berita &amp; Pengumuman Lainnya</h2>
            <div class="grid sm:grid-cols-3 gap-5">
                @foreach($beritaLainnya as $b)
                    <a href="{{ route('public.berita.show', $b->slug) }}" class="bg-white border border-zinc-200 rounded-2xl overflow-hidden hover:shadow-md transition group">
                        <div class="h-36 bg-zinc-100 overflow-hidden">
                            <img src="{{ asset($b->gambar ?: 'images/gapura-desa.jpg') }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                        </div>
                        <div class="p-4">
                            <span class="text-[10px] font-bold uppercase text-red-600">{{ $b->kategori }}</span>
                            <h3 class="font-bold text-sm text-zinc-900 mt-1 line-clamp-2 group-hover:text-red-600">{{ $b->judul }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
