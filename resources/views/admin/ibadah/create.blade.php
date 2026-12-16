@extends('layouts.public')

@section('title', 'Tambah Tempat Ibadah - Desa Pakis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl font-bold mt-1">Tambah Data Tempat Ibadah</h1>
        </div>
        <a href="{{ route('admin.ibadah.index') }}" class="self-start sm:self-auto bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-5 sm:p-8">
        <form id="formIbadahCreate" action="{{ route('admin.ibadah.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="cropped_foto" id="croppedFotoIbadahCreate">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-bold text-zinc-700 mb-1">Nama Tempat Ibadah *</label>
                    <input type="text" name="nama_tempat" value="{{ old('nama_tempat') }}" required placeholder="Contoh: Masjid Asasut Taqwa / Gereja / Pura" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                    @error('nama_tempat') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jenis *</label>
                    <select name="jenis" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                        @foreach (['Masjid', 'Musholla', 'Gereja Kristen', 'Gereja Katolik', 'Pura', 'Vihara', 'Klenteng', 'Pesantren', 'TPQ / Madin', 'Lainnya'] as $j)
                            <option value="{{ $j }}" @selected(old('jenis') == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Lokasi / Dusun / RT-RW</label>
                    <input type="text" name="lokasi_dukuh" value="{{ old('lokasi_dukuh') }}" placeholder="Contoh: Dusun Krajan RT 02 / RW 01" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Pengurus / Takmir / Majelis</label>
                    <input type="text" name="pengurus" value="{{ old('pengurus') }}" placeholder="Opsional" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Tahun Berdiri (Opsional)</label>
                    <input type="number" name="tahun_berdiri" value="{{ old('tahun_berdiri') }}" min="1800" max="2100" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Kapasitas Jamaah / Umat (Opsional)</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas') }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 1) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="space-y-3 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                <label class="block font-bold text-zinc-700">Foto Bangunan Tempat Ibadah</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Rasio Potongan Bingkai</label>
                        <select id="selectRasioIbadahCreate" name="rasio_foto" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="16:9" selected>16:9 (Lanskap Lebar - Standar Kartu)</option>
                            <option value="4:3">4:3 (Standar Kamera)</option>
                            <option value="1:1">1:1 (Persegi)</option>
                            <option value="auto">Bebas / Sesuai Potongan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Ukuran Resolusi Hasil Simpan</label>
                        <select id="selectUkuranIbadahCreate" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="960" selected>Standar Web (Lebar 960px)</option>
                            <option value="1280">HD Tajam (Lebar 1280px)</option>
                            <option value="640">Ringan Hemat Kuota (Lebar 640px)</option>
                        </select>
                    </div>
                </div>

                <input type="file" id="inputFotoIbadahCreate" name="foto" accept="image/*,.heic,.heif" class="w-full text-[11px] text-zinc-600">
                @error('foto') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror

                <div id="cropperWrapperIbadahCreate" class="hidden space-y-2.5 pt-2">
                    <div class="h-72 sm:h-96 w-full overflow-hidden rounded-xl bg-zinc-900 border border-zinc-300">
                        <img id="imageToCropIbadahCreate" src="" alt="Preview Crop" class="max-w-full block">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="btnZoomInIbadahCreate" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">+ Zoom In</button>
                        <button type="button" id="btnZoomOutIbadahCreate" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">- Zoom Out</button>
                        <button type="button" id="btnResetCropIbadahCreate" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">Reset Posisi</button>
                        <button type="button" id="btnCancelCropIbadahCreate" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg font-bold hover:bg-red-100">Hapus Foto</button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Keterangan / Kegiatan Rutin</label>
                <textarea name="keterangan" rows="3" placeholder="Contoh: Digunakan untuk ibadah rutin dan kegiatan hari besar keagamaan." class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">{{ old('keterangan') }}</textarea>
            </div>

            <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('admin.ibadah.index') }}" class="text-center px-4 py-2.5 font-bold text-zinc-600 bg-zinc-100 rounded-xl hover:bg-zinc-200 transition">Batal</a>
                <button type="submit" id="btnSubmitIbadahCreate" class="px-6 py-2.5 font-bold text-white bg-zinc-900 hover:bg-red-600 rounded-xl transition">Simpan Data Tempat Ibadah</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('inputFotoIbadahCreate');
    const croppedInput = document.getElementById('croppedFotoIbadahCreate');
    const cropperWrapper = document.getElementById('cropperWrapperIbadahCreate');
    const imageToCrop = document.getElementById('imageToCropIbadahCreate');
    const selectRasio = document.getElementById('selectRasioIbadahCreate');
    const selectUkuran = document.getElementById('selectUkuranIbadahCreate');
    const form = document.getElementById('formIbadahCreate');
    const btnSubmit = document.getElementById('btnSubmitIbadahCreate');
    let cropper = null;

    function getAspectRatioValue(val) {
        if (val === '16:9') return 16 / 9;
        if (val === '4:3') return 4 / 3;
        if (val === '1:1') return 1;
        return NaN;
    }

    inputFoto.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const ext = file.name.split('.').pop().toLowerCase();
        if (['heic', 'heif'].includes(ext)) {
            if (cropper) { cropper.destroy(); cropper = null; }
            cropperWrapper.classList.add('hidden');
            croppedInput.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (event) {
            imageToCrop.src = event.target.result;
            cropperWrapper.classList.remove('hidden');
            if (cropper) cropper.destroy();
            cropper = new Cropper(imageToCrop, {
                aspectRatio: getAspectRatioValue(selectRasio.value),
                viewMode: 1,
                autoCropArea: 1,
                responsive: true,
            });
        };
        reader.readAsDataURL(file);
    });

    selectRasio.addEventListener('change', function () {
        if (cropper) cropper.setAspectRatio(getAspectRatioValue(this.value));
    });

    document.getElementById('btnZoomInIbadahCreate').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('btnZoomOutIbadahCreate').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('btnResetCropIbadahCreate').addEventListener('click', () => cropper && cropper.reset());
    document.getElementById('btnCancelCropIbadahCreate').addEventListener('click', () => {
        if (cropper) { cropper.destroy(); cropper = null; }
        inputFoto.value = '';
        croppedInput.value = '';
        cropperWrapper.classList.add('hidden');
    });

    form.addEventListener('submit', function () {
        if (!cropper) return;
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan data & foto...';
        const maxWidth = parseInt(selectUkuran.value, 10) || 960;
        const canvas = cropper.getCroppedCanvas({ maxWidth: maxWidth, maxHeight: maxWidth, imageSmoothingQuality: 'high' });
        if (canvas) {
            croppedInput.value = canvas.toDataURL('image/jpeg', 0.88);
            inputFoto.value = '';
        }
    });
});
</script>
@endpush