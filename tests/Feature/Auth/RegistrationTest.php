<?php

namespace Tests\Feature\Auth;

use App\Models\Wilayah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        Storage::fake('public');
        $wilayah = Wilayah::create([
            'dusun' => 'Dukuh Krajan',
            'rw' => '01',
            'rt' => '01',
            'ketua_rt' => 'Supriyadi',
        ]);

        $response = $this->post('/register', [
            'name' => 'Warga Baru Pakis',
            'nik' => '3318190505990001',
            'no_kk' => '3318190505990000',
            'no_wa' => '081234567899',
            'tempat_lahir' => 'Pati',
            'tanggal_lahir' => '1999-05-05',
            'jenis_kelamin' => 'Laki-laki',
            'pekerjaan' => 'Wiraswasta',
            'wilayah_id' => $wilayah->id,
            'email' => 'wargabaru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'foto_ktp' => UploadedFile::fake()->image('ktp.jpg'),
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'nik' => '3318190505990001',
            'no_wa' => '081234567899',
        ]);
        $this->assertDatabaseHas('penduduk', [
            'nik' => '3318190505990001',
            'jenis_kelamin' => 'L',
            'wilayah_id' => $wilayah->id,
        ]);
    }
}
