<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_only_their_own_profile_and_store_a_hashed_password_and_photo(): void
    {
        Storage::fake('public');
        $pengguna = $this->buatPengguna('kasir', 'kasir-profile');
        $penggunaLain = $this->buatPengguna('pemilik', 'pemilik-profile');

        $this->actingAs($pengguna)->put(route('profil.update'), [
            'nama' => 'Nama Baru',
            'username' => 'kasir-baru',
            'no_telp' => '08123456789',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
            'foto_profil' => UploadedFile::fake()->image('profil.png'),
            'id_pengguna' => $penggunaLain->id_pengguna,
            'role' => 'admin',
            'status_akun' => 'nonaktif',
        ])->assertRedirect(route('profil.index'))
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $pengguna->refresh();
        $this->assertSame('Nama Baru', $pengguna->nama);
        $this->assertSame('kasir-baru', $pengguna->username);
        $this->assertSame('kasir', $pengguna->role);
        $this->assertSame('aktif', $pengguna->status_akun);
        $this->assertTrue(Hash::check('password-baru', $pengguna->password));
        $this->assertNotNull($pengguna->foto_profil);
        $this->assertTrue(Storage::disk('public')->exists($pengguna->foto_profil));
        $this->assertSame('pemilik-profile', $penggunaLain->fresh()->username);
        $this->assertSame('pemilik', $penggunaLain->fresh()->role);
    }

    public function test_profile_update_rejects_a_username_owned_by_another_user(): void
    {
        $pengguna = $this->buatPengguna('kasir', 'kasir-profile');
        $penggunaLain = $this->buatPengguna('pemilik', 'pemilik-profile');

        $this->actingAs($pengguna)->put(route('profil.update'), [
            'nama' => 'Nama Tidak Berubah',
            'username' => $penggunaLain->username,
            'no_telp' => null,
        ])->assertSessionHasErrors('username');

        $this->assertSame('kasir-profile', $pengguna->fresh()->username);
    }

    private function buatPengguna(string $role, string $username): Pengguna
    {
        return Pengguna::create([
            'nama' => ucfirst($role).' Profile',
            'username' => $username,
            'password' => Hash::make('password-lama'),
            'role' => $role,
            'status_akun' => 'aktif',
        ]);
    }
}
