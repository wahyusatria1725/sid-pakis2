<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $wilayahList = Wilayah::orderBy('dusun')->orderBy('rw')->orderBy('rt')->get();

        return view('auth.register', compact('wilayahList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'nik'           => ['required', 'digits:16', 'unique:users,nik'],
            'no_kk'         => ['required', 'digits:16'],
            'no_wa'         => ['required', 'string', 'max:20'],
            'tempat_lahir'  => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'pekerjaan'     => ['required', 'string', 'max:100'],
            'wilayah_id'    => ['nullable', 'exists:wilayah,id'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
            'foto_ktp'      => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = $request->file('foto_ktp')->store('ktp', 'public');

        $existingPenduduk = Schema::hasTable('penduduk')
            ? Penduduk::where('nik', $request->nik)->first()
            : null;

        // Jika NIK sudah ada di database kependudukan resmi dan No. KK cocok, otomatis verified
        $statusVerifikasi = ($existingPenduduk && $existingPenduduk->no_kk === $request->no_kk)
            ? 'verified'
            : 'pending';

        $user = User::create([
            'nik'               => $request->nik,
            'no_kk'             => $request->no_kk,
            'name'              => $request->name,
            'email'             => $request->email,
            'no_wa'             => $request->no_wa,
            'password'          => Hash::make($request->password),
            'role'              => 'warga',
            'foto_ktp_kk'       => $fotoPath,
            'status_verifikasi' => $statusVerifikasi,
            'catatan_verifikasi' => $statusVerifikasi === 'verified'
                ? 'Terverifikasi otomatis karena NIK & No. KK cocok dengan database kependudukan Desa Pakis.'
                : null,
        ]);

        // Sinkronkan ke tabel penduduk jika belum ada data resmi
        if (Schema::hasTable('penduduk') && ! $existingPenduduk) {
            $wilayahId = $request->wilayah_id ?: Wilayah::first()?->id;

            Penduduk::create([
                'no_kk'         => $request->no_kk,
                'nik'           => $request->nik,
                'nama_lengkap'  => $request->name,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin === 'Laki-laki' ? 'L' : 'P',
                'agama'         => 'Islam',
                'pendidikan'    => 'SLTA / Sederajat',
                'pekerjaan'     => $request->pekerjaan,
                'status_kawin'  => 'Belum Kawin',
                'wilayah_id'    => $wilayahId,
                'status_hidup'  => 'hidup',
            ]);
        }

        event(new Registered($user));
        Auth::login($user);

        $pesan = $statusVerifikasi === 'verified'
            ? 'Pendaftaran berhasil! NIK Anda terverifikasi otomatis berdasarkan data kependudukan Desa Pakis.'
            : 'Pendaftaran akun berhasil! Akun Anda sedang menunggu verifikasi NIK oleh perangkat Desa Pakis.';

        return redirect()->route('dashboard')->with('success', $pesan);
    }
}
