@extends('layouts.public')

@section('title', 'Edit Data Sekolah - Desa Pakis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl font-bold mt-1">Edit Data Sekolah</h1>
        </div>
        <a href="{{ route('admin.sekolah.index') }}" class="self-start sm:self-auto bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-5 sm:p-8">
        <form id="formSekolah" action="{{ route('admin.sekolah.update', $sekolah) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Nama Sekolah *</label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jenjang *</label>
                    <select name="jenjang" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                        @foreach (['PAUD', 'TK', 'SD', 'MI', 'SMP', 'MTs', 'SMA', 'SMK', 'MA', 'Lainnya'] as $j)
                            <option value="{{ $j }}" @selected(old('jenjang', $sekolah->jenjang) == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Status *</label>
                    <select name="status" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                        <option value="Negeri" @selected(old('status', $sekolah->status) == 'Negeri')>Negeri</option>
                        <option value="Swasta" @selected(old('status', $sekolah->status) == 'Swasta')>Swasta</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">NPSN</label>
                    <input type="text" name="npsn" value="{{ old('npsn', $sekolah->npsn) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Alamat / Lokasi Dusun</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $sekolah->alamat) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Nama Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah', $sekolah->kepala_sekolah) }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah Siswa</label>
                    <input type="number" name="jumlah_siswa" value="{{ old('jumlah_siswa', $sekolah->jumlah_siswa) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah Guru / Tendik</label>
                    <input type="number" name="jumlah_guru" value="{{ old('jumlah_guru', $sekolah->jumlah_guru) }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <!-- Upload & Cropper Foto -->
            <div class="space-y-3 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                <label class="block font-bold text-zinc-700">Foto Gedung Sekolah (Opsional, Rasio 16:9)</label>
                @if ($sekolah->foto)
                    <div id="existingPhotoBox" class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                        <img id="existingImg" src="{{ asset('storage/' . $sekolah->foto) }}" alt="{{ $sekolah->nama_sekolah }}" class="w-full sm:w-44 aspect-video rounded-xl object-cover border border-zinc-200">
                        <button type="button" id="btnCropExisting" class="px-3.5 py-2.5 bg-zinc-900 hover:bg-red-600 text-white rounded-xl font-bold transition text-center">
                            Sesuaikan Potongan Foto Ini
                        </button>
                    </div>
                @endif

                <div>
                    <span class="block text-[11px] font-semibold text-zinc-600 mb-1">Atau unggah foto baru:</span>
                    <input type="file" id="inputFoto" name="foto" accept="image/*" class="w-full text-[11px] text-zinc-600">
                </div>

                <div id="cropperWrapper" class="hidden space-y-2.5 pt-2">
                    <div class="h-64 sm:h-80 w-full overflow-hidden rounded-xl bg-zinc-900 border border-zinc-300">
                        <img id="imageToCrop" src="" alt="Preview Crop" class="max-w-full block">
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" id="btnZoomIn" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">+ Zoom In</button>
                        <button type="button" id="btnZoomOut" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">- Zoom Out</button>
                        <button type="button" id="btnResetCrop" class="px-3 py-1.5 bg-white border border-zinc-300 rounded-lg font-bold hover:bg-zinc-100">Reset Posisi</button>
                        <button type="button" id="btnCancelCrop" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg font-bold hover:bg-red-100">Batal Potong</button>
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Keterangan / Akreditasi</label>
                <textarea name="keterangan" rows="3" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">{{ old('keterangan', $sekolah->keterangan) }}</textarea>
            </div>

            <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('admin.sekolah.index') }}" class="text-center px-4 py-2.5 font-bold text-zinc-600 bg-zinc-100 rounded-xl hover:bg-zinc-200 transition">Batal</a>
                <button type="submit" id="btnSubmit" class="px-6 py-2.5 font-bold text-white bg-zinc-900 hover:bg-red-600 rounded-xl transition">
                    Perbarui Data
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
    const inputFoto = document.getElementById('inputFoto');
    const cropperWrapper = document.getElementById('cropperWrapper');
    const imageToCrop = document.getElementById('imageToCrop');
    const existingPhotoBox = document.getElementById('existingPhotoBox');
    const btnCropExisting = document.getElementById('btnCropExisting');
    const existingImg = document.getElementById('existingImg');
    const form = document.getElementById('formSekolah');
    const btnSubmit = document.getElementById('btnSubmit');
    let cropper = null;

    function initCropper(src) {
        imageToCrop.src = src;
        cropperWrapper.classList.remove('hidden');
        if (existingPhotoBox) existingPhotoBox.classList.add('hidden');

        if (cropper) cropper.destroy();
        cropper = new Cropper(imageToCrop, {
            aspectRatio: 16 / 9,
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

    document.getElementById('btnZoomIn').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('btnZoomOut').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('btnResetCrop').addEventListener('click', () => cropper && cropper.reset());
    document.getElementById('btnCancelCrop').addEventListener('click', () => {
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

        cropper.getCroppedCanvas({
            width: 960,
            height: 540,
            imageSmoothingQuality: 'high'
        }).toBlob(function (blob) {
            const croppedFile = new File([blob], 'sekolah-cropped.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(croppedFile);
            inputFoto.files = dt.files;
            form.submit();
        }, 'image/jpeg', 0.88);
    });
});
</script>
@endpush