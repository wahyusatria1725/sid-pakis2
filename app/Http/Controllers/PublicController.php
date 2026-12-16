<?php

namespace App\Http\Controllers;

use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\Sekolah;
use App\Models\UmkmDesa;
use App\Models\Wilayah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\Dukuh;
use App\Models\TempatIbadah;

class PublicController extends Controller
{
    public function home(): View
    {
        $liveCount = Penduduk::where('status_hidup', 'hidup')->count();
        $isMonografiBaseline = $liveCount < 100;

        if ($isMonografiBaseline) {
            $totalPenduduk = 4357;
            $lakiLaki = 1872;
            $perempuan = 2485;
        } else {
            $totalPenduduk = $liveCount;
            $lakiLaki = Penduduk::where('status_hidup', 'hidup')->where('jenis_kelamin', 'L')->count();
            $perempuan = Penduduk::where('status_hidup', 'hidup')->where('jenis_kelamin', 'P')->count();
        }

        $tahunApbdes = Apbdes::max('tahun') ?: (int) date('Y');
        $apbdes = Apbdes::where('tahun', $tahunApbdes)->where('jenis', 'belanja')->get();
        $apbdesPendapatan = Apbdes::where('tahun', $tahunApbdes)->where('jenis', 'pendapatan')->get();
        $beritaTerbaru = Berita::latest('published_at')->take(4)->get();
        $umkm = UmkmDesa::latest()->take(4)->get();
        $jenisSurat = JenisSurat::where('is_active', true)->take(6)->get();
        $jumlahDusun = Wilayah::distinct('dusun')->count('dusun') ?: 6;
        $jumlahRt = Wilayah::count() ?: 26;

        return view('public.home', compact(
            'totalPenduduk',
            'lakiLaki',
            'perempuan',
            'isMonografiBaseline',
            'tahunApbdes',
            'apbdes',
            'apbdesPendapatan',
            'beritaTerbaru',
            'umkm',
            'jenisSurat',
            'jumlahDusun',
            'jumlahRt'
        ));
    }

