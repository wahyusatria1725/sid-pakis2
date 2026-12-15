<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\PendudukImport;
use App\Models\Apbdes;
use App\Models\Berita;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\UmkmDesa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Sekolah;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'warga_pending' => User::where('role', 'warga')->where('status_verifikasi', 'pending')->count(),
            'surat_masuk' => PengajuanSurat::whereIn('status', ['menunggu_verifikasi', 'sedang_diproses'])->count(),
            'pengaduan_baru' => Pengaduan::whereIn('status', ['menunggu', 'diproses'])->count(),
            'total_penduduk' => Penduduk::count(),
        ];

        $wargaList = User::with('penduduk.wilayah')->where('role', 'warga')->latest()->get();
        $suratList = PengajuanSurat::with(['user.penduduk.wilayah', 'jenisSurat'])->latest()->get();
        $pengaduanList = Pengaduan::latest()->get();
        $pendudukList = Penduduk::with('wilayah')->latest()->paginate(15);
        $beritaList = Berita::latest('published_at')->get();
        $apbdesList = Apbdes::orderByDesc('tahun')->orderBy('jenis')->get();
        $umkmList = UmkmDesa::latest()->get();

        return view('admin.dashboard', compact(
            'stats',
            'wargaList',
            'suratList',
            'pengaduanList',
            'pendudukList',
            'beritaList',
            'apbdesList',
            'umkmList'
        ));
    }

    public function verifikasiWarga(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'status_verifikasi' => ['required', 'in:verified,rejected'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        return back()->with('success', "Status verifikasi akun {$user->name} berhasil diperbarui.");
    }

    public function updateSurat(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:menunggu_verifikasi,ditolak,sedang_diproses,siap_diambil,sudah_diambil'],
            'nomor_surat' => ['nullable', 'string', 'max:100'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $nomorSurat = $request->nomor_surat ?: $pengajuan->nomor_surat;
        if (empty($nomorSurat) && in_array($request->status, ['sedang_diproses', 'siap_diambil', 'sudah_diambil'], true)) {
            $nomorSurat = $this->generateUniqueNomorSurat($pengajuan);
        }

        if (in_array($request->status, ['sedang_diproses', 'siap_diambil'], true) && $pengajuan->user->status_verifikasi === 'pending') {
            $pengajuan->user->update(['status_verifikasi' => 'verified']);
        }

        $pengajuan->update([
            'status' => $request->status,
            'nomor_surat' => $nomorSurat,
            'catatan_admin' => $request->catatan_admin,
            'tanggal_siap' => $request->status === 'siap_diambil' ? ($pengajuan->tanggal_siap ?? now()) : $pengajuan->tanggal_siap,
            'tanggal_diambil' => $request->status === 'sudah_diambil' ? ($pengajuan->tanggal_diambil ?? now()) : $pengajuan->tanggal_diambil,
        ]);

        return back()->with('success', 'Status pengajuan surat berhasil diperbarui.');
    }

    public function cetakSuratPdf(PengajuanSurat $pengajuan): Response
    {
        $pengajuan->load(['user.penduduk.wilayah', 'jenisSurat']);

        if (empty($pengajuan->nomor_surat)) {
            $pengajuan->update([
                'nomor_surat' => $this->generateUniqueNomorSurat($pengajuan),
            ]);
        }

        $pdf = Pdf::loadView('pdf.surat_keterangan', compact('pengajuan'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Surat-' . ($pengajuan->user->nik ?? $pengajuan->id) . '.pdf');
    }

    public function updatePengaduan(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
            'tanggapan_admin' => ['required', 'string'],
            'foto_tindak_lanjut' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = $pengaduan->foto_tindak_lanjut;
        if ($request->hasFile('foto_tindak_lanjut')) {
            $fotoPath = $request->file('foto_tindak_lanjut')->store('tindak-lanjut', 'public');
        }

        $pengaduan->update([
            'status' => $request->status,
            'tanggapan_admin' => $request->tanggapan_admin,
            'foto_tindak_lanjut' => $fotoPath,
            'tanggal_selesai' => $request->status === 'selesai' ? ($pengaduan->tanggal_selesai ?? now()) : $pengaduan->tanggal_selesai,
        ]);

        return back()->with('success', "Tanggapan untuk tiket {$pengaduan->kode_tiket} telah disimpan.");
    }

    public function importPenduduk(Request $request): RedirectResponse
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ]);

        Excel::import(new PendudukImport, $request->file('file_excel'));

        return back()->with('success', 'Data penduduk berhasil di-import! Sistem verifikasi NIK otomatis kini aktif.');
    }

    public function storeBerita(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:berita,agenda,pengumuman'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $gambarPath = $request->hasFile('gambar')
            ? 'storage/' . $request->file('gambar')->store('berita', 'public')
            : 'images/gapura-desa.jpg';

        Berita::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul) . '-' . Str::random(4),
            'kategori' => $request->kategori,
            'konten' => $request->konten,
            'gambar' => $gambarPath,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Berita / Pengumuman berhasil dipublikasikan.');
    }

    public function destroyBerita(Berita $berita): RedirectResponse
    {
        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    public function storeApbdes(Request $request): RedirectResponse
    {
        $request->validate([
            'tahun' => ['required', 'digits:4'],
            'jenis' => ['required', 'in:pendapatan,belanja'],
            'bidang' => ['required', 'string', 'max:255'],
            'anggaran' => ['required', 'numeric', 'min:0'],
            'realisasi' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        Apbdes::create($request->only(['tahun', 'jenis', 'bidang', 'anggaran', 'realisasi', 'keterangan']));

        return back()->with('success', 'Data APBDes berhasil ditambahkan.');
    }

    public function destroyApbdes(Apbdes $apbdes): RedirectResponse
    {
        $apbdes->delete();

        return back()->with('success', 'Data APBDes berhasil dihapus.');
    }

    public function storeUmkm(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_usaha' => ['required', 'string', 'max:255'],
            'pemilik' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'no_wa' => ['required', 'string', 'max:20'],
            'alamat_dusun' => ['nullable', 'string', 'max:255'],
            'foto_produk' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = $request->hasFile('foto_produk')
            ? 'storage/' . $request->file('foto_produk')->store('umkm', 'public')
            : 'images/pasar-pakis-1907.svg';

        UmkmDesa::create([
            'nama_usaha' => $request->nama_usaha,
            'pemilik' => $request->pemilik,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'no_wa' => $request->no_wa,
            'alamat_dusun' => $request->alamat_dusun,
            'foto_produk' => $fotoPath,
        ]);

        return back()->with('success', 'Data UMKM Desa Pakis berhasil ditambahkan.');
    }

    public function destroyUmkm(UmkmDesa $umkm): RedirectResponse
    {
        $umkm->delete();

        return back()->with('success', 'Data UMKM berhasil dihapus.');
    }

    private function generateUniqueNomorSurat(PengajuanSurat $pengajuan): string
    {
        $kode = $pengajuan->jenisSurat->kode_klasifikasi;
        $urut = str_pad((string) $pengajuan->id, 3, '0', STR_PAD_LEFT);
        $candidate = "{$kode} / {$urut} / 33.18.19.2004 / " . date('Y');

        if (PengajuanSurat::where('nomor_surat', $candidate)->where('id', '!=', $pengajuan->id)->exists()) {
            $candidate .= '-' . strtoupper(Str::random(3));
        }

        return $candidate;
    }

public function sekolahIndex()
{
    $sekolah = Sekolah::latest()->get();
    return view('admin.sekolah.index', compact('sekolah'));
}

public function sekolahStore(Request $request)
{
    $validated = $request->validate([
        'nama'           => 'required|string|max:255',
        'jenjang'        => 'required|in:PAUD/TK,SD/MI,SMP/MTs,SMA/SMK/MA,Lainnya',
        'status'         => 'required|in:Negeri,Swasta',
        'npsn'           => 'nullable|string|max:20',
        'alamat'         => 'nullable|string|max:255',
        'kepala_sekolah' => 'nullable|string|max:255',
        'jumlah_siswa'   => 'nullable|integer|min:0',
        'latitude'       => 'nullable|numeric|between:-90,90',
        'longitude'      => 'nullable|numeric|between:-180,180',
    ]);

    $validated['jumlah_siswa'] = $validated['jumlah_siswa'] ?? 0;
    Sekolah::create($validated);

    return back()->with('success', 'Data sekolah berhasil ditambahkan.');
}

public function sekolahUpdate(Request $request, Sekolah $sekolah)
{
    $validated = $request->validate([
        'nama'           => 'required|string|max:255',
        'jenjang'        => 'required|in:PAUD/TK,SD/MI,SMP/MTs,SMA/SMK/MA,Lainnya',
        'status'         => 'required|in:Negeri,Swasta',
        'npsn'           => 'nullable|string|max:20',
        'alamat'         => 'nullable|string|max:255',
        'kepala_sekolah' => 'nullable|string|max:255',
        'jumlah_siswa'   => 'nullable|integer|min:0',
        'latitude'       => 'nullable|numeric|between:-90,90',
        'longitude'      => 'nullable|numeric|between:-180,180',
    ]);

    $validated['jumlah_siswa'] = $validated['jumlah_siswa'] ?? 0;
    $sekolah->update($validated);

    return back()->with('success', 'Data sekolah berhasil diperbarui.');
}

public function sekolahDestroy(Sekolah $sekolah)
{
    $sekolah->delete();
    return back()->with('success', 'Data sekolah berhasil dihapus.');
}

}
