@extends('layouts.public')

@section('title', 'Tambah Data Dukuh - Desa Pakis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl font-bold mt-1">Tambah Profil &amp; Foto Gapura Dukuh</h1>
        </div>
        <a href="{{ route('admin.dukuh.index') }}" class="self-start sm:self-auto bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-5 sm:p-8">
        <form id="formDukuhCreate" action="{{ route('admin.dukuh.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Nama Dukuh / Pedukuhan *</label>
                    <input type="text" name="nama_dukuh" value="{{ old('nama_dukuh') }}" required placeholder="Contoh: Dukuh Karang Tengah" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                    @error('nama_dukuh') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Label / Julukan Kawasan</label>
                    <input type="text" name="label_zona" value="{{ old('label_zona') }}" placeholder="Contoh: Pusat Pemerintahan / Kawasan Tengah" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Nama Kepala Dusun (Kadus)</label>
                    <input type="text" name="kepala_dusun" value="{{ old('kepala_dusun') }}" placeholder="Opsional" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Cakupan RW</label>
                    <input type="text" name="cakupan_rw" value="{{ old('cakupan_rw') }}" placeholder="Contoh: RW 04" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Cakupan RT</label>
                    <input type="text" name="cakupan_rt" value="{{ old('cakupan_rt') }}" placeholder="Contoh: RT 01 - RT 04" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah KK (Opsional)</label>
                    <input type="number" name="jumlah_kk" value="{{ old('jumlah_kk') }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah Jiwa (Opsional)</label>
                    <input type="number" name="jumlah_jiwa" value="{{ old('jumlah_jiwa') }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 1) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <!-- Upload, Crop & Pengaturan Ukuran Foto Gapura -->
            <div class="space-y-3 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <label class="block font-bold text-zinc-700">Foto Gapura / Lingkungan Dukuh</label>
                    <span class="text-[11px] text-zinc-500">Mendukung JPG, PNG, WEBP, HEIC</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Rasio Potongan Bingkai</label>
                        <select id="selectRasioCreate" name="rasio_foto" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="16:9" selected>16:9 (Lanskap Lebar - Standar Kartu)</option>
                            <option value="4:3">4:3 (Standar Kamera)</option>
                            <option value="1:1">1:1 (Persegi)</option>
                            <option value="auto">Bebas / Sesuai Potongan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-zinc-600 mb-1">Ukuran Resolusi Hasil Simpan</label>
                        <select id="selectUkuranCreate" class="w-full rounded-xl border-zinc-300 text-xs font-semibold focus:border-red-600 focus:ring-red-600">
                            <option value="960" selected>Standar Web (Lebar 960px - Cepat)</option>
                            <option value="1280">HD Tajam (Lebar 1280px)</option>
                            <option value="640">Ringan Hemat Kuota (Lebar 640px)</option>
                        </select>
                    </div>
                </div>

                <input type="file" id="inputFotoDukuhCreate" name="foto_gapura" accept="image/*,.heic,.heif" class="w-full text-[11px] text-zinc-600">
                @error('foto_gapura') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror

                <div id="cropperWrapperDukuhCreate" class="hidden space-y-2.5 pt-2">
                    <div class="h-72 sm:h-96 w-full overflow-hidden rounded-xl bg-zinc-900 border border-zinc-300">
                        <img id="imageToCropDukuhCreate" src="" alt="Preview Crop" class="max-w-full block">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="btnZoomInCreate" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">+ Zoom In</button>
                        <button type="button" id="btnZoomOutCreate" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">- Zoom Out</button>
                        <button type="button" id="btnResetCropCreate" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">Reset Posisi</button>
                        <button type="button" id="btnCancelCropCreate" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg font-bold hover:bg-red-100">Hapus Foto</button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Deskripsi &amp; Potensi Wilayah Dukuh</label>
                <textarea name="deskripsi" rows="3" placeholder="Jelaskan ciri khas, batas wilayah, atau fasilitas penting di dukuh ini..." class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('admin.dukuh.index') }}" class="text-center px-4 py-2.5 font-bold text-zinc-600 bg-zinc-100 rounded-xl hover:bg-zinc-200 transition">Batal</a>
                <button type="submit" id="btnSubmitDukuhCreate" class="px-6 py-2.5 font-bold text-white bg-zinc-900 hover:bg-red-600 rounded-xl transition">
                    Simpan Data Dukuh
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
    const inputFoto = document.getElementById('inputFotoDukuhCreate');
    const cropperWrapper = document.getElementById('cropperWrapperDukuhCreate');
    const imageToCrop = document.getElementById('imageToCropDukuhCreate');
    const selectRasio = document.getElementById('selectRasioCreate');
    const selectUkuran = document.getElementById('selectUkuranCreate');
    const form = document.getElementById('formDukuhCreate');
    const btnSubmit = document.getElementById('btnSubmitDukuhCreate');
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
        if (cropper) {
            cropper.setAspectRatio(getAspectRatioValue(this.value));
        }
    });

    document.getElementById('btnZoomInCreate').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('btnZoomOutCreate').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('btnResetCropCreate').addEventListener('click', () => cropper && cropper.reset());
    document.getElementById('btnCancelCropCreate').addEventListener('click', () => {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        inputFoto.value = '';
        cropperWrapper.classList.add('hidden');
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
            const croppedFile = new File([blob], 'gapura-dukuh.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(croppedFile);
            inputFoto.files = dt.files;
            form.submit();
        }, 'image/jpeg', 0.88);
    });
});
</script>
@endpush