    public function profil(): View
    {
        $wilayah = Wilayah::orderBy('rw')->orderBy('rt')->get();
        $dusunList = $wilayah->pluck('dusun')->unique()->values();
        $sekolahs = Sekolah::orderBy('jenjang')->orderBy('nama_sekolah')->get();
        $dukuhs = Dukuh::orderBy('urutan')->orderBy('nama_dukuh')->get();
        $ibadahs = TempatIbadah::orderBy('urutan')->orderBy('nama_tempat')->get();

        return view('public.profil', compact('wilayah', 'dusunList', 'sekolahs', 'dukuhs', 'ibadahs'));
    }
    public function beritaIndex(Request $request): View
    {
        $kategori = $request->get('kategori', 'semua');
        $q = trim((string) $request->get('q', ''));

        $berita = Berita::query()
            ->when($kategori !== 'semua', fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('konten', 'like', "%{$q}%");
            }))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita-index', compact('berita', 'kategori', 'q'));
    }

    public function beritaShow(string $slug): View
    {
        $artikel = Berita::with('author')->where('slug', $slug)->firstOrFail();
        $beritaLainnya = Berita::where('id', '!=', $artikel->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.berita-show', compact('artikel', 'beritaLainnya'));
    }

    public function umkmIndex(Request $request): View
    {
        $kategori = $request->get('kategori', 'semua');
        $q = trim((string) $request->get('q', ''));

        $kategoriList = UmkmDesa::select('kategori')->distinct()->pluck('kategori');

        $umkm = UmkmDesa::query()
            ->when($kategori !== 'semua', fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('nama_usaha', 'like', "%{$q}%")
                    ->orWhere('pemilik', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->latest()
            ->get();

        return view('public.umkm-index', compact('umkm', 'kategoriList', 'kategori', 'q'));
    }

    public function apbdesIndex(Request $request): View
    {
        $tahunList = Apbdes::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $tahunAktif = (int) ($request->get('tahun') ?: ($tahunList->first() ?: date('Y')));

        $pendapatan = Apbdes::where('tahun', $tahunAktif)->where('jenis', 'pendapatan')->get();
        $belanja = Apbdes::where('tahun', $tahunAktif)->where('jenis', 'belanja')->get();

        $totalAnggaranPendapatan = $pendapatan->sum('anggaran');
        $totalRealisasiPendapatan = $pendapatan->sum('realisasi');
        $totalAnggaranBelanja = $belanja->sum('anggaran');
        $totalRealisasiBelanja = $belanja->sum('realisasi');

        return view('public.apbdes-index', compact(
            'tahunList',
            'tahunAktif',
            'pendapatan',
            'belanja',
            'totalAnggaranPendapatan',
            'totalRealisasiPendapatan',
            'totalAnggaranBelanja',
            'totalRealisasiBelanja'
        ));
    }

    public function formPengaduan(): View
    {
        $wilayah = Wilayah::orderBy('dusun')->orderBy('rw')->orderBy('rt')->get();

        return view('public.pengaduan', compact('wilayah'));
    }

    public function storePengaduan(Request $request): RedirectResponse
    {
        $request->validate([
            'tipe_identitas' => ['required', 'in:anonim,nama,nik,nik_nama'],
            'nama_pelapor' => ['nullable', 'required_if:tipe_identitas,nama,nik_nama', 'string', 'max:255'],
            'nik_pelapor' => ['nullable', 'required_if:tipe_identitas,nik,nik_nama', 'digits:16'],
            'nik_pelacak' => ['nullable', 'digits:16'],
            'no_wa_pelapor' => ['nullable', 'string', 'max:20'],
            'kategori' => ['required', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:255'],
            'isi_laporan' => ['required', 'string'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'foto_bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,heic,heif,tiff,svg', 'max:20480'],
        ], [
            'foto_bukti.mimes' => 'Format file harus berupa gambar (JPG, JPEG, PNG, WEBP, HEIC, HEIF, GIF, atau BMP).',
            'foto_bukti.max' => 'Ukuran foto bukti tidak boleh lebih dari 20 MB.',
        ]);

        $namaPelapor = null;
        $nikPelapor = null;
        $nikHash = null;

        switch ($request->tipe_identitas) {
            case 'anonim':
                if ($request->filled('nik_pelacak')) {
                    $nikHash = hash('sha256', $request->nik_pelacak);
                } elseif (Auth::check() && Auth::user()->nik) {
                    $nikHash = hash('sha256', Auth::user()->nik);
                }
                break;

            case 'nama':
                $namaPelapor = $request->nama_pelapor;
                break;

            case 'nik':
                $nikPelapor = $request->nik_pelapor;
                $nikHash = hash('sha256', $request->nik_pelapor);
                break;

            case 'nik_nama':
                $namaPelapor = $request->nama_pelapor;
                $nikPelapor = $request->nik_pelapor;
                $nikHash = hash('sha256', $request->nik_pelapor);
                break;
        }

        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('pengaduan', 'public')
            : null;

        $kodeTiket = 'ADU-' . date('Ym') . '-' . strtoupper(Str::random(4));

        Pengaduan::create([
            'kode_tiket' => $kodeTiket,
            'user_id' => $request->tipe_identitas === 'anonim' ? null : Auth::id(),
            'tipe_identitas' => $request->tipe_identitas,
            'nama_pelapor' => $namaPelapor,
            'nik_pelapor' => $nikPelapor,
            'nik_hash' => $nikHash,
            'no_wa_pelapor' => $request->no_wa_pelapor,
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'isi_laporan' => $request->isi_laporan,
            'lokasi' => $request->lokasi,
            'foto_bukti' => $fotoPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('public.pengaduan.lacak', ['tiket' => $kodeTiket])
            ->with('success', "Pengaduan berhasil dikirim! Simpan Kode Tiket Anda: {$kodeTiket}");
    }

    public function lacakPengaduan(Request $request): View
    {
        $hasilPencarian = collect();
        $mode = $request->get('mode', 'tiket');

        if ($request->filled('tiket')) {
            $input = trim((string) $request->tiket);
            if (preg_match('/^\d{16}$/', $input)) {
                $mode = 'nik';
                $hash = hash('sha256', $input);
                $hasilPencarian = Pengaduan::where('nik_hash', $hash)->latest()->get();
            } else {
                $mode = 'tiket';
                $hasilPencarian = Pengaduan::where('kode_tiket', $input)->get();
            }
        } elseif ($request->filled('nik')) {
            $mode = 'nik';
            $hash = hash('sha256', trim((string) $request->nik));
            $hasilPencarian = Pengaduan::where('nik_hash', $hash)->latest()->get();
        }

        return view('public.lacak-pengaduan', compact('hasilPencarian', 'mode'));
    }
}