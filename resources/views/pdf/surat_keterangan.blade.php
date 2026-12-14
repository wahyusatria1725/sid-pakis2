<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; margin: 18px 35px; color: #111; }
        table.kop { width: 100%; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; border-collapse: collapse; }
        table.kop td { vertical-align: middle; }
        .kop-text { text-align: center; }
        .kop-text h3, .kop-text h2, .kop-text p { margin: 0; }
        .kop-text h3 { font-size: 13pt; }
        .kop-text h2 { font-size: 15pt; letter-spacing: 0.5px; }
        .judul { text-align: center; margin-bottom: 20px; }
        .judul h4 { margin: 0; text-decoration: underline; text-transform: uppercase; font-size: 13pt; }
        table.biodata { width: 100%; margin: 14px 0 14px 20px; border-collapse: collapse; }
        table.biodata td { padding: 3px 5px; vertical-align: top; }
        .ttd { width: 45%; float: right; text-align: center; margin-top: 28px; }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('images/logo-desa.jpg');
        $logoBase64 = file_exists($logoPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    @endphp

    <table class="kop">
        <tr>
            <td width="85" align="center">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" width="70" alt="Logo Desa Pakis">
                @endif
            </td>
            <td class="kop-text">
                <h3>PEMERINTAH KABUPATEN PATI</h3>
                <h3>KECAMATAN TAYU</h3>
                <h2>PEMERINTAH DESA PAKIS</h2>
                <p style="font-size: 9.5pt;">Alamat: Jl. Raya Tayu–Pati Km. 23,2, Desa Pakis, Kec. Tayu, Kab. Pati Kode Pos 59155</p>
            </td>
            <td width="65"></td>
        </tr>
    </table>

    <div class="judul">
        <h4>{{ $pengajuan->jenisSurat->nama_surat }}</h4>
        <span>Nomor: {{ $pengajuan->nomor_surat }}</span>
    </div>

    <p>Yang bertanda tangan di bawah ini Kepala Desa Pakis, Kecamatan Tayu, Kabupaten Pati, menerangkan dengan sebenarnya bahwa:</p>

    @php $p = $pengajuan->user->penduduk; @endphp
    <table class="biodata">
        <tr><td width="180">Nama Lengkap</td><td width="10">:</td><td><strong>{{ $p->nama_lengkap ?? $pengajuan->user->name }}</strong></td></tr>
        <tr><td>NIK</td><td>:</td><td>{{ $pengajuan->user->nik }}</td></tr>
        <tr><td>Nomor KK</td><td>:</td><td>{{ $pengajuan->user->no_kk }}</td></tr>
        <tr><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{ $p ? $p->tempat_lahir . ', ' . $p->tanggal_lahir->format('d-m-Y') : '-' }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $p ? ($p->jenis_kelamin === 'L' ? 'Laki-Laki' : 'Perempuan') : '-' }}</td></tr>
        <tr><td>Agama</td><td>:</td><td>{{ $p->agama ?? 'Islam' }}</td></tr>
        <tr><td>Status Perkawinan</td><td>:</td><td>{{ $p->status_kawin ?? '-' }}</td></tr>
        <tr><td>Pekerjaan</td><td>:</td><td>{{ $p->pekerjaan ?? '-' }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>Desa Pakis {{ $p && $p->wilayah ? $p->wilayah->dusun . ' RT ' . $p->wilayah->rt . ' / RW ' . $p->wilayah->rw : '' }}, Kec. Tayu, Kab. Pati</td></tr>
    </table>

    <p>
        Orang tersebut di atas adalah benar-benar warga Desa Pakis, Kecamatan Tayu, Kabupaten Pati.
        Surat keterangan ini diberikan kepada yang bersangkutan untuk keperluan: <strong>{{ $pengajuan->keperluan }}</strong>.
        @if(!empty($pengajuan->data_tambahan['keterangan_tambahan']))
            ({{ $pengajuan->data_tambahan['keterangan_tambahan'] }}).
        @endif
    </p>

    <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="ttd">
        <p>Pakis, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Desa Pakis</p>
        <br><br><br>
        <p><strong><u>SUBIYANTO</u></strong></p>
    </div>
</body>
</html>
