@extends('layouts.public')

@section('title', 'Dashboard Warga - Portal Desa Pakis')

@section('content')
<div class="bg-zinc-950 text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-between items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Layanan Mandiri Warga</span>
            <h1 class="font-serif-title text-2xl sm:text-3xl font-bold mt-1">{{ $user->name }}</h1>
            <p class="text-xs text-zinc-400 mt-1">NIK: {{ $user->nik }} • No. KK: {{ $user->no_kk }} • WA: {{ $user->no_wa ?? '-' }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold uppercase {{ $user->status_verifikasi === 'verified' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : ($user->status_verifikasi === 'rejected' ? 'bg-red-500/20 text-red-300 border border-red-500/30' : 'bg-amber-500/20 text-amber-300 border border-amber-500/30') }}">
                Akun: {{ $user->status_verifikasi }}
            </span>
            <a href="{{ route('profile.edit') }}" class="bg-zinc-900 border border-zinc-700 hover:border-white text-white text-xs font-bold px-4 py-2 rounded-full transition">Edit Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-zinc-800 hover:bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-full transition">Keluar</button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    @if($user->status_verifikasi === 'pending')
        <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-900 p-4 rounded-r-2xl text-xs sm:text-sm">
            <strong>Akun Menunggu Verifikasi Perangkat Desa:</strong> Anda tetap dapat mengajukan surat sekarang; Admin Desa akan memverifikasi kecocokan NIK dan lampiran KTP/KK Anda saat memproses surat.
        </div>
    @elseif($user->status_verifikasi === 'rejected')
        <div class="bg-red-50 border-l-4 border-red-600 text-red-900 p-4 rounded-r-2xl text-xs sm:text-sm">
            <strong>Verifikasi Akun Ditolak:</strong> {{ $user->catatan_verifikasi ?? 'Silakan hubungi loket Balai Desa Pakis untuk perbaikan data NIK/KK.' }}
        </div>
    @endif

    <div class="grid lg:grid-cols-12 gap-8">
        <!-- Form Pengajuan Surat -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl shadow-sm border border-zinc-200 h-fit"
             x-data="{
                 selectedId: '{{ $jenisSurat->first()?->id }}',
                 syaratMap: @js($jenisSurat->pluck('syarat_dokumen', 'id'))
             }">
            <h2 class="font-bold text-lg text-zinc-900 mb-1">Ajukan Surat Baru</h2>
            <p class="text-xs text-zinc-500 mb-5">Pilih jenis surat keterangan yang dibutuhkan.</p>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl mb-4 text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('warga.surat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Jenis Surat</label>
                    <select name="jenis_surat_id" x-model="selectedId" required class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
                        @foreach($jenisSurat as $js)
                            <option value="{{ $js->id }}">{{ $js->nama_surat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-zinc-50 border border-zinc-200 rounded-xl p-3 text-xs text-zinc-600">
                    <strong class="text-zinc-900 block mb-0.5">Syarat Dokumen:</strong>
                    <span x-text="syaratMap[selectedId] || 'Foto KTP dan Kartu Keluarga'"></span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Keperluan Surat</label>
                    <textarea name="keperluan" rows="3" required placeholder="Contoh: Persyaratan melamar pekerjaan / administrasi bank" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Keterangan Tambahan (Opsional)</label>
                    <input type="text" name="keterangan_tambahan" placeholder="Misal: Nama usaha / tujuan instansi" class="w-full border-zinc-300 rounded-xl text-sm focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Lampiran Berkas Syarat (JPG/PDF, Maks 2MB)</label>
                    <input type="file" name="lampiran_syarat" class="text-xs text-zinc-600 w-full">
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl font-bold text-sm transition shadow-sm">
                    Kirim Permohonan Surat
                </button>
            </form>
        </div>

        <!-- Riwayat Surat & Pengaduan -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-zinc-200">
                <h2 class="font-bold text-lg text-zinc-900 mb-4">Status Pengajuan Surat Saya</h2>
                <div class="space-y-4">
                    @forelse($riwayatSurat as $surat)
                        <div class="border border-zinc-200 rounded-2xl p-5">
                            <div class="flex flex-wrap justify-between items-start gap-2">
                                <div>
                                    <div class="font-bold text-base text-zinc-900">{{ $surat->jenisSurat->nama_surat }}</div>
                                    <div class="text-xs text-zinc-500 mt-0.5">
                                        Diajukan: {{ $surat->created_at->format('d M Y H:i') }} • Keperluan: {{ $surat->keperluan }}
                                    </div>
                                    @if($surat->nomor_surat)
                                        <div class="text-[11px] font-mono text-zinc-700 mt-1">Nomor Surat: <strong>{{ $surat->nomor_surat }}</strong></div>
                                    @endif
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $surat->status === 'siap_diambil' ? 'bg-emerald-100 text-emerald-800' : ($surat->status === 'sudah_diambil' ? 'bg-blue-100 text-blue-800' : ($surat->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ str_replace('_', ' ', $surat->status) }}
                                </span>
                            </div>

                            @if($surat->status === 'siap_diambil')
                                <div class="mt-4 bg-zinc-900 text-white border-l-4 border-amber-400 p-4 rounded-r-xl text-xs leading-relaxed">
                                    <strong class="text-amber-400 uppercase block mb-1">Surat Selesai &amp; Siap Diambil!</strong>
                                    Silakan datang ke <strong>Kantor Balai Desa Pakis</strong> pada jam kerja (Senin–Jumat, 08.00–14.00 WIB) dengan membawa <strong>KTP Asli</strong> untuk pengambilan dokumen fisik yang telah ditandatangani Kepala Desa.
                                </div>
                            @elseif($surat->status === 'ditolak')
                                <div class="mt-4 bg-red-50 border border-red-200 text-red-800 p-3.5 rounded-xl text-xs">
                                    <strong>Alasan Penolakan:</strong> {{ $surat->catatan_admin ?? 'NIK tidak terdaftar di data Desa Pakis atau berkas syarat belum lengkap.' }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">Belum ada permohonan surat yang diajukan.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-zinc-200">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold text-lg text-zinc-900">Riwayat Pengaduan Terhubung</h2>
                    <a href="{{ route('public.pengaduan.create') }}" class="text-xs bg-zinc-900 hover:bg-red-600 text-white px-4 py-2 rounded-full font-bold transition">+ Buat Pengaduan</a>
                </div>
                <div class="space-y-3">
                    @forelse($riwayatPengaduan as $adu)
                        <div class="border border-zinc-200 rounded-2xl p-4">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-mono font-bold bg-zinc-100 px-2.5 py-1 rounded-full">{{ $adu->kode_tiket }} ({{ strtoupper($adu->tipe_identitas) }})</span>
                                <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-full {{ $adu->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $adu->status }}</span>
                            </div>
                            <div class="font-bold text-sm text-zinc-900 mt-2.5">{{ $adu->judul }}</div>
                            @if($adu->tanggapan_admin)
                                <div class="text-xs bg-zinc-50 border-l-4 border-red-600 text-zinc-700 p-3 rounded-r-xl mt-2.5">
                                    <strong>Tanggapan Desa:</strong> {{ $adu->tanggapan_admin }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-zinc-500">Belum ada pengaduan yang terhubung dengan akun atau NIK Anda.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
