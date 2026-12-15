@extends('layouts.public')

@section('title', 'Kelola Data Sekolah - Desa Pakis')

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">Kelola Data Pendidikan &amp; Sekolah</h1>
            <p class="text-xs text-zinc-400 mt-1">Daftar lembaga pendidikan di wilayah Desa Pakis</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="{{ route('admin.dashboard') }}" class="bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Dashboard</a>
            <a href="{{ route('admin.sekolah.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-xs font-bold transition">+ Tambah Sekolah</a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- TAMPILAN MOBILE (KARTU RESPONSIF TANPA SCROLL SAMPING) -->
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($sekolahs as $item)
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
                @if ($item->foto)
                    <div class="aspect-video w-full bg-zinc-100 overflow-hidden">
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_sekolah }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-600">{{ $item->jenjang }}</span>
                                <span class="text-[11px] font-semibold text-zinc-600">{{ $item->status }}</span>
                            </div>
                            <h2 class="font-bold text-base text-zinc-900 mt-1.5">{{ $item->nama_sekolah }}</h2>
                        </div>
                    </div>

                    <div class="text-xs text-zinc-600 space-y-1 bg-zinc-50 p-3 rounded-xl border border-zinc-100">
                        <div><strong class="text-zinc-800">NPSN:</strong> {{ $item->npsn ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Kepsek:</strong> {{ $item->kepala_sekolah ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Alamat:</strong> {{ $item->alamat ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Statistik:</strong> {{ $item->jumlah_siswa ?? 0 }} Siswa &bull; {{ $item->jumlah_guru ?? 0 }} Guru</div>
                    </div>

                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('admin.sekolah.edit', $item) }}" class="flex-1 text-center bg-zinc-900 hover:bg-zinc-700 text-white py-2.5 rounded-xl text-xs font-bold transition">
                            Edit / Atur Foto
                        </a>
                        <form action="{{ route('admin.sekolah.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus data sekolah ini?')">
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
                Belum ada data sekolah yang ditambahkan.
            </div>
        @endforelse
    </div>

    <!-- TAMPILAN DESKTOP (TABEL LENGKAP) -->
    <div class="hidden md:block bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-950 text-white uppercase">
                    <tr>
                        <th class="p-4">Foto</th>
                        <th class="p-4">Nama Sekolah</th>
                        <th class="p-4">Jenjang / Status</th>
                        <th class="p-4">NPSN</th>
                        <th class="p-4">Alamat / Dusun</th>
                        <th class="p-4 text-center">Siswa / Guru</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                    @forelse ($sekolahs as $item)
                        <tr class="hover:bg-zinc-50">
                            <td class="p-4 w-28">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_sekolah }}" class="w-24 aspect-video object-cover rounded-lg border border-zinc-200">
                                @else
                                    <div class="w-24 aspect-video rounded-lg bg-zinc-100 border border-zinc-200 flex items-center justify-center text-[10px] text-zinc-400">Tanpa Foto</div>
                                @endif
                            </td>
                            <td class="p-4 font-bold text-zinc-900">
                                {{ $item->nama_sekolah }}
                                @if ($item->kepala_sekolah)
                                    <div class="text-[11px] font-normal text-zinc-500">Kepsek: {{ $item->kepala_sekolah }}</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-red-600">
                                    {{ $item->jenjang }}
                                </span>
                                <span class="ml-1 text-zinc-600">{{ $item->status }}</span>
                            </td>
                            <td class="p-4 font-mono text-zinc-700">{{ $item->npsn ?? '-' }}</td>
                            <td class="p-4 text-zinc-600">{{ $item->alamat ?? '-' }}</td>
                            <td class="p-4 text-center text-zinc-700">
                                {{ $item->jumlah_siswa ?? 0 }} Siswa / {{ $item->jumlah_guru ?? 0 }} Guru
                            </td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.sekolah.edit', $item) }}" class="inline-block bg-zinc-900 hover:bg-zinc-700 text-white px-3 py-1.5 rounded-xl font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.sekolah.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data sekolah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-xl font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-zinc-500">
                                Belum ada data sekolah yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection