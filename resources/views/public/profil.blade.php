@extends('layouts.public')

@section('title', 'Profil & Sejarah Desa Pakis - Kec. Tayu, Kab. Pati')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
@endpush

@section('content')
<!-- Header Hero Profil -->
<section class="relative bg-zinc-950 text-white py-16 overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center opacity-30" style="background-image: url('{{ asset('images/gapura-desa.jpg') }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-zinc-950 via-zinc-950/90 to-zinc-950/75"></div>
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Profil &amp; Monografi Wilayah</span>
            <h1 class="font-serif-title text-3xl sm:text-5xl font-bold mt-2">Desa Pakis, Kecamatan Tayu</h1>
            <p class="text-sm text-zinc-300 mt-2">Kabupaten Pati, Provinsi Jawa Tengah • Kode Kemendagri: 33.18.19.2004 • Kode Pos 59155</p>
        </div>
        <div class="flex flex-wrap gap-3 text-xs">
            <div class="bg-white/10 backdrop-blur-sm border border-white/15 px-4 py-2.5 rounded-2xl">
                <span class="text-zinc-400 block">Luas Wilayah</span>
                <strong class="text-white text-sm">192,545 Hektar</strong>
            </div>
            <div class="bg-white/10 backdrop-blur-sm border border-white/15 px-4 py-2.5 rounded-2xl">
                <span class="text-zinc-400 block">Ketinggian</span>
                <strong class="text-white text-sm">12 mdpl</strong>
            </div>
            <div class="bg-white/10 backdrop-blur-sm border border-white/15 px-4 py-2.5 rounded-2xl">
                <span class="text-zinc-400 block">Wilayah Administratif</span>
                <strong class="text-amber-300 text-sm">{{ $dusunList->count() }} Dusun • 7 RW • {{ $wilayah->count() }} RT</strong>
            </div>
        </div>
    </div>
