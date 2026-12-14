<?php

namespace App\Services;

use App\Models\Pengguna;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilService
{
    public function perbaruiProfil(Pengguna $pengguna, array $data, ?UploadedFile $foto = null): Pengguna
    {
        $payload = [
            'nama' => $data['nama'],
            'username' => $data['username'],
            'no_telp' => $data['no_telp'] ?? null,
        ];

        if ($foto !== null) {
            if (!empty($pengguna->foto_profil) && Storage::disk('public')->exists($pengguna->foto_profil)) {
                Storage::disk('public')->delete($pengguna->foto_profil);
            }

            $payload['foto_profil'] = $foto->store('profil', 'public');
        }

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $pengguna->update($payload);

        return $pengguna->fresh();
    }
}