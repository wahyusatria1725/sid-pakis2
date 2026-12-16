@extends('layouts.public')

@section('title', 'Edit Tempat Ibadah - Desa Pakis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl font-bold mt-1">Edit Data Tempat Ibadah</h1>
        </div>
        <a href="{{ route('admin.ibadah.index') }}" class="self-start sm:self-auto bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-5 sm:p-8">
        <form id="formIbadahEdit" action="{{ route('admin.ibadah.update', $ibadah) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="cropped_foto" id="croppedFotoIbadahEdit">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-bold text-zinc-700 mb-1">Nama Tempat Ibadah *</label>
                    <input type="text" name="nama_tempat" value="{{ old('nama_tempat', $ibadah->nama_tempat) }}" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jenis *</label>
                    <select name="jenis" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                        @foreach (['Masjid', 'Musholla', 'Gereja Kristen', 'Gereja Katolik', 'Pura', 'Vihara', 'Klenteng', 'Pesantren', 'TPQ / Madin', 'Lainnya'] as $j)
                            <option value="{{ $j }}" @selected(old('jenis', $ibadah->jenis) == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Lokasi / Dusun / RT-RW</label>
                    <input type="text" name="lokasi_dukuh" value="{{ old('lokasi_dukuh', $ibadah->lokasi_dukuh) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Pengurus / Takmir / Majelis</label>
                    <input type="text" name="pengurus" value="{{ old('pengurus', $ibadah->pengurus) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Tahun Berdiri</label>
                    <input type="number" name="tahun_berdiri" value="{{ old('tahun_berdiri', $ibadah->tahun_berdiri) }}" min="1800" max="2100" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Kapasitas Jamaah / Umat</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', $ibadah->kapasitas) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $ibadah->urutan) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="space-y-3 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                <label class="block font-bold text-zinc-700">Foto Bangunan Tempat Ibadah</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Rasio Potongan Bingkai</label>
                        <select id="selectRasioIbadahEdit" name="rasio_foto" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="16:9" @selected(old('rasio_foto', $ibadah->rasio_foto) == '16:9')>16:9 (Lanskap Lebar - Standar Kartu)</option>
                            <option value="4:3" @selected(old('rasio_foto', $ibadah->rasio_foto) == '4:3')>4:3 (Standar Kamera)</option>
                            <option value="1:1" @selected(old('rasio_foto', $ibadah->rasio_foto) == '1:1')>1:1 (Persegi)</option>
                            <option value="auto" @selected(old('rasio_foto', $ibadah->rasio_foto) == 'auto')>Bebas / Sesuai Potongan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Ukuran Resolusi Hasil Simpan</label>
                        <select id="selectUkuranIbadahEdit" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="960" selected>Standar Web (Lebar 960px)</option>
                            <option value="1280">HD Tajam (Lebar 1280px)</option>
                            <option value="640">Ringan Hemat Kuota (Lebar 640px)</option>
                        </select>
                    </div>
                </div>

                @if ($ibadah->foto)
                    <div id="existingPhotoBoxIbadah" class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 pt-1">
                        <img id="existingImgIbadah" src="{{ asset('storage/' . $ibadah->foto) }}" alt="{{ $ibadah->nama_tempat }}" class="w-full sm:w-44 aspect-video rounded-xl object-cover border border-zinc-200">
                        <button type="button" id="btnCropExistingIbadah" class="px-3.5 py-2.5 bg-zinc-900 hover:bg-red-600 text-white rounded-xl font-bold transition text-center">Sesuaikan Potongan / Ukuran Foto Ini</button>
                    </div>
                @endif

                <div>
                    <span class="block text-[11px] font-semibold text-zinc-600 mb-1">Atau unggah foto baru:</span>
                    <input type="file" id="inputFotoIbadahEdit" name="foto" accept="image/*,.heic,.heif" class="w-full text-[11px] text-zinc-600">
                </div>

                <div id="cropperWrapperIbadahEdit" class="hidden space-y-2.5 pt-2">
                    <div class="h-72 sm:h-96 w-full overflow-hidden rounded-xl bg-zinc-900 border border-zinc-300">
                        <img id="imageToCropIbadahEdit" src="" alt="Preview Crop" class="max-w-full block">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="btnZoomInIbadahEdit" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">+ Zoom In</button>
                        <button type="button" id="btnZoomOutIbadahEdit" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">- Zoom Out</button>
                        <button type="button" id="btnResetCropIbadahEdit" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">Reset Posisi</button>
                        <button type="button" id="btnCancelCropIbadahEdit" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg font-bold hover:bg-red-100">Batal Potong</button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Keterangan / Kegiatan Rutin</label>
                <textarea name="keterangan" rows="3" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">{{ old('keterangan', $ibadah->keterangan) }}</textarea>
            </div>

            <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('admin.ibadah.index') }}" class="text-center px-4 py-2.5 font-bold text-zinc-600 bg-zinc-100 rounded-xl hover:bg-zinc-200 transition">Batal</a>
                <button type="submit" id="btnSubmitIbadahEdit" class="px-6 py-2.5 font-bold text-white bg-zinc-900 hover:bg-red-600 rounded-xl transition">Perbarui Data Tempat Ibadah</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('inputFotoIbadahEdit');
    const croppedInput = document.getElementById('croppedFotoIbadahEdit');
    const cropperWrapper = document.getElementById('cropperWrapperIbadahEdit');
    const imageToCrop = document.getElementById('imageToCropIbadahEdit');
    const existingPhotoBox = document.getElementById('existingPhotoBoxIbadah');
    const btnCropExisting = document.getElementById('btnCropExistingIbadah');
    const existingImg = document.getElementById('existingImgIbadah');
    const selectRasio = document.getElementById('selectRasioIbadahEdit');
    const selectUkuran = document.getElementById('selectUkuranIbadahEdit');
    const form = document.getElementById('formIbadahEdit');
    const btnSubmit = document.getElementById('btnSubmitIbadahEdit');
    let cropper = null;

    function getAspectRatioValue(val) {
        if (val === '16:9') return 16 / 9;
        if (val === '4:3') return 4 / 3;
        if (val === '1:1') return 1;
        return NaN;
    }

    function initCropper(src) {
        imageToCrop.src = src;
        cropperWrapper.classList.remove('hidden');
        if (existingPhotoBox) existingPhotoBox.classList.add('hidden');
        if (cropper) cropper.destroy();
        cropper = new Cropper(imageToCrop, {
            aspectRatio: getAspectRatioValue(selectRasio.value),
            viewMode: 1,
            autoCropArea: 1,
            responsive: true,
        });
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
        reader.onload = function (event) { initCropper(event.target.result); };
        reader.readAsDataURL(file);
    });

    if (btnCropExisting && existingImg) {
        btnCropExisting.addEventListener('click', function () { initCropper(existingImg.src); });
    }

    selectRasio.addEventListener('change', function () {
        if (cropper) cropper.setAspectRatio(getAspectRatioValue(this.value));
    });

    document.getElementById('btnZoomInIbadahEdit').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('btnZoomOutIbadahEdit').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('btnResetCropIbadahEdit').addEventListener('click', () => cropper && cropper.reset());
    document.getElementById('btnCancelCropIbadahEdit').addEventListener('click', () => {
        if (cropper) { cropper.destroy(); cropper = null; }
        inputFoto.value = '';
        croppedInput.value = '';
        cropperWrapper.classList.add('hidden');
        if (existingPhotoBox) existingPhotoBox.classList.remove('hidden');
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