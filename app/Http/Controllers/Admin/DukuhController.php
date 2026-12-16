<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dukuh;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DukuhController extends Controller
{
    public function index(): View
    {
        $dukuhs = Dukuh::orderBy('urutan')->orderBy('nama_dukuh')->get();

        return view('admin.dukuh.index', compact('dukuhs'));
    }

    public function create(): View
    {
        return view('admin.dukuh.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dukuh' => ['required', 'string', 'max:255'],
            'label_zona' => ['nullable', 'string', 'max:100'],
            'kepala_dusun' => ['nullable', 'string', 'max:255'],
            'cakupan_rw' => ['nullable', 'string', 'max:100'],
            'cakupan_rt' => ['nullable', 'string', 'max:100'],
            'jumlah_kk' => ['nullable', 'integer', 'min:0'],
            'jumlah_jiwa' => ['nullable', 'integer', 'min:0'],
            'rasio_foto' => ['nullable', 'in:16:9,4:3,1:1,auto'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto_gapura' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,heic,heif', 'max:20480'],
        ]);

        if ($request->hasFile('foto_gapura')) {
            $validated['foto_gapura'] = $request->file('foto_gapura')->store('dukuh', 'public');
        }

        $validated['rasio_foto'] = $validated['rasio_foto'] ?? '16:9';
        $validated['urutan'] = $validated['urutan'] ?? 0;

        Dukuh::create($validated);

        return redirect()->route('admin.dukuh.index')
            ->with('success', 'Data pedukuhan berhasil ditambahkan.');
    }

    public function edit(Dukuh $dukuh): View
    {
        return view('admin.dukuh.edit', compact('dukuh'));
    }

    public function update(Request $request, Dukuh $dukuh): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dukuh' => ['required', 'string', 'max:255'],
            'label_zona' => ['nullable', 'string', 'max:100'],
            'kepala_dusun' => ['nullable', 'string', 'max:255'],
            'cakupan_rw' => ['nullable', 'string', 'max:100'],
            'cakupan_rt' => ['nullable', 'string', 'max:100'],
            'jumlah_kk' => ['nullable', 'integer', 'min:0'],
            'jumlah_jiwa' => ['nullable', 'integer', 'min:0'],
            'rasio_foto' => ['nullable', 'in:16:9,4:3,1:1,auto'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto_gapura' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,heic,heif', 'max:20480'],
        ]);

        if ($request->hasFile('foto_gapura')) {
            if ($dukuh->foto_gapura && Storage::disk('public')->exists($dukuh->foto_gapura)) {
                Storage::disk('public')->delete($dukuh->foto_gapura);
            }
            $validated['foto_gapura'] = $request->file('foto_gapura')->store('dukuh', 'public');
        }

        $validated['rasio_foto'] = $validated['rasio_foto'] ?? $dukuh->rasio_foto ?? '16:9';
        $validated['urutan'] = $validated['urutan'] ?? 0;

        $dukuh->update($validated);

        return redirect()->route('admin.dukuh.index')
            ->with('success', 'Informasi dan foto gapura dukuh berhasil diperbarui.');
    }

    public function destroy(Dukuh $dukuh): RedirectResponse
    {
        if ($dukuh->foto_gapura && Storage::disk('public')->exists($dukuh->foto_gapura)) {
            Storage::disk('public')->delete($dukuh->foto_gapura);
        }

        $dukuh->delete();

        return redirect()->route('admin.dukuh.index')
            ->with('success', 'Data pedukuhan berhasil dihapus.');
    }
}