@extends('layouts.public')

@section('title', 'Kelola Tempat Ibadah - Desa Pakis')

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">Kelola Sarana Ibadah &amp; Keagamaan</h1>
            <p class="text-xs text-zinc-400 mt-1">Atur data masjid, musholla, gereja, pura, vihara, klenteng, pesantren, serta potongan foto yang tampil di halaman Profil Desa</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="{{ route('admin.dashboard') }}" class="bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Dashboard</a>
            <a href="{{ route('admin.ibadah.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-full text-xs font-bold transition">+ Tambah Tempat Ibadah</a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 md:hidden">
        @forelse ($ibadahs as $item)
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
                @if ($item->foto)
                    <div class="aspect-video w-full bg-zinc-100 overflow-hidden">
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_tempat }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="p-4 space-y-3">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">{{ $item->jenis }}</span>
                        <h2 class="font-bold text-base text-zinc-900 mt-1.5">{{ $item->nama_tempat }}</h2>
                    </div>
                    <div class="text-xs text-zinc-600 space-y-1 bg-zinc-50 p-3 rounded-xl border border-zinc-100">
                        <div><strong class="text-zinc-800">Lokasi:</strong> {{ $item->lokasi_dukuh ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Pengurus:</strong> {{ $item->pengurus ?? '-' }}</div>
                        <div><strong class="text-zinc-800">Kapasitas:</strong> {{ $item->kapasitas ? number_format($item->kapasitas) . ' Jamaah / Umat' : '-' }}</div>
                    </div>
                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('admin.ibadah.edit', $item) }}" class="flex-1 text-center bg-zinc-900 hover:bg-zinc-700 text-white py-2.5 rounded-xl text-xs font-bold transition">Edit / Atur Foto</a>
                        <form action="{{ route('admin.ibadah.destroy', $item) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus data tempat ibadah ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-xl text-xs font-bold transition">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-zinc-200 p-8 text-center text-xs text-zinc-500">Belum ada data tempat ibadah yang ditambahkan.</div>
        @endforelse
    </div>

    <div class="hidden md:block bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-zinc-950 text-white uppercase">
                    <tr>
                        <th class="p-4">Foto</th>
                        <th class="p-4">Nama Tempat Ibadah</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Lokasi / Dukuh</th>
                        <th class="p-4">Pengurus / Takmir</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                    @forelse ($ibadahs as $item)
                        <tr class="hover:bg-zinc-50">
                            <td class="p-4 w-32">
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_tempat }}" class="w-28 aspect-video object-cover rounded-lg border border-zinc-200">
                                @else
                                    <div class="w-28 aspect-video rounded-lg bg-zinc-100 border border-zinc-200 flex items-center justify-center text-[10px] text-zinc-400">Tanpa Foto</div>
                                @endif
                            </td>
                            <td class="p-4 font-bold text-zinc-900">
                                {{ $item->nama_tempat }}
                                @if ($item->tahun_berdiri)
                                    <div class="text-[11px] font-normal text-zinc-500">Berdiri Th. {{ $item->tahun_berdiri }}</div>
                                @endif
                            </td>
                            <td class="p-4"><span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">{{ $item->jenis }}</span></td>
                            <td class="p-4 text-zinc-600">{{ $item->lokasi_dukuh ?? '-' }}</td>
                            <td class="p-4 text-zinc-600">{{ $item->pengurus ?? '-' }}</td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.ibadah.edit', $item) }}" class="inline-block bg-zinc-900 hover:bg-zinc-700 text-white px-3.5 py-2 rounded-xl font-bold transition">Edit / Crop Foto</a>
                                <form action="{{ route('admin.ibadah.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data tempat ibadah ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3.5 py-2 rounded-xl font-bold transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-zinc-500">Belum ada data tempat ibadah yang ditambahkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection