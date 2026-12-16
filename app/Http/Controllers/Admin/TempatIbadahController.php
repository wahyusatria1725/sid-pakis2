<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatIbadah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TempatIbadahController extends Controller
{
    public function index(): View
    {
        $ibadahs = TempatIbadah::orderBy('urutan')->orderBy('nama_tempat')->get();

        return view('admin.ibadah.index', compact('ibadahs'));
    }

    public function create(): View
    {
        return view('admin.ibadah.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'lokasi_dukuh' => ['nullable', 'string', 'max:255'],
            'pengurus' => ['nullable', 'string', 'max:255'],
            'tahun_berdiri' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'kapasitas' => ['nullable', 'integer', 'min:0'],
            'rasio_foto' => ['nullable', 'in:16:9,4:3,1:1,auto'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,heic,heif', 'max:20480'],
            'cropped_foto' => ['nullable', 'string'],
        ]);

        unset($validated['cropped_foto']);

        if ($request->filled('cropped_foto') && str_starts_with($request->cropped_foto, 'data:image/')) {
            $validated['foto'] = $this->simpanBase64($request->cropped_foto);
        } elseif ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('ibadah', 'public');
        }

        $validated['rasio_foto'] = $validated['rasio_foto'] ?? '16:9';
        $validated['urutan'] = $validated['urutan'] ?? 0;

        TempatIbadah::create($validated);

        return redirect()->route('admin.ibadah.index')
            ->with('success', 'Data tempat ibadah berhasil ditambahkan.');
    }

    public function edit(TempatIbadah $ibadah): View
    {
        return view('admin.ibadah.edit', compact('ibadah'));
    }

    public function update(Request $request, TempatIbadah $ibadah): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'lokasi_dukuh' => ['nullable', 'string', 'max:255'],
            'pengurus' => ['nullable', 'string', 'max:255'],
            'tahun_berdiri' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'kapasitas' => ['nullable', 'integer', 'min:0'],
            'rasio_foto' => ['nullable', 'in:16:9,4:3,1:1,auto'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,heic,heif', 'max:20480'],
            'cropped_foto' => ['nullable', 'string'],
        ]);

        unset($validated['cropped_foto']);

        if ($request->filled('cropped_foto') && str_starts_with($request->cropped_foto, 'data:image/')) {
            if ($ibadah->foto && Storage::disk('public')->exists($ibadah->foto)) {
                Storage::disk('public')->delete($ibadah->foto);
            }
            $validated['foto'] = $this->simpanBase64($request->cropped_foto);
        } elseif ($request->hasFile('foto')) {
            if ($ibadah->foto && Storage::disk('public')->exists($ibadah->foto)) {
                Storage::disk('public')->delete($ibadah->foto);
            }
            $validated['foto'] = $request->file('foto')->store('ibadah', 'public');
        }

        $validated['rasio_foto'] = $validated['rasio_foto'] ?? $ibadah->rasio_foto ?? '16:9';
        $validated['urutan'] = $validated['urutan'] ?? 0;

        $ibadah->update($validated);

        return redirect()->route('admin.ibadah.index')
            ->with('success', 'Data tempat ibadah berhasil diperbarui.');
    }

    public function destroy(TempatIbadah $ibadah): RedirectResponse
    {
        if ($ibadah->foto && Storage::disk('public')->exists($ibadah->foto)) {
            Storage::disk('public')->delete($ibadah->foto);
        }

        $ibadah->delete();

        return redirect()->route('admin.ibadah.index')
            ->with('success', 'Data tempat ibadah berhasil dihapus.');
    }

    private function simpanBase64(string $dataUri): string
    {
        [, $encoded] = explode(',', $dataUri, 2);
        $binary = base64_decode($encoded);
        $filename = 'ibadah/' . Str::random(32) . '.jpg';
        Storage::disk('public')->put($filename, $binary);

        return $filename;
    }
}