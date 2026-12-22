<?php

namespace App\Http\Controllers;

use App\Services\ProfilService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(
        private readonly ProfilService $profilService
    ) {}

    public function index(Request $request): View
    {
        return view('profil.index', [
            'pengguna' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $pengguna = $request->user();
        $keyName = $pengguna->getKeyName();
        $keyValue = $pengguna->getKey();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique($pengguna->getTable(), 'username')->ignore($keyValue, $keyName),
            ],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $this->profilService->perbaruiProfil(
            $pengguna,
            $validated,
            $request->file('foto_profil')
        );

        return redirect()
            ->route('profil.index')
            ->with('status', 'Profil berhasil diperbarui.');
    }
}