<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WargaController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();
        $jenisSurat = JenisSurat::where('is_active', true)->get();
        $riwayatSurat = PengajuanSurat::with('jenisSurat')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $nikHash = $user->nik ? hash('sha256', $user->nik) : null;
        $riwayatPengaduan = Pengaduan::where('user_id', $user->id)
            ->when($nikHash, fn ($q) => $q->orWhere('nik_hash', $nikHash))
            ->latest()
            ->get();

        return view('warga.dashboard', compact('user', 'jenisSurat', 'riwayatSurat', 'riwayatPengaduan'));
    }

    public function storeSurat(Request $request): RedirectResponse
    {
        $request->validate([
            'jenis_surat_id' => ['required', 'exists:jenis_surat,id'],
            'keperluan' => ['required', 'string', 'max:500'],
            'keterangan_tambahan' => ['nullable', 'string', 'max:255'],
            'lampiran_syarat' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $lampiranPath = $request->hasFile('lampiran_syarat')
            ? $request->file('lampiran_syarat')->store('syarat-surat', 'public')
            : null;

        PengajuanSurat::create([
            'user_id' => Auth::id(),
            'jenis_surat_id' => $request->jenis_surat_id,
            'keperluan' => $request->keperluan,
            'data_tambahan' => [
                'keterangan_tambahan' => $request->keterangan_tambahan,
            ],
            'lampiran_syarat' => $lampiranPath,
            'status' => 'menunggu_verifikasi',
        ]);

        return back()->with('success', 'Permohonan surat berhasil dikirim dan sedang menunggu verifikasi NIK oleh Admin Desa.');
    }
}