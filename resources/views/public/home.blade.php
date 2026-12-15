@extends('layouts.public')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
@endpush

@section('content')
<!-- 1. HERO SECTION AUTO-SLIDESHOW + BILAH LACAK PENGADUAN -->
<section
    x-data="{
        active: 0,
        slides: [
            {
                image: '{{ asset('images/gapura-desa.jpg') }}',
                badge: 'Dokumentasi Asli Desa Pakis',
                caption: 'Gapura & Kantor Kepala Desa Pakis — Jl. Raya Tayu–Pati Km. 23,2'
            },
            {
                image: '{{ asset('images/karnaval-tumpeng.jpg') }}',
                badge: 'Tradisi Sedekah Bumi',
                caption: 'Kirab Budaya & Tumpeng Hasil Bumi RW 05 Dukuh Geta\'an di depan SDN Pakis 02'
            },
            {
                image: '{{ asset('images/tugu-desa-pakis.jpg') }}',
                badge: 'Dokumentasi Asli Desa Pakis',
                caption: 'Jejak Sejarah Monumen Tugu Desa Pakis'
            },
            {
                image: '{{ asset('images/pg-pakis-baru.jpg') }}',
                badge: 'Jejak Sejarah 1879 & 1907',
                caption: 'Arsip Kawasan PG Pakis Baru (1879) & Sentra Ekonomi Pasar Pakis (1907)'
            }

        ],
        timer: null,
        start() {
            this.timer = setInterval(() => {
                this.next();
            }, 5500);
        },
        next() {
            this.active = (this.active + 1) % this.slides.length;
        },
        prev() {
            this.active = (this.active - 1 + this.slides.length) % this.slides.length;
        },
        goTo(index) {
            clearInterval(this.timer);
            this.active = index;
            this.start();
        }
    }"
    x-init="start()"
    class="relative bg-zinc-950 text-white overflow-hidden"
>
    <!-- Latar Belakang Slideshow -->
    <template x-for="(slide, index) in slides" :key="index">
        <div
            class="absolute inset-0 bg-cover bg-center transition-all duration-1000 ease-in-out"
            :class="active === index ? 'opacity-99 scale-105' : 'opacity-0 scale-100'"
            :style="`background-image: url('${slide.image}');`"
        ></div>
    </template>

    <!-- Overlay Gradasi -->
    <div class="absolute inset-0 bg-gradient-to-b from-zinc-950/80 via-zinc-950/55 to-zinc-950/95"></div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10 md:pt-24 md:pb-14 text-center">
        <span class="inline-flex items-center gap-2 text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-amber-400 bg-zinc-950/70 border border-white/20 px-3.5 sm:px-4 py-1.5 rounded-full mb-5 backdrop-blur-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Kode Kemendagri 33.18.19.2004 &bull; Kec. Tayu, Kab. Pati
        </span>

        <h1 class="font-serif-title text-3xl sm:text-5xl md:text-6xl font-bold tracking-tight text-white leading-tight drop-shadow">
            Portal Resmi Pemerintah Desa Pakis
        </h1>
        <p class="mt-4 text-xs sm:text-base text-zinc-200 max-w-2xl mx-auto leading-relaxed drop-shadow-sm">
            Pelayanan administrasi kependudukan berbasis NIK, transparansi APBDes, pelestarian sejarah PG Pakis (1879) &amp; Pasar Pakis (1907), serta saluran aspirasi warga terenkripsi.
        </p>

        <!-- Search / Tracking Bar Pill (Responsif Mobile & Desktop) -->
        <form action="{{ route('public.pengaduan.lacak') }}" method="GET" class="mt-8 max-w-2xl mx-auto">
            <div class="bg-white p-2 sm:p-1.5 rounded-2xl sm:rounded-full shadow-2xl flex flex-col sm:flex-row items-stretch sm:items-center gap-2 ring-4 ring-white/10">
                <div class="flex items-center flex-1">
                    <div class="pl-3 sm:pl-4 text-zinc-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="tiket" placeholder="Lacak pengaduan: Kode Tiket (ADU-...) atau 16 digit NIK" class="w-full border-0 focus:ring-0 text-xs sm:text-sm text-zinc-800 placeholder-zinc-400 bg-transparent">
                </div>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-5 sm:px-6 py-3 rounded-xl sm:rounded-full transition shrink-0">
                    Lacak Status
                </button>
            </div>
        </form>

        <!-- Quick Pills -->
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2 text-xs">
            <span class="text-zinc-300 mr-1 hidden sm:inline">Akses Cepat:</span>
            <a href="{{ route('register') }}" class="bg-zinc-950/70 hover:bg-red-600 border border-white/20 px-3.5 py-1.5 rounded-full text-zinc-100 backdrop-blur-sm transition">Daftar Akun NIK</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="bg-zinc-950/70 hover:bg-red-600 border border-white/20 px-3.5 py-1.5 rounded-full text-zinc-100 backdrop-blur-sm transition">Ajukan Surat Online</a>
            <a href="{{ route('public.profil') }}" class="bg-zinc-950/70 hover:bg-red-600 border border-white/20 px-3.5 py-1.5 rounded-full text-zinc-100 backdrop-blur-sm transition">Profil &amp; 6 Dusun</a>
            <a href="{{ route('public.apbdes.index') }}" class="bg-zinc-950/70 hover:bg-red-600 border border-white/20 px-3.5 py-1.5 rounded-full text-zinc-100 backdrop-blur-sm transition">Transparansi APBDes</a>
            <a href="{{ route('public.pengaduan.create') }}" class="bg-zinc-950/70 hover:bg-red-600 border border-white/20 px-3.5 py-1.5 rounded-full text-zinc-100 backdrop-blur-sm transition">Pengaduan Anonim</a>
        </div>

        <!-- Bar Keterangan Foto & Navigasi Slide -->
        <div class="mt-10 sm:mt-12 pt-4 border-t border-white/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4 text-xs text-zinc-300">
            <div class="flex flex-wrap items-center gap-2 text-left">
                <span class="px-2 py-0.5 rounded bg-amber-400/20 text-amber-300 border border-amber-400/30 text-[10px] font-bold uppercase shrink-0" x-text="slides[active].badge"></span>
                <span x-text="slides[active].caption" class="font-medium text-zinc-200 text-xs"></span>
            </div>
            <div class="flex items-center gap-3 self-end sm:self-auto shrink-0">
                <button type="button" @click="clearInterval(timer); prev(); start();" aria-label="Slide Sebelumnya" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/25 flex items-center justify-center transition">&larr;</button>
                <div class="flex items-center gap-1.5">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button
                            type="button"
                            @click="goTo(index)"
                            :aria-label="slide.caption"
                            class="h-2 rounded-full transition-all duration-300"
                            :class="active === index ? 'w-7 bg-red-600' : 'w-2 bg-white/40 hover:bg-white/75'"
                        ></button>
                    </template>
                </div>
                <button type="button" @click="clearInterval(timer); next(); start();" aria-label="Slide Berikutnya" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/25 flex items-center justify-center transition">&rarr;</button>
            </div>
        </div>
    </div>