</section>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <!-- Gambaran Umum & Identitas Administratif -->
    <div class="grid lg:grid-cols-3 gap-7">
        <div class="lg:col-span-2 bg-white border border-zinc-200 rounded-3xl p-8 shadow-sm space-y-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-red-600">Asal-Usul &amp; Geografis</span>
                <h2 class="font-serif-title text-2xl font-bold text-zinc-900 mt-1">Sejarah Nama Desa &amp; Kondisi Geografis</h2>
            </div>
            <p class="text-sm text-zinc-600 leading-relaxed">
                Menurut tutur sejarah lokal, penamaan <strong>Desa Pakis</strong> berawal dari ditemukannya sebuah pohon besar (atau tongkat yang tumbuh menjadi pohon besar/<em>bergat</em>) yang bagian atasnya rimbun ditumbuhi tanaman <strong>pakis</strong>, sehingga kawasan tersebut dikenal masyarakat sebagai Desa Pakis.
            </p>
            <p class="text-sm text-zinc-600 leading-relaxed">
                Terletak di dataran rendah pesisir utara Jawa Tengah pada ketinggian sekitar <strong>12 meter di atas permukaan laut (mdpl)</strong> di jalur strategis Jalan Raya Tayu–Pati (Km. 23,2 dari Pati / ±3 km dari pusat Kecamatan Tayu), Desa Pakis memiliki luas wilayah sekitar <strong>192,545 Hektar</strong> dengan kontur lahan subur untuk permukiman, pertanian, perkebunan tebu, dan perdagangan.
            </p>

            <!-- Batas Wilayah -->
            <div class="grid sm:grid-cols-2 gap-3 pt-2">
                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs">
                    <span class="text-zinc-400 uppercase font-bold">Batas Sebelah Utara</span>
                    <div class="font-bold text-zinc-900 text-sm mt-1">Desa Sendangrejo / Jepat Kidul</div>
                </div>
                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs">
                    <span class="text-zinc-400 uppercase font-bold">Batas Sebelah Selatan</span>
                    <div class="font-bold text-zinc-900 text-sm mt-1">Desa Kedungsari</div>
                </div>
                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs">
                    <span class="text-zinc-400 uppercase font-bold">Batas Sebelah Barat</span>
                    <div class="font-bold text-zinc-900 text-sm mt-1">Desa Pondowan</div>
                </div>
                <div class="bg-zinc-50 border border-zinc-200 rounded-2xl p-4 text-xs">
                    <span class="text-zinc-400 uppercase font-bold">Batas Sebelah Timur</span>
                    <div class="font-bold text-zinc-900 text-sm mt-1">Desa Margomulyo</div>
                </div>
            </div>
        </div>

        <div class="bg-zinc-900 text-white rounded-3xl p-8 shadow-sm flex flex-col justify-between space-y-6">
            <div>
                <h3 class="font-bold text-base text-amber-400 mb-4">Identitas Administratif</h3>
                <div class="text-xs space-y-3 text-zinc-300">
                    <div class="border-b border-zinc-800 pb-2.5"><span class="text-zinc-500 block">Kepala Desa</span><strong class="text-sm text-white">Subiyanto</strong></div>
                    <div class="border-b border-zinc-800 pb-2.5"><span class="text-zinc-500 block">Kelembagaan</span><strong>Pemdes, BPD (11 Anggota), BUMDes &amp; KDMP Pakis</strong></div>
                    <div class="border-b border-zinc-800 pb-2.5"><span class="text-zinc-500 block">Kecamatan / Kabupaten</span><strong>Tayu / Pati, Jawa Tengah</strong></div>
                    <div class="border-b border-zinc-800 pb-2.5"><span class="text-zinc-500 block">Kode Kemendagri / Pos</span><strong>33.18.19.2004 / 59155</strong></div>
                    <div class="border-b border-zinc-800 pb-2.5"><span class="text-zinc-500 block">Koordinat Balai Desa</span><strong>-6.566412, 111.039116</strong></div>
                    <div><span class="text-zinc-500 block">Loket Pelayanan Fisik</span><strong>Senin–Jumat (08.00–14.00 WIB)</strong></div>
                </div>
            </div>

            <div class="bg-zinc-950 rounded-2xl p-3 border border-zinc-800 text-center">
                <img src="https://commons.wikimedia.org/wiki/Special:FilePath/Locator_kabupaten_pati.png?width=500"
                     onerror="this.onerror=null;this.src='{{ asset('images/logo-desa.jpg') }}';"
                     alt="Peta Lokasi Kabupaten Pati" class="w-full h-24 object-contain mx-auto rounded-xl bg-white p-1">
                <span class="text-[10px] text-zinc-400 mt-2 block">Lokasi Kab. Pati di Jawa Tengah (Wikimedia Commons)</span>
            </div>
        </div>
    </div>

    <!-- Timeline Sejarah PG Pakis Baru & Pasar Pakis -->
    <section class="bg-zinc-950 text-white rounded-3xl p-8 sm:p-10 shadow-xl">
        <div class="grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-4">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Jejak Heritage &amp; Ekonomi</span>
                <h2 class="font-serif-title text-2xl sm:text-3xl font-bold">PG Pakis Baru (1879) &amp; Pasar Desa Pakis (1907)</h2>
                <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed">
                    Desa Pakis memegang peranan penting dalam sejarah agroindustri dan perdagangan di Kawedanan Tayu sejak abad ke-19.
                </p>
                <div class="rounded-2xl overflow-hidden border border-zinc-800">
                    <img src="{{ asset('images/pg-pakis-1879.svg') }}" alt="Ilustrasi Sejarah PG Pakis Baru 1879" class="w-full h-48 object-cover">
                </div>
            </div>

            <div class="lg:col-span-7 space-y-4 text-xs sm:text-sm">
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                    <span class="text-amber-400 font-extrabold">1879 — Pendirian Suikerfabriek Pakkies</span>
                    <p class="text-zinc-300 mt-1 leading-relaxed">Didirikan pada masa kolonial Belanda dengan nama awal <em>NV Pabriek Gula Pakkies Redjo Agung</em>, lengkap dengan tata ruang fungsional-sistematis dan rumah dinas berlanggam <em>Indische Empire</em> serta jalur cabang trem uap SJS (<em>Samarang–Joana Stoomtram Maatschappij</em>).</p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                    <span class="text-amber-400 font-extrabold">1893–1907 — Era Oei Tiong Ham &amp; Lahirnya Pasar Desa Pakis</span>
                    <p class="text-zinc-300 mt-1 leading-relaxed">Taipan gula Semarang <strong>Oei Tiong Ham</strong> mengambil alih pabrik gula (<em>N.V. Suikerfabriek Pakkies</em>) pada 1893–1894. Di masa pertumbuhan ekonomi rakyat ini, <strong>Pasar Desa Pakis</strong> resmi berdiri pada tahun <strong>1907</strong> dan terus bertahan sebagai pusat ekonomi pagi warga hingga kini.</p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
                    <span class="text-amber-400 font-extrabold">1943–1957 hingga Era Modern — Revitalisasi PT Lajuperdana Indah</span>
                    <p class="text-zinc-300 mt-1 leading-relaxed">Sempat menjadi lokasi bersejarah Kamp Pakis Tajoe (1943–1944) dan dinasionalisasi pada 1957. Setelah direvitalisasi oleh kelompok usaha <strong>PT Lajuperdana Indah</strong>, PG Pakis Baru kembali aktif mendukung kemitraan petani tebu dan industri gula nasional.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Pendidikan & Ibadah -->
    <section class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-red-600 bg-red-50 px-3 py-1 rounded-full">Pendidikan Dasar</span>
            <h3 class="font-bold text-lg text-zinc-900 mt-3">SD Negeri Pakis 01</h3>
            <p class="text-xs text-zinc-500 mt-1">NPSN: 20316110 • Akreditasi A</p>
            <p class="text-xs text-zinc-600 mt-2 leading-relaxed">Berlokasi di Jl. Raya Tayu–Pati Km 3, Desa Pakis, Kec. Tayu, Kab. Pati.</p>
        </div>

        <div class="bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-red-600 bg-red-50 px-3 py-1 rounded-full">Pendidikan Dasar</span>
            <h3 class="font-bold text-lg text-zinc-900 mt-3">SD Negeri Pakis 02</h3>
            <p class="text-xs text-zinc-500 mt-1">NPSN: 20316112 • Akreditasi A</p>
            <p class="text-xs text-zinc-600 mt-2 leading-relaxed">Terletak di kawasan RW 05 Dukuh Geta'an, menjadi titik sentral lintasan Kirab Budaya Sedekah Bumi.</p>
        </div>

        <div class="bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm sm:col-span-2 lg:col-span-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">Keagamaan &amp; Sosial</span>
            <h3 class="font-bold text-lg text-zinc-900 mt-3">Sarana Ibadah &amp; Pesantren</h3>
            <p class="text-xs text-zinc-500 mt-1">Masjid Desa &amp; Lembaga Pendidikan Islam</p>
            <p class="text-xs text-zinc-600 mt-2 leading-relaxed">Terdapat Masjid Asasut Taqwa Pakis, Masjid lingkungan Jaten/Tanggung, serta Kompleks Perguruan Islam Raudlatut Tholibin.</p>
        </div>
    </section>

    <!-- Peta Interaktif Wilayah -->
    <section id="peta" class="bg-white border border-zinc-200 rounded-3xl p-7 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-serif-title text-2xl font-bold text-zinc-900">Peta Lokasi &amp; Titik Strategis Desa Pakis</h2>
                <p class="text-xs text-zinc-500 mt-1">Titik acuan Kantor Kepala Desa Pakis (-6.566412, 111.039116) dan kawasan PG Pakis Baru (Titik Kontrol J942).</p>
            </div>
            <a href="https://maps.google.com/?q=-6.566412,111.039116" target="_blank" rel="noopener noreferrer" class="bg-zinc-900 hover:bg-red-600 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                Buka di Google Maps &rarr;
            </a>
        </div>
        <div id="mapPakisProfil" class="w-full h-80 sm:h-96 rounded-2xl border border-zinc-200 z-10"></div>
    </section>

    <!-- Tabel Interaktif 6 Dusun / 7 RW / 26 RT -->
    <section id="wilayah" class="bg-white border border-zinc-200 rounded-3xl p-7 shadow-sm" x-data="{ filterDusun: 'semua', cari: '' }">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="font-serif-title text-2xl font-bold text-zinc-900">Pembagian Wilayah Administratif (6 Dusun / 7 RW / {{ $wilayah->count() }} RT)</h2>
                <p class="text-xs text-zinc-500 mt-1">Filter berdasarkan dukuh atau cari nama Ketua RT / nomor RW &amp; RT.</p>
            </div>
            <input type="text" x-model="cari" placeholder="Cari dukuh, RW, RT, atau Ketua RT..." class="w-full lg:w-72 border-zinc-300 rounded-xl text-xs focus:border-red-600 focus:ring-red-600">
        </div>

        <div class="flex flex-wrap gap-2 mb-5 text-xs font-bold">
            <button type="button" @click="filterDusun = 'semua'" :class="filterDusun === 'semua' ? 'bg-zinc-950 text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'" class="px-3.5 py-1.5 rounded-full transition">
                Semua Dusun ({{ $wilayah->count() }} RT)
            </button>
            @foreach($dusunList as $dusun)
                <button type="button" @click="filterDusun = @js($dusun)" :class="filterDusun === @js($dusun) ? 'bg-red-600 text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'" class="px-3.5 py-1.5 rounded-full transition">
                    {{ $dusun }}
                </button>
            @endforeach
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-950 text-white text-xs uppercase">
                    <tr>
                        <th class="p-3.5 rounded-tl-xl">Dusun / Pedukuhan</th>
                        <th class="p-3.5">RW</th>
                        <th class="p-3.5">RT</th>
                        <th class="p-3.5 rounded-tr-xl">Ketua RT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200">
                    @foreach($wilayah as $w)
                        <tr
                            x-show="(filterDusun === 'semua' || filterDusun === @js($w->dusun)) && (@js(strtolower($w->dusun . ' rw ' . $w->rw . ' rt ' . $w->rt . ' ' . ($w->ketua_rt ?? '')))).includes(cari.toLowerCase())"
                            class="hover:bg-zinc-50 transition"
                        >
                            <td class="p-3.5 font-semibold text-zinc-900">{{ $w->dusun }}</td>
                            <td class="p-3.5">RW {{ $w->rw }}</td>
                            <td class="p-3.5">RT {{ $w->rt }}</td>
                            <td class="p-3.5 text-zinc-600">{{ $w->ketua_rt ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    if (typeof L !== 'undefined' && document.getElementById('mapPakisProfil')) {
        const map = L.map('mapPakisProfil').setView([-6.566412, 111.039116], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const points = [
            { lat: -6.566412, lng: 111.039116, title: 'Kantor Kepala Desa Pakis', desc: 'Kode Pos 59155 • Jl. Raya Tayu–Pati Km. 23,2' },
            { lat: -6.566667, lng: 111.040000, title: 'PG Pakis Baru (Berdiri 1879)', desc: 'Titik Kontrol J942 • Kawasan Agroindustri Tebu' },
            { lat: -6.565800, lng: 111.038500, title: 'Pasar Desa Pakis (1907)', desc: 'Sentra Kuliner Pagi & UMKM Rakyat' },
            { lat: -6.564200, lng: 111.041500, title: 'SD Negeri Pakis 01 & 02', desc: 'Akreditasi A • Jalur Kirab Budaya RW 05 Geta\'an' }
        ];

        points.forEach((p) => {
            L.marker([p.lat, p.lng]).addTo(map)
                .bindPopup(`<strong>${p.title}</strong><br><span style="font-size:12px;">${p.desc}</span>`);
        });
    }
</script>
@endpush
