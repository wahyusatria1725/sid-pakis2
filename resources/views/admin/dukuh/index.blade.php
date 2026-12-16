@extends('layouts.public')

@section('title', 'Kelola Profil & Gapura Dukuh - Desa Pakis')

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">Kelola Profil &amp; Gapura Dukuh</h1>
            <p class="text-xs text-zinc-400 mt-1">Atur informasi pedukuhan, kepala dusun, serta potongan &amp; ukuran foto gapura</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="{{ route('admin.dashboard') }}" class="bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Dashboard</a>
            <a href="{{ route('admin.dukuh.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-xs font-bold transition">+ Tambah Dukuh</a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- TAMPILAN MOBILE -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($dukuhs as $item)
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
                @if ($item->foto_gapura)
                    <div class="aspect-video w-full bg-zinc-100 overflow-hidden">
                        <img src="{{ asset('storage/' . $item->foto_gapura) }}" alt="{{ $item->nama_dukuh }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="p-4 space-y-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($item->label_zona)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">{{ $item->label_zona }}</span>
                            @endif
                            <span class="text-[11px] font-semibold text-zinc-500">Rasio {{ $item->rasio_foto }}</span>
                        </div>
                        <h2 class="font-bold text-base text-zinc-900 mt-1.5">{{ $item->nama_dukuh }}</h2>
                    </div>

                    <div class="text-xs text-zinc-600 space-y-1 bg-zinc-50 p-3 rounded-xl border border-zinc-100">
                        <div><strong class="text-zinc-800">Kadus:</strong> {{ $item->kepala_dusun ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Wilayah:</strong> {{ $item->cakupan_rw ?? '-' }} &bull; {{ $item->cakupan_rt ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Populasi:</strong> {{ $item->jumlah_kk ?? 0 }} KK &bull; {{ $item->jumlah_jiwa ?? 0 }} Jiwa</div>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('admin.dukuh.edit', $item) }}" class="flex-1 text-center bg-zinc-900 hover:bg-zinc-700 text-white py-2.5 rounded-xl text-xs font-bold transition">
                            Edit / Atur Foto
                        </a>
                        <form action="{{ route('admin.dukuh.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus data dukuh ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-xl text-xs font-bold transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-zinc-200 p-8 text-center text-xs text-zinc-500">
                Belum ada data dukuh yang ditambahkan. Klik <strong>+ Tambah Dukuh</strong> untuk mulai mengisi profil dan foto gapura tiap dukuh.
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP -->
    <div class="hidden md:block bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-950 text-white uppercase">
                    <tr>
                        <th class="p-4">Foto Gapura</th>
                        <th class="p-4">Nama Dukuh &amp; Zona</th>
                        <th class="p-4">Kepala Dusun</th>
                        <th class="p-4">Cakupan RW / RT</th>
                        <th class="p-4 text-center">Rasio Foto</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                    @forelse ($dukuhs as $item)
                        <tr class="hover:bg-zinc-50">
                            <td class="p-4 w-32">
                                @if ($item->foto_gapura)
                                    <img src="{{ asset('storage/' . $item->foto_gapura) }}" alt="{{ $item->nama_dukuh }}" class="w-28 aspect-video object-cover rounded-lg border border-zinc-200">
                                @else
                                    <div class="w-28 aspect-video rounded-lg bg-zinc-100 border border-zinc-200 flex items-center justify-center text-[10px] text-zinc-400">Belum Ada Foto</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-zinc-900 text-sm">{{ $item->nama_dukuh }}</div>
                                @if ($item->label_zona)
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700">
                                        {{ $item->label_zona }}
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-zinc-700 font-medium">{{ $item->kepala_dusun ?? '-' }}</td>
                            <td class="p-4 text-zinc-600">
                                <div>{{ $item->cakupan_rw ?? '-' }}</div>
                                <div class="text-[11px] text-zinc-400">{{ $item->cakupan_rt ?? '-' }}</div>
                            </td>
                            <td class="p-4 text-center font-mono text-zinc-700">{{ $item->rasio_foto }}</td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.dukuh.edit', $item) }}" class="inline-block bg-zinc-900 hover:bg-zinc-700 text-white px-3.5 py-2 rounded-xl font-bold transition">
                                    Edit / Crop Foto
                                </a>
                                <form action="{{ route('admin.dukuh.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data dukuh ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3.5 py-2 rounded-xl font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-zinc-500">
                                Belum ada data dukuh yang ditambahkan. Klik <strong>+ Tambah Dukuh</strong> untuk mulai mengisi profil dan foto gapura.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection