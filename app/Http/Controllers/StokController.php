<?php

namespace App\Http\Controllers;

use App\Models\Beras;
use App\Models\KategoriBeras;
use App\Models\Pengguna;
use App\Models\RiwayatStok;
use App\Services\StokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class StokController extends Controller
{
    public function __construct(private readonly StokService $stokService)
    {
    }

    public function index(Request $request): View
    {
        $ambangStokRendah = (float) config('stok.ambang_rendah_kg', 10);

        $query = Beras::with('kategori')
            ->when($request->filled('cari'), function ($q) use ($request) {
                $cari = $request->string('cari')->trim();
                $q->where('nama_beras', 'like', "%{$cari}%");
            })
            ->when($request->filled('id_kategori'), function ($q) use ($request) {
                $q->where('id_kategori', $request->integer('id_kategori'));
            })
            ->when($request->filled('status_beras'), function ($q) use ($request) {
                $q->where('status_beras', $request->string('status_beras'));
            })
            ->when($request->boolean('stok_rendah'), function ($q) use ($ambangStokRendah) {
                $q->where('stok_kg', '<=', $ambangStokRendah);
            })
            ->orderBy('nama_beras');

        $berasList = $query->paginate(10)->withQueryString();
        $kategoriList = KategoriBeras::orderBy('nama_kategori')->get();
        $penggunaList = Pengguna::orderBy('nama')->get();

        return view('admin.stok.index', [
            'berasList' => $berasList,
            'kategoriList' => $kategoriList,
            'penggunaList' => $penggunaList,
            'ambangStokRendah' => $ambangStokRendah,
        ]);
    }

    public function sesuaikan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_beras' => ['required', 'integer', 'exists:beras,id_beras'],
            'jenis_perubahan' => ['required', 'in:masuk,keluar,penyesuaian'],
            'jumlah_kg' => ['nullable', 'numeric', 'min:0'],
            'stok_target' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['required', 'string', 'max:500'],
        ], [
            'id_beras.required' => 'Pilih data beras terlebih dahulu.',
            'id_beras.exists' => 'Data beras tidak ditemukan.',
            'jenis_perubahan.required' => 'Pilih jenis perubahan stok.',
            'jenis_perubahan.in' => 'Jenis perubahan stok tidak valid.',
            'jumlah_kg.numeric' => 'Jumlah stok harus berupa angka.',
            'jumlah_kg.min' => 'Jumlah stok tidak boleh negatif.',
            'stok_target.numeric' => 'Stok target harus berupa angka.',
            'stok_target.min' => 'Stok target tidak boleh negatif.',
            'keterangan.required' => 'Keterangan penyesuaian stok wajib diisi.',
        ]);

        $idPengguna = (int) (Auth::id() ?? $request->input('id_pengguna') ?? 1);
        $jenis = $validated['jenis_perubahan'];
        $jumlahKg = (float) ($validated['jumlah_kg'] ?? 0);
        $stokTarget = isset($validated['stok_target']) && $validated['stok_target'] !== ''
            ? (float) $validated['stok_target']
            : null;

        if ($jenis !== 'penyesuaian' && $jumlahKg <= 0) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_kg' => 'Jumlah perubahan stok harus lebih dari 0 kg.']);
        }

        if ($jenis === 'penyesuaian' && $stokTarget === null && $jumlahKg <= 0) {
            return back()
                ->withInput()
                ->withErrors(['stok_target' => 'Isi stok hasil koreksi atau selisih jumlah yang lebih dari 0 kg.']);
        }

        try {
            $riwayat = $this->stokService->ubahStok(
                idBeras: (int) $validated['id_beras'],
                idPengguna: $idPengguna,
                jenisPerubahan: $jenis,
                jumlahKg: $jumlahKg,
                keterangan: $validated['keterangan'],
                stokTarget: $stokTarget
            );

            return redirect()
                ->route('admin.stok.index')
                ->with('success', "Stok berhasil diperbarui menjadi {$riwayat->stok_sesudah} kg.");
        } catch (InvalidArgumentException $e) {
            return back()
                ->withInput()
                ->withErrors(['stok' => $e->getMessage()]);
        } catch (Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['stok' => 'Terjadi kesalahan saat menyimpan perubahan stok.']);
        }
    }

    public function riwayat(Request $request): View
    {
        $query = RiwayatStok::with(['beras.kategori', 'pengguna'])
            ->when($request->filled('id_beras'), function ($q) use ($request) {
                $q->where('id_beras', $request->integer('id_beras'));
            })
            ->when($request->filled('jenis_perubahan'), function ($q) use ($request) {
                $q->where('jenis_perubahan', $request->string('jenis_perubahan'));
            })
            ->when($request->filled('id_pengguna'), function ($q) use ($request) {
                $q->where('id_pengguna', $request->integer('id_pengguna'));
            })
            ->when($request->filled('tanggal_dari'), function ($q) use ($request) {
                $q->whereDate('tanggal', '>=', $request->string('tanggal_dari'));
            })
            ->when($request->filled('tanggal_sampai'), function ($q) use ($request) {
                $q->whereDate('tanggal', '<=', $request->string('tanggal_sampai'));
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id_riwayat_stok');

        $riwayatList = $query->paginate(15)->withQueryString();
        $berasList = Beras::orderBy('nama_beras')->get();
        $penggunaList = Pengguna::orderBy('nama')->get();

        return view('admin.riwayat-stok.index', [
            'riwayatList' => $riwayatList,
            'berasList' => $berasList,
            'penggunaList' => $penggunaList,
        ]);
    }
}