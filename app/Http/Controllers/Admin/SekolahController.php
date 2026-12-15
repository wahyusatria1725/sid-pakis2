<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolahs = Sekolah::latest()->get();
        return view('admin.sekolah.index', compact('sekolahs'));
    }

    public function create()
    {
        return view('admin.sekolah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sekolah'   => 'required|string|max:255',
            'jenjang'        => 'required|in:PAUD,TK,SD,MI,SMP,MTs,SMA,SMK,MA,Lainnya',
            'status'         => 'required|in:Negeri,Swasta',
            'npsn'           => 'nullable|string|max:50',
            'alamat'         => 'nullable|string|max:255',
            'kepala_sekolah' => 'nullable|string|max:255',
            'jumlah_siswa'   => 'nullable|integer|min:0',
            'jumlah_guru'    => 'nullable|integer|min:0',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan'     => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('sekolah', 'public');
        }

        Sekolah::create($validated);

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
    }

    public function edit(Sekolah $sekolah)
    {
        return view('admin.sekolah.edit', compact('sekolah'));
    }

    public function update(Request $request, Sekolah $sekolah)
    {
        $validated = $request->validate([
            'nama_sekolah'   => 'required|string|max:255',
            'jenjang'        => 'required|in:PAUD,TK,SD,MI,SMP,MTs,SMA,SMK,MA,Lainnya',
            'status'         => 'required|in:Negeri,Swasta',
            'npsn'           => 'nullable|string|max:50',
            'alamat'         => 'nullable|string|max:255',
            'kepala_sekolah' => 'nullable|string|max:255',
            'jumlah_siswa'   => 'nullable|integer|min:0',
            'jumlah_guru'    => 'nullable|integer|min:0',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan'     => 'nullable|string',
        ]);

        if ($request->hasFile('foto')) {
            if ($sekolah->foto) {
                Storage::disk('public')->delete($sekolah->foto);
            }
            $validated['foto'] = $request->file('foto')->store('sekolah', 'public');
        }

        $sekolah->update($validated);

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    public function destroy(Sekolah $sekolah)
    {
        if ($sekolah->foto) {
            Storage::disk('public')->delete($sekolah->foto);
        }

        $sekolah->delete();

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil dihapus.');
    }
}