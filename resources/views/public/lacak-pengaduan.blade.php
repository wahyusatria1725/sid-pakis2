@extends('layouts.public')

@section('content')
<div class="bg-zinc-950 text-white py-12">
    <div class="max-w-3xl mx-auto px-4">
        <span class="text-xs font-bold uppercase tracking-widest text-red-500">Pelacakan Privat</span>
        <h1 class="font-serif-title text-3xl font-bold mt-2">Cek Status & Riwayat Pengaduan</h1>
        <p class="text-xs sm:text-sm text-zinc-400 mt-2">Gunakan Kode Tiket atau 16 digit NIK (termasuk untuk laporan anonim yang didaftarkan dengan NIK pelacak).</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 py-10" x-data="{ tab: '{{ $mode }}' }">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-zinc-200">
        <div class="flex gap-2 border-b border-zinc-100 pb-4 mb-5 text-xs font-bold">
            <button type="button" @click="tab = 'tiket'" :class="tab === 'tiket' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600'" class="px-4 py-2.5 rounded-full transition">
                Cari via Kode Tiket
            </button>
            <button type="button" @click="tab = 'nik'" :class="tab === 'nik' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600'" class="px-4 py-2.5 rounded-full transition">
                Riwayat via NIK
            </button>
        </div>

        <form x-show="tab === 'tiket'" action="{{ route('public.pengaduan.lacak') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="hidden" name="mode" value="tiket">
            <input type="text" name="tiket" value="{{ request('tiket') }}" placeholder="Contoh: ADU-202612-XXXX" required class="flex-grow border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition">Lacak Tiket</button>
        </form>

        <form x-show="tab === 'nik'" action="{{ route('public.pengaduan.lacak') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="hidden" name="mode" value="nik">
            <input type="text" name="nik" maxlength="16" value="{{ request('nik') }}" placeholder="Masukkan 16 Digit NIK Anda" required class="flex-grow border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm transition">Cek Riwayat</button>
        </form>
    </div>

    @if(request()->hasAny(['tiket', 'nik']))
        <div class="mt-6 space-y-4">
            @forelse($hasilPencarian as $item)
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-zinc-200">
                    <div class="flex flex-wrap justify-between items-start gap-2">
                        <div>
                            <span class="text-xs font-mono font-bold bg-zinc-900 text-white px-3 py-1 rounded-full">{{ $item->kode_tiket }}</span>
                            <span class="text-xs font-semibold text-zinc-500 ml-2">{{ $item->kategori }}</span>
                            <h3 class="font-bold text-lg text-zinc-900 mt-3">{{ $item->judul }}</h3>
                            <p class="text-xs text-zinc-500 mt-0.5">
                                Identitas: {{ strtoupper($item->tipe_identitas) }}
                                @if($item->lokasi) • Lokasi: {{ $item->lokasi }} @endif
                                • {{ $item->created_at->format('d M Y H:i') }}
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $item->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">{{ $item->status }}</span>
                    </div>
                    <p class="text-sm text-zinc-700 mt-4 leading-relaxed">{{ $item->isi_laporan }}</p>

                    @if($item->foto_bukti)
                        <div class="mt-4">
                            <a href="{{ asset('storage/' . $item->foto_bukti) }}" target="_blank" class="inline-block text-xs font-bold text-red-600 hover:underline">Lihat Foto Bukti Pelapor &rarr;</a>
                        </div>
                    @endif

                    @if($item->tanggapan_admin)
                        <div class="mt-5 bg-zinc-50 border-l-4 border-red-600 p-4 rounded-r-xl text-sm">
                            <div class="font-bold text-zinc-900 text-xs uppercase tracking-wider">Tanggapan Pemerintah Desa Pakis</div>
                            <p class="mt-1.5 text-zinc-700">{{ $item->tanggapan_admin }}</p>
                            @if($item->foto_tindak_lanjut)
                                <a href="{{ asset('storage/' . $item->foto_tindak_lanjut) }}" target="_blank" class="inline-block mt-2 text-xs font-bold text-emerald-700 hover:underline">Lihat Foto Tindak Lanjut Desa &rarr;</a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white p-8 rounded-2xl border border-zinc-200 text-center text-sm text-zinc-500">
                    Data pengaduan tidak ditemukan. Pastikan Kode Tiket atau 16 digit NIK sudah sesuai.
                </div>
            @endforelse
        </div>
    @endif
</div>
@endsection