<?php

namespace App\Http\Controllers;

use App\Models\KerajinanDaerah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KerajinanController extends Controller
{
    private function storeName(): string
    {
        return \App\Models\Furniture::value('nama_toko') ?? config('app.name');
    }

    // ── PUBLIC ────────────────────────────────────────────────

    // GET /kerajinan/{slug}
    public function show(string $slug)
    {
        $kerajinan = KerajinanDaerah::where('slug', $slug)
            ->where('aktif', true)
            ->firstOrFail();

        // Produk terkait dari katalog berdasarkan kategori / nama kecamatan
        $produkTerkait = \App\Models\Barang::where('stok_barang', '>', 0)
            ->where(function ($q) use ($kerajinan) {
                $q->where('kategori', 'like', '%' . $kerajinan->kecamatan . '%')
                  ->orWhere('nama_barang', 'like', '%' . explode(' ', $kerajinan->kerajinan_utama)[0] . '%');
            })
            ->take(4)
            ->get();

        return view('kerajinan-detail', [
            'kerajinan'     => $kerajinan,
            'produkTerkait' => $produkTerkait,
            'store_name'    => $this->storeName(),
            'whatsapp'      => HomeController::getWhatsapp(),
        ]);
    }

    // GET /api/kerajinan — data untuk peta (JSON)
    public function apiIndex()
    {
        $data = \Illuminate\Support\Facades\Cache::remember('kerajinan_api', 86400, function () {
            return KerajinanDaerah::where('aktif', true)
                ->get(['id', 'kecamatan', 'slug', 'kerajinan_utama', 'tagline',
                       'deskripsi_singkat', 'foto_utama', 'warna',
                       'produk_unggulan', 'bahan_utama', 'sejak'])
                ->map(function ($k) {
                    return [
                        'kecamatan'        => $k->kecamatan,
                        'slug'             => $k->slug,
                        'kerajinan_utama'  => $k->kerajinan_utama,
                        'tagline'          => $k->tagline,
                        'deskripsi_singkat'=> $k->deskripsi_singkat,
                        'foto_url'         => $k->foto_utama ? asset('storage/' . $k->foto_utama) : null,
                        'warna'            => $k->warna,
                        'produk_unggulan'  => $k->produk_unggulan,
                        'bahan_utama'      => $k->bahan_utama,
                        'sejak'            => $k->sejak,
                    ];
                });
        });

        return response()->json(['success' => true, 'data' => $data])
            ->header('Cache-Control', 'public, max-age=86400, stale-while-revalidate=3600');
    }

    // ── ADMIN ─────────────────────────────────────────────────

    // GET /admin/kerajinan
    public function adminIndex()
    {
        $items = KerajinanDaerah::orderBy('kecamatan')->get();
        return view('admin.kerajinan', array_merge(
            ['items' => $items, 'store_name' => $this->storeName()],
            ['pendingReservasi' => \App\Models\Reservasi::where('status', 'Menunggu')->count()]
        ));
    }

    // POST /admin/kerajinan
    public function adminStore(Request $request)
    {
        $request->validate([
            'kecamatan'         => 'required|string|max:100',
            'kerajinan_utama'   => 'required|string|max:150',
            'tagline'           => 'nullable|string|max:200',
            'deskripsi_singkat' => 'required|string|max:500',
            'deskripsi_lengkap' => 'nullable|string',
            'foto_utama'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'galeri.*'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'warna'             => 'nullable|string|max:7',
            'produk_unggulan'   => 'nullable|string|max:200',
            'bahan_utama'       => 'nullable|string|max:100',
            'sejak'             => 'nullable|string|max:50',
            'aktif'             => 'nullable|boolean',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_utama')) {
            $fotoPath = $request->file('foto_utama')->store('kerajinan', 'public');
        }

        $galeri = [];
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $file) {
                $galeri[] = $file->store('kerajinan/galeri', 'public');
            }
        }

        KerajinanDaerah::create([
            'kecamatan'         => $request->kecamatan,
            'slug'              => Str::slug($request->kecamatan),
            'kerajinan_utama'   => $request->kerajinan_utama,
            'tagline'           => $request->tagline,
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'deskripsi_lengkap' => $request->deskripsi_lengkap,
            'foto_utama'        => $fotoPath,
            'galeri'            => $galeri ?: null,
            'warna'             => $request->warna ?? '#8A5A3B',
            'produk_unggulan'   => $request->produk_unggulan,
            'bahan_utama'       => $request->bahan_utama,
            'sejak'             => $request->sejak,
            'aktif'             => $request->boolean('aktif', true),
        ]);

        \Illuminate\Support\Facades\Cache::forget('kerajinan_api');
        return response()->json(['success' => true, 'message' => 'Data kerajinan berhasil ditambahkan']);    }

    // PUT /admin/kerajinan/{id}
    public function adminUpdate(Request $request, int $id)
    {
        $kerajinan = KerajinanDaerah::findOrFail($id);

        $request->validate([
            'kecamatan'         => 'required|string|max:100',
            'kerajinan_utama'   => 'required|string|max:150',
            'tagline'           => 'nullable|string|max:200',
            'deskripsi_singkat' => 'required|string|max:500',
            'deskripsi_lengkap' => 'nullable|string',
            'foto_utama'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'warna'             => 'nullable|string|max:7',
            'produk_unggulan'   => 'nullable|string|max:200',
            'bahan_utama'       => 'nullable|string|max:100',
            'sejak'             => 'nullable|string|max:50',
            'aktif'             => 'nullable|boolean',
        ]);

        $updates = $request->only([
            'kecamatan', 'kerajinan_utama', 'tagline',
            'deskripsi_singkat', 'deskripsi_lengkap',
            'warna', 'produk_unggulan', 'bahan_utama', 'sejak',
        ]);
        $updates['aktif'] = $request->boolean('aktif', true);
        $updates['slug']  = Str::slug($request->kecamatan);

        if ($request->hasFile('foto_utama')) {
            if ($kerajinan->foto_utama) Storage::disk('public')->delete($kerajinan->foto_utama);
            $updates['foto_utama'] = $request->file('foto_utama')->store('kerajinan', 'public');
        }

        $kerajinan->update($updates);

        \Illuminate\Support\Facades\Cache::forget('kerajinan_api');
        return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui', 'data' => $kerajinan]);
    }

    // DELETE /admin/kerajinan/{id}
    public function adminDestroy(int $id)
    {
        $kerajinan = KerajinanDaerah::findOrFail($id);

        if ($kerajinan->foto_utama) Storage::disk('public')->delete($kerajinan->foto_utama);
        foreach ($kerajinan->galeri ?? [] as $path) {
            Storage::disk('public')->delete($path);
        }

        $kerajinan->delete();
        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus']);
    }

    // PATCH /admin/kerajinan/{id}/toggle
    public function adminToggle(int $id)
    {
        $kerajinan = KerajinanDaerah::findOrFail($id);
        $kerajinan->update(['aktif' => !$kerajinan->aktif]);
        return response()->json(['success' => true, 'aktif' => $kerajinan->aktif]);
    }
}