</section>

<!-- 2. DARK METRICS STRIP (STATISTIK MONOGRAFI DESA PAKIS) -->
<section class="bg-zinc-950 text-white border-t border-zinc-800/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-zinc-800">
            <div class="pt-2 md:pt-0">
                <div class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ number_format($totalPenduduk) }}{{ $isMonografiBaseline ? '+' : '' }}</div>
                <div class="text-xs text-zinc-400 mt-1">Total Penduduk (Jiwa)</div>
            </div>
            <div class="pt-4 md:pt-0">
                <div class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ number_format($lakiLaki) }}</div>
                <div class="text-xs text-zinc-400 mt-1">Penduduk Laki-Laki</div>
            </div>
            <div class="pt-4 md:pt-0">
                <div class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ number_format($perempuan) }}</div>
                <div class="text-xs text-zinc-400 mt-1">Penduduk Perempuan</div>
            </div>
            <div class="pt-4 md:pt-0">
                <div class="text-2xl sm:text-3xl font-extrabold tracking-tight">192,54 Ha</div>
                <div class="text-xs text-zinc-400 mt-1">{{ $jumlahDusun }} Dusun &bull; 7 RW &bull; {{ $jumlahRt }} RT</div>
            </div>
            <div class="col-span-2 md:col-span-1 pt-4 md:pt-0">
                <div class="text-2xl sm:text-3xl font-extrabold tracking-tight text-amber-400">12 mdpl</div>
                <div class="text-xs text-zinc-400 mt-1">Ketinggian &bull; Kode Pos 59155</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. EKSPLORASI LAYANAN ADMINISTRASI DESA + MODAL SYARAT -->
