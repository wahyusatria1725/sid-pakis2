<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalDesaPakisTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_with_authentic_pakis_data(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('Portal Resmi Pemerintah Desa Pakis');
        $this->get('/profil-desa')->assertOk()->assertSee("Dukuh Geta'an")->assertSee('33.18.19.2004');
        $this->get('/berita')->assertOk()->assertSee('Sedekah Bumi');
        $this->get('/potensi-umkm')->assertOk()->assertSee('Pasar Desa Pakis');
        $this->get('/apbdes')->assertOk()->assertSee('Dana Desa');
        $this->get('/pengaduan')->assertOk()->assertSee('Formulir Pengaduan');
        $this->get('/pengaduan/lacak')->assertOk();

        $berita = Berita::firstOrFail();
        $this->get(route('public.berita.show', $berita->slug))
            ->assertOk()
            ->assertSee($berita->judul);
    }

    public function test_anonymous_complaint_can_be_submitted_and_tracked_by_nik_hash(): void
    {
        $this->seed();

        $response = $this->post('/pengaduan', [
            'tipe_identitas' => 'anonim',
            'nik_pelacak' => '3318191111900001',
            'kategori' => 'Infrastruktur & Jalan',
            'judul' => 'Perbaikan Drainase Dukuh Krajan',
            'isi_laporan' => 'Saluran air tersumbat di dekat pertigaan jalan desa.',
            'lokasi' => 'Dukuh Krajan RW 01',
        ]);

        $response->assertRedirect();

        $this->get('/pengaduan/lacak?tiket=3318191111900001')
            ->assertOk()
            ->assertSee('Perbaikan Drainase Dukuh Krajan');
    }

    public function test_warga_can_submit_surat_and_admin_can_generate_pdf(): void
    {
        $this->seed();

        $warga = User::where('role', 'warga')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $jenisSurat = JenisSurat::firstOrFail();

        $this->actingAs($warga)->post(route('warga.surat.store'), [
            'jenis_surat_id' => $jenisSurat->id,
            'keperluan' => 'Persyaratan melamar kerja di Pati',
        ])->assertRedirect();

        $pengajuan = $warga->pengajuanSurat()->latest()->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.surat.update', $pengajuan), [
            'status' => 'siap_diambil',
            'catatan_admin' => 'Silakan ambil di Balai Desa Pakis.',
        ])->assertRedirect();

        $this->actingAs($admin)
            ->get(route('admin.surat.cetak', $pengajuan))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
