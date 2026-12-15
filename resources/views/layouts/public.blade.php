@php
    $sosmed = [
        'instagram' => 'https://www.instagram.com/explore/tags/desapakis/',
        'facebook'  => 'https://www.facebook.com/search/top?q=desa%20pakis%20tayu%20pati',
        'youtube'   => 'https://www.youtube.com/results?search_query=desa+pakis+tayu+pati',
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Portal Digital Resmi Pemerintah Desa Pakis, Kecamatan Tayu, Kabupaten Pati, Jawa Tengah. Layanan surat online berbasis NIK, transparansi APBDes, profil sejarah, direktori UMKM, dan pengaduan warga.')">
    <title>@yield('title', 'Portal Resmi Pemerintah Desa Pakis - Kec. Tayu, Kab. Pati')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-desa.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('styles')
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-title { font-family: 'Lora', serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-zinc-800 flex flex-col min-h-screen antialiased selection:bg-red-600 selection:text-white">

    <!-- Navbar Utama (Terkunci di Paling Atas) -->
    <header x-data="{ mobileOpen: false }" class="bg-zinc-950/95 backdrop-blur-md text-white border-b border-zinc-800/80 fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-2 sm:gap-3">

            <!-- KIRI: Sosial Media -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $sosmed['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Desa Pakis" title="Instagram Desa Pakis"
                   class="w-9 h-9 rounded-full bg-zinc-900 border border-zinc-800 hover:bg-pink-600 hover:border-pink-600 text-zinc-300 hover:text-white flex items-center justify-center transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
                <a href="{{ $sosmed['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook Desa Pakis" title="Facebook Desa Pakis"
                   class="hidden sm:flex w-9 h-9 rounded-full bg-zinc-900 border border-zinc-800 hover:bg-blue-600 hover:border-blue-600 text-zinc-300 hover:text-white items-center justify-center transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/>
                    </svg>
                </a>
                <a href="{{ $sosmed['youtube'] }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube Desa Pakis" title="YouTube Desa Pakis"
                   class="hidden sm:flex w-9 h-9 rounded-full bg-zinc-900 border border-zinc-800 hover:bg-red-600 hover:border-red-600 text-zinc-300 hover:text-white items-center justify-center transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </a>
            </div>

            <!-- TENGAH: Floating Pill Navigation + Akses Akun (Desktop) -->
            <nav class="hidden xl:flex items-center gap-1 bg-zinc-900/90 border border-zinc-800 rounded-full px-2.5 py-1.5 text-xs font-semibold shadow-inner">
                <a href="{{ route('public.home') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.home') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">Beranda</a>
                <a href="{{ route('public.profil') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.profil') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">Profil &amp; Sejarah</a>
                <a href="{{ route('public.berita.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.berita.*') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">Berita</a>
                <a href="{{ route('public.umkm.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.umkm.*') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">UMKM</a>
                <a href="{{ route('public.apbdes.index') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.apbdes.*') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">APBDes</a>
                <a href="{{ route('public.pengaduan.create') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.pengaduan.create') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">Pengaduan</a>
                <a href="{{ route('public.pengaduan.lacak') }}" class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('public.pengaduan.lacak') ? 'bg-white text-zinc-950' : 'text-zinc-300 hover:text-white' }}">Lacak</a>

                <span class="h-4 w-px bg-zinc-700 mx-1"></span>

                @auth
                    <a href="{{ route('dashboard') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded-full font-bold transition shadow-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-full text-zinc-200 hover:text-white transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded-full font-bold transition shadow-sm">
                        Daftar NIK
                    </a>
                @endauth
            </nav>

            <!-- KANAN: Nama & Logo Resmi Desa Pakis + Tombol Menu Mobile -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 sm:gap-3 text-right group">
                    <div class="sm:hidden">
                        <div class="font-extrabold text-xs tracking-wide uppercase text-white leading-tight">
                            Desa Pakis
                        </div>
                        <div class="text-[10px] text-zinc-400">Tayu, Pati</div>
                    </div>
                    <div class="hidden sm:block">
                        <div class="font-extrabold text-xs sm:text-sm tracking-wide uppercase text-white group-hover:text-amber-400 transition">
                            Pemerintah Desa Pakis
                        </div>
                        <div class="text-[11px] text-zinc-400">Kecamatan Tayu, Kabupaten Pati</div>
                    </div>
                    <div class="bg-white p-1 rounded-xl shadow-md border border-zinc-700/50 group-hover:scale-105 transition">
                        <img src="{{ asset('images/logo-desa.jpg') }}" alt="Logo Desa Pakis" class="h-9 sm:h-11 w-auto object-contain rounded-lg">
                    </div>
                </a>

                <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Buka Menu"
                        class="xl:hidden w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-200 hover:text-white">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Drawer Menu Mobile & Tablet -->
        <div x-show="mobileOpen" x-cloak x-transition class="xl:hidden border-t border-zinc-800 bg-zinc-950 px-4 py-4 space-y-2.5 text-xs font-semibold max-h-[calc(100vh-5rem)] overflow-y-auto">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <a href="{{ route('public.home') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.home') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">Beranda</a>
                <a href="{{ route('public.profil') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.profil') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">Profil &amp; Sejarah</a>
                <a href="{{ route('public.berita.index') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.berita.*') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">Berita Desa</a>
                <a href="{{ route('public.umkm.index') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.umkm.*') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">UMKM &amp; Potensi</a>
                <a href="{{ route('public.apbdes.index') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.apbdes.*') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">Transparansi APBDes</a>
                <a href="{{ route('public.pengaduan.create') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.pengaduan.create') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">Pengaduan Privat</a>
                <a href="{{ route('public.pengaduan.lacak') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('public.pengaduan.lacak') ? 'bg-white text-zinc-950' : 'bg-zinc-900 text-zinc-200' }}">Lacak Tiket / NIK</a>
                <a href="{{ route('public.home') }}#layanan" @click="mobileOpen = false" class="px-3.5 py-2.5 rounded-xl bg-zinc-900 text-zinc-200">Layanan Surat</a>
            </div>
            <div class="pt-2 border-t border-zinc-800 flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center bg-red-600 text-white py-2.5 rounded-xl font-bold">Buka Dashboard Saya</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center bg-zinc-900 border border-zinc-700 text-white py-2.5 rounded-xl font-bold">Masuk Akun</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center bg-red-600 text-white py-2.5 rounded-xl font-bold">Daftar Akun NIK</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow pt-20">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-5">
                <div class="bg-zinc-900 text-white border-l-4 border-emerald-500 px-5 py-3.5 rounded-r-xl shadow-md flex items-center justify-between text-xs sm:text-sm">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Gelap -->
    <footer class="bg-zinc-950 text-zinc-400 pt-14 pb-8 mt-16 border-t border-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-zinc-800/80">
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3.5">
                    <div class="bg-white p-1 rounded-xl shrink-0">
                        <img src="{{ asset('images/logo-desa.jpg') }}" alt="Logo Desa Pakis" class="h-11 w-auto object-contain rounded-lg">
                    </div>
                    <div>
                        <div class="text-white font-extrabold tracking-wide uppercase text-sm">Pemerintah Desa Pakis</div>
                        <div class="text-xs text-zinc-500">Kecamatan Tayu, Kabupaten Pati, Jawa Tengah</div>
                    </div>
                </div>
                <p class="text-xs leading-relaxed text-zinc-400 max-w-sm">
                    Portal resmi pelayanan administrasi kependudukan mandiri berbasis NIK, transparansi APBDes, pelestarian sejarah lokal, direktori UMKM, serta aspirasi warga Desa Pakis.
                </p>
                <div class="text-xs text-zinc-400 space-y-1.5">
                    <p><strong class="text-zinc-200">Alamat Balai Desa:</strong> Jl. Raya Tayu&ndash;Pati Km. 23,2, Desa Pakis, Kode Pos 59155</p>
                    <p><strong class="text-zinc-200">Jam Pelayanan Loket:</strong> Senin &ndash; Jumat (08.00 &ndash; 14.00 WIB)</p>
                    <p><strong class="text-zinc-200">Koordinat Kantor Desa:</strong> -6.566412, 111.039116 (12 mdpl)</p>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-4">Layanan Mandiri</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('register') }}" class="hover:text-white transition">Registrasi Akun NIK</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Pengajuan Surat Online</a></li>
                    <li><a href="{{ route('public.pengaduan.create') }}" class="hover:text-white transition">Kirim Pengaduan Privat</a></li>
                    <li><a href="{{ route('public.pengaduan.lacak') }}" class="hover:text-white transition">Lacak Status Tiket / NIK</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-4">Transparansi &amp; Potensi</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('public.apbdes.index') }}" class="hover:text-white transition">Realisasi APBDes {{ date('Y') }}</a></li>
                    <li><a href="{{ route('public.home') }}#demografi" class="hover:text-white transition">Statistik Kependudukan</a></li>
                    <li><a href="{{ route('public.berita.index') }}" class="hover:text-white transition">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ route('public.umkm.index') }}" class="hover:text-white transition">Direktori UMKM &amp; Pasar</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-4">Pemerintahan</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('public.profil') }}" class="hover:text-white transition">Profil &amp; Sejarah Desa</a></li>
                    <li><a href="{{ route('public.profil') }}#peta" class="hover:text-white transition">Peta Wilayah &amp; Landmark</a></li>
                    <li><a href="{{ route('public.profil') }}#wilayah" class="hover:text-white transition">Data 6 Dusun / 7 RW / 26 RT</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Portal Perangkat Desa</a></li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-zinc-500">
            <p>&copy; {{ date('Y') }} Pemerintah Desa Pakis, Kec. Tayu, Kab. Pati. Hak Cipta Dilindungi.</p>
            <div class="flex flex-wrap gap-5">
                <a href="{{ route('public.profil') }}" class="hover:text-zinc-300">Kode Kemendagri: 33.18.19.2004</a>
                <a href="{{ route('public.pengaduan.create') }}" class="hover:text-zinc-300">Privasi SHA-256 Warga</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>