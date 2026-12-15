@extends('layouts.public')

@section('title', 'Tambah Data Sekolah - Desa Pakis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="bg-zinc-950 text-white py-8 sm:py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Back-Office Pemerintahan</span>
            <h1 class="font-serif-title text-2xl font-bold mt-1">Tambah Data Sekolah</h1>
        </div>
        <a href="{{ route('admin.sekolah.index') }}" class="self-start sm:self-auto bg-zinc-900 border border-zinc-700 hover:border-white text-white px-4 py-2.5 rounded-full text-xs font-bold transition">&larr; Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-5 sm:p-8">
        <form id="formSekolahCreate" action="{{ route('admin.sekolah.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf

            <div>
                <label class="block font-bold text-zinc-700 mb-1">Nama Sekolah *</label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" required placeholder="Contoh: SD Negeri Pakis 01" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                @error('nama_sekolah') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jenjang *</label>
                    <select name="jenjang" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                        @foreach (['PAUD', 'TK', 'SD', 'MI', 'SMP', 'MTs', 'SMA', 'SMK', 'MA', 'Lainnya'] as $j)
                            <option value="{{ $j }}" @selected(old('jenjang') == $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Status *</label>
                    <select name="status" required class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                        <option value="Negeri" @selected(old('status') == 'Negeri')>Negeri</option>
                        <option value="Swasta" @selected(old('status') == 'Swasta')>Swasta</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">NPSN</label>
                    <input type="text" name="npsn" value="{{ old('npsn') }}" placeholder="Opsional" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Alamat / Lokasi Dusun</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Contoh: Dusun Krajan, Desa Pakis" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Nama Kepala Sekolah</label>
                    <input type="text" name="kepala_sekolah" value="{{ old('kepala_sekolah') }}" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah Siswa</label>
                    <input type="number" name="jumlah_siswa" value="{{ old('jumlah_siswa') }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
                <div>
                    <label class="block font-bold text-zinc-700 mb-1">Jumlah Guru / Tendik</label>
                    <input type="number" name="jumlah_guru" value="{{ old('jumlah_guru') }}" min="0" class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">
                </div>
            </div>

            <!-- Upload & Cropper Foto Gedung Sekolah -->
            <div class="space-y-3 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                <label class="block font-bold text-zinc-700">Foto Gedung Sekolah (Opsional, Rasio 16:9)</label>
                <input type="file" id="inputFotoCreate" name="foto" accept="image/*" class="w-full text-[11px] text-zinc-600">
                @error('foto') <p class="text-red-600 mt-1">{{ $message }}</p> @enderror

                <div id="cropperWrapperCreate" class="hidden space-y-2.5 pt-2">
                    <div class="h-64 sm:h-80 w-full overflow-hidden rounded-xl bg-zinc-900 border border-zinc-300">
                        <img id="imageToCropCreate" src="" alt="Preview Crop" class="max-w-full block">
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
                <label class="block font-bold text-zinc-700 mb-1">Keterangan / Akreditasi</label>
                <textarea name="keterangan" rows="3" placeholder="Contoh: Terakreditasi A, memiliki fasilitas perpustakaan dan UKS." class="w-full rounded-xl border-zinc-300 text-xs focus:border-red-600 focus:ring-red-600">{{ old('keterangan') }}</textarea>
            </div>

            <div class="pt-3 flex flex-col-reverse sm:flex-row justify-end gap-2">
                <a href="{{ route('admin.sekolah.index') }}" class="text-center px-4 py-2.5 font-bold text-zinc-600 bg-zinc-100 rounded-xl hover:bg-zinc-200 transition">Batal</a>
                <button type="submit" id="btnSubmitCreate" class="px-6 py-2.5 font-bold text-white bg-zinc-900 hover:bg-red-600 rounded-xl transition">
                    Simpan Data Sekolah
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
    const inputFoto = document.getElementById('inputFotoCreate');
    const cropperWrapper = document.getElementById('cropperWrapperCreate');
    const imageToCrop = document.getElementById('imageToCropCreate');
    const form = document.getElementById('formSekolahCreate');
    const btnSubmit = document.getElementById('btnSubmitCreate');
    let cropper = null;

    inputFoto.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            imageToCrop.src = event.target.result;
            cropperWrapper.classList.remove('hidden');

            if (cropper) cropper.destroy();
            cropper = new Cropper(imageToCrop, {
                aspectRatio: 16 / 9,
                viewMode: 1,
                autoCropArea: 1,
                responsive: true,
            });
        };
        reader.readAsDataURL(file);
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