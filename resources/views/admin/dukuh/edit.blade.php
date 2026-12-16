@extends('layouts.public')

@section('title', 'Edit Data Dukuh - Desa Pakis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl font-bold mt-1">Edit Data &amp; Foto Gapura Dukuh</h1>
        </div>
        <a href="{{ route('admin.dukuh.index') }}" class="self-start sm:self-auto bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-5 sm:p-8">
        <form id="formDukuhEdit" action="{{ route('admin.dukuh.update', $dukuh) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Nama Dukuh / Pedukuhan *</label>
                    <input type="text" name="nama_dukuh" value="{{ old('nama_dukuh', $dukuh->nama_dukuh) }}" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Label / Julukan Kawasan</label>
                    <input type="text" name="label_zona" value="{{ old('label_zona', $dukuh->label_zona) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Nama Kepala Dusun (Kadus)</label>
                    <input type="text" name="kepala_dusun" value="{{ old('kepala_dusun', $dukuh->kepala_dusun) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Cakupan RW</label>
                    <input type="text" name="cakupan_rw" value="{{ old('cakupan_rw', $dukuh->cakupan_rw) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Cakupan RT</label>
                    <input type="text" name="cakupan_rt" value="{{ old('cakupan_rt', $dukuh->cakupan_rt) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah KK</label>
                    <input type="number" name="jumlah_kk" value="{{ old('jumlah_kk', $dukuh->jumlah_kk) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah Jiwa</label>
                    <input type="number" name="jumlah_jiwa" value="{{ old('jumlah_jiwa', $dukuh->jumlah_jiwa) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $dukuh->urutan) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <!-- Upload, Crop & Pengaturan Ukuran Foto Gapura -->
            <div class="space-y-3 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                <label class="block font-bold text-zinc-700">Foto Gapura / Lingkungan Dukuh</label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Rasio Potongan Bingkai</label>
                        <select id="selectRasioEdit" name="rasio_foto" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="16:9" @selected(old('rasio_foto', $dukuh->rasio_foto) == '16:9')>16:9 (Lanskap Lebar - Standar Kartu)</option>
                            <option value="4:3" @selected(old('rasio_foto', $dukuh->rasio_foto) == '4:3')>4:3 (Standar Kamera)</option>
                            <option value="1:1" @selected(old('rasio_foto', $dukuh->rasio_foto) == '1:1')>1:1 (Persegi)</option>
                            <option value="auto" @selected(old('rasio_foto', $dukuh->rasio_foto) == 'auto')>Bebas / Sesuai Potongan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Ukuran Resolusi Hasil Simpan</label>
                        <select id="selectUkuranEdit" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="960" selected>Standar Web (Lebar 960px - Cepat)</option>
                            <option value="1280">HD Tajam (Lebar 1280px)</option>
                            <option value="640">Ringan Hemat Kuota (Lebar 640px)</option>
                        </select>
                    </div>
                </div>

                @if ($dukuh->foto_gapura)
                    <div id="existingPhotoBoxDukuh" class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 pt-1">
                        <img id="existingImgDukuh" src="{{ asset('storage/' . $dukuh->foto_gapura) }}" alt="{{ $dukuh->nama_dukuh }}" class="w-full sm:w-44 aspect-video rounded-xl object-cover border border-zinc-200">
                        <button type="button" id="btnCropExistingDukuh" class="px-3.5 py-2.5 bg-zinc-900 hover:bg-red-600 text-white rounded-xl font-bold transition text-center">
                            Sesuaikan Potongan / Ukuran Foto Ini
                        </button>
                    </div>
                @endif

                <div>
                    <span class="block text-[11px] font-semibold text-zinc-600 mb-1">Atau unggah foto baru:</span>
                    <input type="file" id="inputFotoDukuhEdit" name="foto_gapura" accept="image/*,.heic,.heif" class="w-full text-[11px] text-zinc-600">
                </div>

                <div id="cropperWrapperDukuhEdit" class="hidden space-y-2.5 pt-2">
                    <div class="h-72 sm:h-96 w-full overflow-hidden rounded-xl bg-zinc-900 border border-zinc-300">
                        <img id="imageToCropDukuhEdit" src="" alt="Preview Crop" class="max-w-full block">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="btnZoomInEdit" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">+ Zoom In</button>
                        <button type="button" id="btnZoomOutEdit" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">- Zoom Out</button>
                        <button type="button" id="btnResetCropEdit" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">Reset Posisi</button>
                        <button type="button" id="btnCancelCropEdit" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg font-bold hover:bg-red-100">Batal Potong</button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Deskripsi &amp; Potensi Wilayah Dukuh</label>
                <textarea name="deskripsi" rows="3" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">{{ old('deskripsi', $dukuh->deskripsi) }}</textarea>
            </div>

            <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('admin.dukuh.index') }}" class="text-center px-4 py-2.5 font-bold text-zinc-600 bg-zinc-100 rounded-xl hover:bg-zinc-200 transition">Batal</a>
                <button type="submit" id="btnSubmitDukuhEdit" class="px-6 py-2.5 font-bold text-white bg-zinc-900 hover:bg-red-600 rounded-xl transition">
                    Perbarui Data Dukuh
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('inputFotoDukuhEdit');
    const cropperWrapper = document.getElementById('cropperWrapperDukuhEdit');
    const imageToCrop = document.getElementById('imageToCropDukuhEdit');
    const existingPhotoBox = document.getElementById('existingPhotoBoxDukuh');
    const btnCropExisting = document.getElementById('btnCropExistingDukuh');
    const existingImg = document.getElementById('existingImgDukuh');
    const selectRasio = document.getElementById('selectRasioEdit');
    const selectUkuran = document.getElementById('selectUkuranEdit');
    const form = document.getElementById('formDukuhEdit');
    const btnSubmit = document.getElementById('btnSubmitDukuhEdit');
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

        const reader = new FileReader();
        reader.onload = function (event) {
            initCropper(event.target.result);
        };
        reader.readAsDataURL(file);
    });

    if (btnCropExisting && existingImg) {
        btnCropExisting.addEventListener('click', function () {
            initCropper(existingImg.src);
        });
    }

    selectRasio.addEventListener('change', function () {
        if (cropper) {
            cropper.setAspectRatio(getAspectRatioValue(this.value));
        }
    });

    document.getElementById('btnZoomInEdit').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('btnZoomOutEdit').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('btnResetCropEdit').addEventListener('click', () => cropper && cropper.reset());
    document.getElementById('btnCancelCropEdit').addEventListener('click', () => {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        inputFoto.value = '';
        cropperWrapper.classList.add('hidden');
        if (existingPhotoBox) existingPhotoBox.classList.remove('hidden');
    });

    form.addEventListener('submit', function (e) {
        if (!cropper) return;
        e.preventDefault();
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Memproses gambar...';

        const maxWidth = parseInt(selectUkuran.value, 10) || 960;

        cropper.getCroppedCanvas({
            maxWidth: maxWidth,
            maxHeight: maxWidth,
            imageSmoothingQuality: 'high'
        }).toBlob(function (blob) {
            const croppedFile = new File([blob], 'gapura-dukuh-edited.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(croppedFile);
            inputFoto.files = dt.files;
            form.submit();
        }, 'image/jpeg', 0.88);
    });
});
</script>
@endpush