<section id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20" x-data="{ syaratModal: null }">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 items-start">
        <div class="lg:col-span-4 space-y-5">
            <span class="text-xs font-bold uppercase tracking-widest text-red-600">Pelayanan Publik Mandiri</span>
            <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-zinc-900 leading-snug">
                Eksplorasi Layanan Administrasi Desa
            </h2>
            <p class="text-sm text-zinc-600 leading-relaxed">
                Warga Desa Pakis mendaftar menggunakan 16 digit NIK &amp; No. KK. Setelah diverifikasi perangkat desa dan surat ditandatangani Kepala Desa, dokumen resmi dapat langsung diambil di loket Balai Desa Pakis.
            </p>
            <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs text-zinc-600 space-y-1.5">
                <div class="font-bold text-zinc-900">Loket Fisik Balai Desa Pakis</div>
                <div>Senin &ndash; Jumat &bull; 08.00 &ndash; 14.00 WIB</div>
                <div class="text-zinc-500">Jl. Raya Tayu&ndash;Pati Km. 23,2, Kec. Tayu</div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-5 py-3 rounded-xl transition shadow-sm">
                    {{ auth()->check() ? 'Buka Dashboard Surat' : 'Daftar Akun Warga (NIK)' }}
                    <span>&rarr;</span>
                </a>
                <a href="{{ route('public.pengaduan.create') }}" class="inline-flex items-center gap-2 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold px-5 py-3 rounded-xl transition">
                    Buat Pengaduan
                </a>
            </div>
        </div>

        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
            @foreach($jenisSurat as $idx => $js)
                <div class="{{ $idx === 0 ? 'bg-zinc-900 text-white shadow-lg' : 'bg-white border border-zinc-200 hover:border-zinc-300 shadow-sm' }} rounded-2xl p-6 flex flex-col justify-between transition">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-xl {{ $idx === 0 ? 'bg-white/10 text-amber-400' : 'bg-red-50 text-red-600' }} flex items-center justify-center font-extrabold text-xs">
                                {{ $js->kode_klasifikasi }}
                            </div>
                            <button type="button"
                                    @click="syaratModal = { nama: @js($js->nama_surat), kode: @js($js->kode_klasifikasi), syarat: @js($js->syarat_dokumen) }"
                                    class="text-[11px] font-semibold underline {{ $idx === 0 ? 'text-zinc-300 hover:text-white' : 'text-zinc-500 hover:text-red-600' }}">
                                Cek Syarat
                            </button>
                        </div>
                        <h3 class="font-bold text-base {{ $idx === 0 ? 'text-white' : 'text-zinc-900' }}">{{ $js->nama_surat }}</h3>
                        <p class="text-xs {{ $idx === 0 ? 'text-zinc-300' : 'text-zinc-500' }} mt-2 leading-relaxed line-clamp-3">
                            {{ $js->syarat_dokumen }}
                        </p>
                    </div>
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="mt-6 inline-flex items-center gap-1.5 text-xs font-bold {{ $idx === 0 ? 'text-amber-400 hover:text-amber-300' : 'text-red-600 hover:text-red-700' }}">
                        Ajukan Surat <span>&rarr;</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Syarat Dokumen -->
    <template x-if="syaratModal">
        <div class="fixed inset-0 z-50 bg-zinc-950/70 backdrop-blur-sm flex items-center justify-center p-4" @click.self="syaratModal = null">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-zinc-200 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider bg-red-50 text-red-600 px-3 py-1 rounded-full" x-text="'Kode Klasifikasi ' + syaratModal.kode"></span>
                    <button type="button" @click="syaratModal = null" class="text-zinc-400 hover:text-zinc-900 font-bold text-lg">&times;</button>
                </div>
                <h3 class="font-serif-title text-xl font-bold text-zinc-900" x-text="syaratModal.nama"></h3>
                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs text-zinc-700 leading-relaxed">
                    <strong class="block text-zinc-900 mb-1">Berkas Persyaratan yang Harus Disiapkan:</strong>
                    <span x-text="syaratModal.syarat"></span>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="syaratModal = null" class="px-4 py-2 rounded-xl text-xs font-bold text-zinc-600 hover:bg-zinc-100">Tutup</button>
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-xl text-xs font-bold">Lanjut Ajukan</a>
                </div>
            </div>
        </div>
    </template>
</section>

