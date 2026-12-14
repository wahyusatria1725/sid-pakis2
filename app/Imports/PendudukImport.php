<?php

namespace App\Imports;

use App\Models\Penduduk;
use App\Models\Wilayah;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PendudukImport implements ToModel, WithHeadingRow
{
    public function model(array $row): ?Penduduk
    {
        if (empty($row['nik'])) {
            return null;
        }

        $wilayah = Wilayah::firstOrCreate([
            'dusun' => $row['dusun'] ?? 'Dukuh Krajan',
            'rw' => str_pad((string) ($row['rw'] ?? '01'), 2, '0', STR_PAD_LEFT),
            'rt' => str_pad((string) ($row['rt'] ?? '01'), 2, '0', STR_PAD_LEFT),
        ]);

        return Penduduk::updateOrCreate(
            ['nik' => (string) $row['nik']],
            [
                'no_kk' => (string) ($row['no_kk'] ?? '0000000000000000'),
                'nama_lengkap' => $row['nama_lengkap'] ?? $row['nama'] ?? 'Tanpa Nama',
                'tempat_lahir' => $row['tempat_lahir'] ?? 'Pati',
                'tanggal_lahir' => $row['tanggal_lahir'] ?? '1990-01-01',
                'jenis_kelamin' => in_array(strtoupper($row['jenis_kelamin'] ?? 'L'), ['L', 'LAKI-LAKI']) ? 'L' : 'P',
                'agama' => $row['agama'] ?? 'Islam',
                'pendidikan' => $row['pendidikan'] ?? '-',
                'pekerjaan' => $row['pekerjaan'] ?? '-',
                'status_kawin' => $row['status_kawin'] ?? 'Belum Kawin',
                'wilayah_id' => $wilayah->id,
                'status_hidup' => 'hidup',
            ]
        );
    }
}