<!-- 4. GALERI VISUAL & JEJAK SEJARAH DESA PAKIS (DENGAN LIGHTBOX) -->
<section class="bg-zinc-950 text-white py-16 sm:py-20" x-data="{ lightbox: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Galeri &amp; Arsip Wilayah</span>
                <h2 class="font-serif-title text-2xl sm:text-3xl font-bold mt-2">Wajah Desa Pakis, Budaya &amp; Warisan Sejarah</h2>
                <p class="text-xs sm:text-sm text-zinc-400 mt-2 max-w-2xl">
                    Perpaduan dokumentasi asli Desa Pakis, ilustrasi sejarah industri gula 1879, serta referensi visual kawasan Kecamatan Tayu &amp; Kabupaten Pati.
                </p>
            </div>
            <a href="{{ route('public.profil') }}" class="self-start md:self-auto inline-flex items-center gap-2 bg-white/10 hover:bg-red-600 border border-white/15 px-5 py-2.5 rounded-full text-xs font-bold transition shrink-0">
                Baca Sejarah Lengkap &rarr;
            </a>
        </div>

        @php
            $galeri = [
                [
                    'img' => asset('images/gapura-desa.jpg'),
                    'fallback' => asset('images/gapura-desa.jpg'),
                    'label' => 'Foto Asli Desa Pakis',
                    'judul' => 'Gapura & Kantor Kepala Desa Pakis',
                    'ket' => 'Pusat pelayanan administrasi warga Desa Pakis di tepi jalur utama Jalan Raya Tayu–Pati Km. 23,2.',
                ],
                [
                    'img' => asset('images/karnaval-tumpeng.jpg'),
                    'fallback' => asset('images/karnaval-tumpeng.jpg'),
                    'label' => 'Foto Asli Desa Pakis',
                    'judul' => 'Sedekah Bumi & Tumpeng RW 05 Geta\'an',
                    'ket' => 'Arak-arakan gunungan hasil bumi warga Dukuh Geta\'an melintasi area SD Negeri Pakis 02.',
                ],
                [
                    'img' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Alun_Alun_Tayu.jpg?width=1000',
                    'fallback' => asset('images/agroindustri-tebu.svg'),
                    'label' => 'Referensi Wikimedia Commons',
                    'judul' => 'Kawasan Kecamatan Tayu, Kab. Pati',
                    'ket' => 'Potret pusat Kecamatan Tayu sebagai wilayah administratif pembina Desa Pakis (berjarak ±3 km).',
                ],
                [
                    'img' => asset('images/pg-pakis-1879.svg'),
                    'fallback' => asset('images/pg-pakis-1879.svg'),
                    'label' => 'Ilustrasi Sejarah 1879',
                    'judul' => 'PG Pakis Baru (Suikerfabriek Pakkies)',
                    'ket' => 'Berdiri sejak 1879, pernah dikelola Oei Tiong Ham Concern (1894), terhubung trem SJS, kini PT Lajuperdana Indah.',
                ],
                [
                    'img' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Kue_Jajanan_pasar.jpg?width=1000',
                    'fallback' => asset('images/pasar-pakis-1907.svg'),
                    'label' => 'Referensi Wikimedia Commons',
                    'judul' => 'Kuliner Pagi Pasar Desa Pakis (1907)',
                    'ket' => 'Ragam jajanan pasar tradisional Jawa Tengah yang menghidupkan transaksi pagi di Pasar Desa Pakis sejak 1907.',
                ],
                [
                    'img' => 'https://commons.wikimedia.org/wiki/Special:FilePath/Nasi_Gandul.jpg?width=1000',
                    'fallback' => asset('images/agroindustri-tebu.svg'),
                    'label' => 'Referensi Wikimedia Commons',
                    'judul' => 'Kuliner Khas Pati & Sekitarnya',
                    'ket' => 'Nasi Gandul khas Kabupaten Pati yang menjadi sajian favorit masyarakat dan UMKM kuliner di wilayah Tayu.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($galeri as $item)
                <div
                    @click="lightbox = { img: '{{ $item['img'] }}', fallback: '{{ $item['fallback'] }}', label: @js($item['label']), judul: @js($item['judul']), ket: @js($item['ket']) }"
                    class="group cursor-pointer bg-zinc-900 border border-zinc-800 hover:border-amber-400/50 rounded-2xl overflow-hidden transition shadow-lg flex flex-col"
                >
                    <div class="relative h-52 overflow-hidden bg-zinc-800">
                        <img
                            src="{{ $item['img'] }}"
                            onerror="this.onerror=null;this.src='{{ $item['fallback'] }}';"
                            alt="{{ $item['judul'] }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-zinc-950/80 text-amber-300 border border-white/15 backdrop-blur-sm">
                            {{ $item['label'] }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-base text-white group-hover:text-amber-400 transition">{{ $item['judul'] }}</h3>
                            <p class="text-xs text-zinc-400 mt-1.5 leading-relaxed">{{ $item['ket'] }}</p>
                        </div>
                        <span class="mt-4 text-[11px] font-bold text-red-400 group-hover:text-red-300">Perbesar Gambar &rarr;</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal Lightbox (Hanya dirender saat lightbox diklik) -->
    <template x-if="lightbox">
        <div class="fixed inset-0 z-50 bg-zinc-950/90 backdrop-blur-md flex items-center justify-center p-4" @click.self="lightbox = null">
            <div class="bg-zinc-900 border border-zinc-700 rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl">
                <div class="relative bg-black">
                    <img :src="lightbox.img" x-on:error="if ($event.target.src !== lightbox.fallback) { $event.target.src = lightbox.fallback; }" :alt="lightbox.judul" class="w-full max-h-[70vh] object-contain mx-auto">
                    <button type="button" @click="lightbox = null" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-zinc-950/80 text-white hover:bg-red-600 font-bold flex items-center justify-center">&times;</button>
                </div>
                <div class="p-5 sm:p-6">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400" x-text="lightbox.label"></span>
                    <h3 class="font-serif-title text-lg sm:text-xl font-bold text-white mt-1" x-text="lightbox.judul"></h3>
                    <p class="text-xs sm:text-sm text-zinc-300 mt-2 leading-relaxed" x-text="lightbox.ket"></p>
                </div>
            </div>
        </div>
    </template>
</section>

<!-- 5. ALUR PELAYANAN MANDIRI -->
<section class="bg-zinc-50 py-16 sm:py-20 border-b border-zinc-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
            <span class="text-xs font-bold uppercase tracking-widest text-red-600">Transparan &amp; Cepat</span>
            <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-zinc-900 mt-1">Alur Pelayanan Surat Desa Pakis</h2>
            <p class="text-sm text-zinc-500 mt-2">Empat tahapan terintegrasi dari registrasi NIK hingga pengambilan dokumen fisik resmi.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-7 text-center border border-zinc-200/80 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 font-extrabold mx-auto flex items-center justify-center mb-4">01</div>
                <h3 class="font-bold text-base text-zinc-900">Daftar Akun NIK</h3>
                <p class="text-xs text-zinc-500 mt-2 leading-relaxed">Registrasi dengan 16 digit NIK, Nomor KK, wilayah Dusun/RW/RT, serta foto KTP/KK.</p>
                <a href="{{ route('register') }}" class="mt-5 inline-block text-xs font-bold text-red-600 hover:underline">Daftar Sekarang &rarr;</a>
            </div>

            <div class="bg-white rounded-2xl p-7 text-center border border-zinc-200/80 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 font-extrabold mx-auto flex items-center justify-center mb-4">02</div>
                <h3 class="font-bold text-base text-zinc-900">Verifikasi Data Desa</h3>
                <p class="text-xs text-zinc-500 mt-2 leading-relaxed">Sistem mencocokkan NIK dengan database kependudukan Desa Pakis atau divalidasi oleh Perangkat Desa.</p>
                <span class="mt-5 inline-block text-xs font-bold text-zinc-400">Validasi Perangkat &rarr;</span>
            </div>

            <div class="bg-white rounded-2xl p-7 text-center border border-zinc-200/80 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 font-extrabold mx-auto flex items-center justify-center mb-4">03</div>
                <h3 class="font-bold text-base text-zinc-900">Cetak &amp; Pengesahan</h3>
                <p class="text-xs text-zinc-500 mt-2 leading-relaxed">Surat dicetak dalam format PDF berkop resmi dengan nomor klasifikasi otomatis dan tanda tangan Kepala Desa.</p>
                <span class="mt-5 inline-block text-xs font-bold text-zinc-400">Tanda Tangan Basah &rarr;</span>
            </div>

            <div class="bg-white rounded-2xl p-7 text-center border border-zinc-200/80 shadow-sm hover:shadow-md transition">
                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 font-extrabold mx-auto flex items-center justify-center mb-4">04</div>
                <h3 class="font-bold text-base text-zinc-900">Ambil di Balai Desa</h3>
                <p class="text-xs text-zinc-500 mt-2 leading-relaxed">Saat status berubah <em>Siap Diambil</em>, warga mengambil surat di Kantor Balai Desa Pakis membawa KTP asli.</p>
                <a href="{{ route('login') }}" class="mt-5 inline-block text-xs font-bold text-red-600 hover:underline">Cek Status Surat &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- 6. PIMPINAN DESA & TAB PROFIL -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20" x-data="{ infoTab: 'kades' }">
    <div class="text-center mb-10">
        <span class="text-xs font-bold uppercase tracking-widest text-red-600">Tata Kelola &amp; Sejarah</span>
        <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-zinc-900 mt-1">Pemerintahan Desa Pakis</h2>
    </div>

    <div class="bg-zinc-50 border border-zinc-200 rounded-3xl overflow-hidden shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 items-center">
            <div class="md:col-span-5 p-6 sm:p-8 flex items-center gap-4 sm:gap-6">
                <div class="w-20 sm:w-24 h-24 sm:h-28 rounded-2xl bg-zinc-950 text-white p-2 flex flex-col items-center justify-center shrink-0 shadow-md border-2 border-amber-400">
                    <img src="{{ asset('images/logo-desa.jpg') }}" alt="Lambang Desa Pakis" class="w-10 sm:w-12 h-10 sm:h-12 rounded-lg object-contain bg-white p-0.5">
                    <span class="text-[9px] sm:text-[10px] font-bold text-amber-300 uppercase mt-2">Kepala Desa</span>
                </div>
                <div>
                    <span class="inline-block bg-zinc-900 text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">
                        Pemerintah Desa Pakis
                    </span>
                    <h3 class="font-serif-title text-xl sm:text-2xl font-bold text-zinc-900 mt-2">Subiyanto</h3>
                    <p class="text-xs text-zinc-500 mt-1">Didukung Perangkat Desa (Sekdes, Kaur, Kasi, Kadus) &amp; BPD (11 Anggota)</p>
                </div>
            </div>

            <div class="md:col-span-7 bg-gradient-to-r from-zinc-100 to-amber-50/70 p-6 sm:p-8 border-t md:border-t-0 md:border-l border-zinc-200 min-h-[150px] flex items-center">
                <div x-show="infoTab === 'kades'" class="text-sm text-zinc-700 leading-relaxed">
                    "Digitalisasi pelayanan administrasi Desa Pakis dihadirkan untuk memangkas waktu tunggu warga dari 6 dusun dalam mengurus surat keterangan sekaligus mewujudkan keterbukaan informasi pengelolaan APBDes."
                </div>
                <div x-show="infoTab === 'visi'" x-cloak class="text-sm text-zinc-700 leading-relaxed">
                    <strong>Tata Kelola &amp; Kelembagaan:</strong> Sinergi Pemerintah Desa, Badan Permusyawaratan Desa (BPD), BUMDes, serta Koperasi Desa Merah Putih (KDMP) Pakis dalam penguatan pangan murah, UMKM, dan pelayanan publik tertib komputerisasi.
                </div>
                <div x-show="infoTab === 'ekonomi'" x-cloak class="text-sm text-zinc-700 leading-relaxed">
                    <strong>Warisan Ekonomi &amp; Agroindustri:</strong> Desa Pakis menjadi simpul perdagangan sejak berdirinya <strong>Pasar Desa Pakis (1907)</strong> dan kawasan bersejarah <strong>PG Pakis Baru (1879)</strong> yang kini beroperasi di bawah PT Lajuperdana Indah bersama petani tebu lokal.
                </div>
                <div x-show="infoTab === 'pelayanan'" x-cloak class="text-sm text-zinc-700 leading-relaxed">
                    <strong>Batas &amp; Loket Layanan:</strong> Utara berbatasan dengan Desa Sendangrejo / Jepat Kidul, Selatan Desa Kedungsari, Barat Desa Pondowan, Timur Desa Margomulyo. Loket Balai Desa buka Senin&ndash;Jumat pukul 08.00&ndash;14.00 WIB.
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 border-t border-zinc-200 bg-white text-xs font-bold">
            <button type="button" @click="infoTab = 'kades'" :class="infoTab === 'kades' ? 'bg-zinc-950 text-white' : 'text-zinc-600 hover:bg-zinc-50'" class="py-3.5 sm:py-4 px-3 sm:px-4 transition text-center">
                Sambutan Kepala Desa
            </button>
            <button type="button" @click="infoTab = 'visi'" :class="infoTab === 'visi' ? 'bg-zinc-950 text-white' : 'text-zinc-600 hover:bg-zinc-50'" class="py-3.5 sm:py-4 px-3 sm:px-4 transition text-center border-l border-zinc-200">
                Kelembagaan &amp; BPD
            </button>
            <button type="button" @click="infoTab = 'ekonomi'" :class="infoTab === 'ekonomi' ? 'bg-zinc-950 text-white' : 'text-zinc-600 hover:bg-zinc-50'" class="py-3.5 sm:py-4 px-3 sm:px-4 transition text-center border-t md:border-t-0 md:border-l border-zinc-200">
                Sejarah PG 1879 &amp; Pasar 1907
            </button>
            <button type="button" @click="infoTab = 'pelayanan'" :class="infoTab === 'pelayanan' ? 'bg-zinc-950 text-white' : 'text-zinc-600 hover:bg-zinc-50'" class="py-3.5 sm:py-4 px-3 sm:px-4 transition text-center border-t md:border-t-0 border-l border-zinc-200">
                Batas Wilayah &amp; Loket
            </button>
        </div>
    </div>
</section>

<!-- 7. PENGUMUMAN TERBARU & KARTU GELAP APBDES -->
<section id="apbdes" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20" x-data="{ apbdesTab: 'belanja' }">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        <!-- Kiri: Info Singkat -->
        <div class="lg:col-span-3 flex flex-col justify-between bg-zinc-50 border border-zinc-200 rounded-2xl p-6">
            <div>
                <span class="text-xs font-bold text-red-600 uppercase tracking-wider">Keterbukaan Publik</span>
                <h3 class="font-serif-title text-2xl font-bold text-zinc-900 mt-2">Informasi &amp; Anggaran Desa</h3>
                <p class="text-xs text-zinc-600 mt-3 leading-relaxed">
                    Pantau berita kegiatan balai desa serta persentase serapan Anggaran Pendapatan dan Belanja Desa (APBDes) Tahun {{ $tahunApbdes }}.
                </p>
                <div class="mt-5 p-4 bg-white rounded-xl border border-zinc-200 text-xs space-y-2">
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Total Pendapatan</span>
                        <strong class="text-emerald-700">Rp {{ number_format($apbdesPendapatan->sum('anggaran') / 1000000, 0) }} Jt</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-500">Total Belanja</span>
                        <strong class="text-zinc-900">Rp {{ number_format($apbdes->sum('anggaran') / 1000000, 0) }} Jt</strong>
                    </div>
                </div>
            </div>
            <div class="pt-6 space-y-2">
                <a href="{{ route('public.apbdes.index') }}" class="block text-xs font-bold text-red-600 hover:underline">Buka Grafik APBDes Lengkap &rarr;</a>
                <a href="{{ route('public.berita.index') }}" class="block text-xs font-bold text-zinc-900 hover:text-red-600">Semua Berita &amp; Pengumuman &rarr;</a>
            </div>
        </div>

        <!-- Tengah: Berita & Pengumuman Terbaru -->
        <div id="berita" class="lg:col-span-5 bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-zinc-100 pb-4 mb-4">
                <h3 class="font-bold text-base text-zinc-900">Berita &amp; Pengumuman Terbaru</h3>
                <a href="{{ route('public.berita.index') }}" class="text-[11px] font-bold text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-full transition">Lihat Semua</a>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse($beritaTerbaru as $b)
                    <a href="{{ route('public.berita.show', $b->slug) }}" class="py-3.5 first:pt-0 last:pb-0 flex gap-3.5 group">
                        <div class="w-20 h-16 rounded-xl overflow-hidden bg-zinc-100 shrink-0 border border-zinc-200">
                            <img src="{{ asset($b->gambar ?: 'images/gapura-desa.jpg') }}" alt="{{ $b->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-extrabold uppercase text-red-600">{{ $b->kategori }}</span>
                                <span class="text-[10px] text-zinc-400">&bull; {{ $b->published_at?->format('d M Y') }}</span>
                            </div>
                            <h4 class="font-bold text-sm text-zinc-800 group-hover:text-red-600 leading-snug line-clamp-2 mt-0.5 transition">{{ $b->judul }}</h4>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-zinc-500">Belum ada pengumuman terbaru.</p>
                @endforelse
            </div>
        </div>

        <!-- Kanan: Kartu Gelap Transparansi APBDes -->
        <div class="lg:col-span-4 bg-zinc-900 text-white rounded-2xl p-6 shadow-lg flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-base">APBDes {{ $tahunApbdes }}</h3>
                    <div class="flex bg-zinc-800 rounded-full p-0.5 text-[10px] font-bold">
                        <button type="button" @click="apbdesTab = 'belanja'" :class="apbdesTab === 'belanja' ? 'bg-red-600 text-white' : 'text-zinc-400'" class="px-2.5 py-1 rounded-full transition">Belanja</button>
                        <button type="button" @click="apbdesTab = 'pendapatan'" :class="apbdesTab === 'pendapatan' ? 'bg-emerald-600 text-white' : 'text-zinc-400'" class="px-2.5 py-1 rounded-full transition">Pendapatan</button>
                    </div>
                </div>

                <div x-show="apbdesTab === 'belanja'" class="space-y-4">
                    @forelse($apbdes as $item)
                        @php $persen = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100)) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-zinc-300 font-medium truncate pr-2">{{ $item->bidang }}</span>
                                <span class="font-bold text-amber-400 shrink-0">{{ $persen }}%</span>
                            </div>
                            <div class="w-full bg-zinc-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-red-600 h-2 rounded-full" style="width: {{ $persen }}%"></div>
                            </div>
                            <div class="text-[10px] text-zinc-400 mt-1">
                                Rp {{ number_format($item->realisasi, 0, ',', '.') }} / Rp {{ number_format($item->anggaran, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-400">Data belanja APBDes belum tersedia.</p>
                    @endforelse
                </div>

                <div x-show="apbdesTab === 'pendapatan'" x-cloak class="space-y-4">
                    @forelse($apbdesPendapatan as $item)
                        @php $persen = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100)) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-zinc-300 font-medium truncate pr-2">{{ $item->bidang }}</span>
                                <span class="font-bold text-emerald-400 shrink-0">{{ $persen }}%</span>
                            </div>
                            <div class="w-full bg-zinc-800 h-2 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $persen }}%"></div>
                            </div>
                            <div class="text-[10px] text-zinc-400 mt-1">
                                Rp {{ number_format($item->realisasi, 0, ',', '.') }} / Rp {{ number_format($item->anggaran, 0, ',', '.') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-400">Data pendapatan APBDes belum tersedia.</p>
                    @endforelse
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-zinc-800 flex items-center justify-between text-[11px] text-zinc-400">
                <span>Operator Keuangan Desa Pakis</span>
                <a href="{{ route('public.apbdes.index') }}" class="text-amber-400 font-bold hover:underline">Rincian &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- 8. POJOK LAYANAN WARGA -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
    <h2 class="font-serif-title text-2xl font-bold text-zinc-900 mb-6">Pojok Layanan Warga</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('register') }}" class="bg-blue-700 hover:bg-blue-800 text-white rounded-2xl p-6 flex items-center justify-between transition shadow-sm">
            <div>
                <div class="text-[11px] uppercase tracking-wider text-blue-200 font-bold">Langkah Awal</div>
                <div class="font-bold text-base mt-1">Registrasi Akun NIK</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-white text-blue-700 font-extrabold flex items-center justify-center shrink-0">NIK</div>
        </a>

        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="bg-amber-500 hover:bg-amber-600 text-zinc-950 rounded-2xl p-6 flex items-center justify-between transition shadow-sm">
            <div>
                <div class="text-[11px] uppercase tracking-wider text-amber-950/80 font-bold">Mandiri</div>
                <div class="font-bold text-base mt-1">Pengajuan Surat</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-white text-amber-600 font-extrabold flex items-center justify-center shrink-0">PDF</div>
        </a>

        <a href="{{ route('public.pengaduan.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white rounded-2xl p-6 flex items-center justify-between transition shadow-sm">
            <div>
                <div class="text-[11px] uppercase tracking-wider text-emerald-200 font-bold">Privat &amp; Aman</div>
                <div class="font-bold text-base mt-1">Pengaduan Anonim</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-white text-emerald-700 font-extrabold flex items-center justify-center shrink-0">256</div>
        </a>

        <a href="{{ route('public.pengaduan.lacak') }}" class="bg-red-600 hover:bg-red-700 text-white rounded-2xl p-6 flex items-center justify-between transition shadow-sm">
            <div>
                <div class="text-[11px] uppercase tracking-wider text-red-200 font-bold">Tracking</div>
                <div class="font-bold text-base mt-1">Lacak Tiket / NIK</div>
            </div>
            <div class="w-12 h-12 rounded-full bg-white text-red-600 font-extrabold flex items-center justify-center shrink-0">CEK</div>
        </a>
    </div>
</section>

<!-- 9. GRAFIK DEMOGRAFI + PETA INTERAKTIF DESA PAKIS + DIREKTORI UMKM -->
<section id="demografi" class="bg-zinc-50 border-t border-zinc-200/80 py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Baris Atas: Demografi + Peta Lokasi -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            <div class="lg:col-span-5 bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="font-serif-title text-xl font-bold text-zinc-900 mb-1">Komposisi Penduduk</h3>
                    <p class="text-xs text-zinc-500 mb-6">Proporsi penduduk laki-laki dan perempuan Desa Pakis (Total {{ number_format($totalPenduduk) }} jiwa).</p>
                    <div class="max-w-[240px] mx-auto">
                        <canvas id="chartPenduduk"></canvas>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-zinc-100 grid grid-cols-2 gap-3 text-center text-xs">
                    <div class="bg-zinc-50 rounded-xl p-3">
                        <div class="text-zinc-500">Laki-Laki</div>
                        <div class="font-extrabold text-zinc-900 text-base mt-0.5">{{ number_format($lakiLaki) }}</div>
                    </div>
                    <div class="bg-red-50 rounded-xl p-3">
                        <div class="text-red-700">Perempuan</div>
                        <div class="font-extrabold text-red-700 text-base mt-0.5">{{ number_format($perempuan) }}</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm flex flex-col">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="font-serif-title text-xl font-bold text-zinc-900">Peta Interaktif Desa Pakis</h3>
                        <p class="text-xs text-zinc-500">Klik penanda untuk melihat Balai Desa, PG Pakis Baru (1879), Pasar Pakis (1907), &amp; SDN Pakis.</p>
                    </div>
                    <a href="https://www.openstreetmap.org/?mlat=-6.566412&mlon=111.039116#map=16/-6.5664/111.0391" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-red-600 hover:underline">
                        Buka Peta Penuh &rarr;
                    </a>
                </div>
                <div id="mapPakisHome" class="w-full h-72 sm:h-80 rounded-2xl border border-zinc-200 z-10"></div>
            </div>
        </div>

        <!-- Katalog UMKM Desa -->
        <div id="umkm" class="space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-red-600">Ekonomi Kerakyatan</span>
                    <h3 class="font-serif-title text-2xl font-bold text-zinc-900 mt-1">Potensi &amp; UMKM Desa Pakis</h3>
                    <p class="text-xs text-zinc-500 mt-1">Produk unggulan, kuliner pagi Pasar Pakis, dan olahan masyarakat Kecamatan Tayu.</p>
                </div>
                <a href="{{ route('public.umkm.index') }}" class="text-xs font-bold bg-zinc-900 hover:bg-red-600 text-white px-5 py-2.5 rounded-full transition">
                    Jelajahi Semua UMKM &rarr;
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($umkm as $u)
                    <div class="bg-white border border-zinc-200 rounded-2xl overflow-hidden flex flex-col justify-between shadow-sm hover:shadow-md transition">
                        <div>
                            <div class="h-40 bg-zinc-100 overflow-hidden relative">
                                <img src="{{ asset($u->foto_produk ?: 'images/pasar-pakis-1907.svg') }}" alt="{{ $u->nama_usaha }}" class="w-full h-full object-cover">
                                <span class="absolute top-3 left-3 text-[10px] font-bold uppercase tracking-wider bg-zinc-950/80 text-white px-2.5 py-1 rounded-full backdrop-blur-sm">{{ $u->kategori }}</span>
                            </div>
                            <div class="p-5">
                                <h4 class="font-bold text-base text-zinc-900 leading-snug">{{ $u->nama_usaha }}</h4>
                                <p class="text-xs text-zinc-500 mt-1">{{ $u->pemilik }} &bull; {{ $u->alamat_dusun }}</p>
                                <p class="text-xs text-zinc-600 mt-2.5 leading-relaxed line-clamp-3">{{ $u->deskripsi }}</p>
                            </div>
                        </div>
                        <div class="px-5 pb-5">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $u->no_wa) }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl transition">
                                Hubungi Penjual (WhatsApp)
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    new Chart(document.getElementById('chartPenduduk'), {
        type: 'doughnut',
        data: {
            labels: ['Laki-Laki', 'Perempuan'],
            datasets: [{
                data: [{{ $lakiLaki }}, {{ $perempuan }}],
                backgroundColor: ['#18181b', '#dc2626'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    if (typeof L !== 'undefined' && document.getElementById('mapPakisHome')) {
        const map = L.map('mapPakisHome').setView([-6.566412, 111.039116], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const landmarks = [
            { lat: -6.566412, lng: 111.039116, title: 'Kantor Balai Desa Pakis', desc: 'Jl. Raya Tayu–Pati Km. 23,2 • Loket Pelayanan Senin–Jumat' },
            { lat: -6.566667, lng: 111.040000, title: 'Kawasan PG Pakis Baru (1879)', desc: 'Cagar sejarah industri gula era kolonial (PT Lajuperdana Indah)' },
            { lat: -6.565800, lng: 111.038500, title: 'Pasar Desa Pakis (Sejak 1907)', desc: 'Sentra ekonomi rakyat & kuliner jajanan pasar pagi Kec. Tayu' },
            { lat: -6.564200, lng: 111.041500, title: 'SD Negeri Pakis 01 & 02', desc: 'Fasilitas pendidikan dasar terakreditasi A di Desa Pakis' }
        ];

        landmarks.forEach((loc) => {
            L.marker([loc.lat, loc.lng]).addTo(map)
                .bindPopup(`<strong>${loc.title}</strong><br><span style="font-size:12px;">${loc.desc}</span>`);
        });
    }
</script>
@endpush