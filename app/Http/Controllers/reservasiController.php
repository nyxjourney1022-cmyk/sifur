<?php

namespace App\Http\Controllers;

use App\Http\Controllers\CheckoutController;
use App\Models\Barang;
use App\Models\Reservasi;
use App\Models\DetailReservasi;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class reservasiController extends Controller
{
    // ══════════════════════════════════════════════════════════
    // PELANGGAN — halaman publik (auth)
    // ══════════════════════════════════════════════════════════

    // GET /reservasi
    public function showForm()
    {
        $barangs = Barang::where('stok_barang', '>', 0)
            ->orderBy('nama_barang')
            ->get(['id', 'nama_barang', 'kategori', 'harga', 'stok_barang']);

        $user      = auth()->user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();
        $addresses = $user->addresses()->orderByDesc('is_default')->get();

        return view('reservasi', [
            'barangs'    => $barangs,
            'pelanggan'  => $pelanggan,
            'user'       => $user,
            'addresses'  => $addresses,
            'store_name' => \App\Models\Furniture::value('nama_toko') ?? config('app.name'),
        ]);
    }

    // POST /reservasi
    public function storeByUser(Request $request)
    {
        $request->validate([
            'catatan'             => 'nullable|string|max:500',
            'address_id'          => 'nullable|exists:user_addresses,id,user_id,' . auth()->id(),
            'no_tlp'              => 'nullable|string|max:20',
            'alamat_baru'         => 'nullable|string|max:500',
            'kota_baru'           => 'nullable|string|max:100',
            'metode_pengiriman'   => 'required|in:cod,non-cod',
            'details'             => 'required|array|min:1',
            'details.*.barang_id' => 'required|integer|distinct|exists:barangs,id',
            'details.*.jumlah'    => 'required|integer|min:1',
        ]);

        $user = auth()->user();

        // Validasi: harus ada alamat
        $addresses = $user->addresses()->count();
        if (!$request->address_id && !$request->alamat_baru) {
            return back()->withErrors(['address' => 'Silakan pilih atau tambahkan alamat pengiriman.'])->withInput();
        }

        // Validasi: no telepon wajib
        if (!$user->phone && !$request->no_tlp) {
            return back()->withErrors(['no_tlp' => 'Nomor telepon wajib diisi.'])->withInput();
        }

        $reservasi = DB::transaction(function () use ($request, $user) {
            $barangIds = collect($request->details)->pluck('barang_id')->unique()->sort()->values();
            $barangs   = Barang::whereIn('id', $barangIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            // Validasi stok
            foreach ($request->details as $item) {
                $barang = $barangs->get($item['barang_id']);
                if (!$barang || $barang->stok_barang < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'details' => ['Stok ' . ($barang->nama_barang ?? 'barang') . ' tidak mencukupi (tersisa ' . ($barang->stok_barang ?? 0) . ').'],
                    ]);
                }
            }

            // Update no_tlp user kalau baru diisi
            $noTlp = $user->phone ?? $request->no_tlp;
            if (!$user->phone && $request->no_tlp) {
                $user->update(['phone' => $request->no_tlp]);
            }

            // Simpan alamat baru kalau user isi manual
            if (!$request->address_id && $request->alamat_baru) {
                $isFirst = $user->addresses()->count() === 0;
                $addr = $user->addresses()->create([
                    'nama_penerima' => $user->name,
                    'no_tlp'        => $noTlp ?? '-',
                    'alamat'        => $request->alamat_baru,
                    'kota'          => $request->kota_baru ?? '',
                    'provinsi'      => '',
                    'kode_pos'      => '',
                    'label'         => 'Alamat Reservasi',
                    'is_default'    => $isFirst,
                ]);
                $alamatStr = $request->alamat_baru . ($request->kota_baru ? ', ' . $request->kota_baru : '');
            } else {
                $addr = $user->addresses()->find($request->address_id);
                $alamatStr = $addr ? $addr->alamat . ', ' . $addr->kota : '-';
            }

            // Pastikan data pelanggan ada / update
            $pelanggan = Pelanggan::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama'   => $user->name,
                    'no_tlp' => $noTlp ?? '-',
                    'alamat' => $alamatStr,
                ]
            );

            $reservasi = Reservasi::create([
                'pelanggan_id'      => $pelanggan->id,
                'tanggal_reservasi' => now(),
                'catatan'           => $request->catatan,
                'status'            => 'Menunggu',
                'stok_dikurangi'    => true,
                'estimasi_hari'     => 7,
                'metode_pengiriman' => $request->metode_pengiriman,
                'kota_tujuan'       => $alamatStr ? (isset($addr) ? $addr->kota : ($request->kota_baru ?? '')) : '',
            ]);

            foreach ($request->details as $item) {
                $barang = $barangs->get($item['barang_id']);
                $barang->decrement('stok_barang', $item['jumlah']);
                DetailReservasi::create([
                    'reservasi_id' => $reservasi->id,
                    'barang_id'    => $item['barang_id'],
                    'jumlah'       => $item['jumlah'],
                ]);
            }

            return $reservasi;
        });

        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi #' . $reservasi->id . ' berhasil dibuat! Tim kami akan segera menghubungi kamu.');
    }

    // POST /reservasi/{id}/cancel
    public function cancelByUser(Request $request, int $id)
    {
        $user      = auth()->user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();

        if (!$pelanggan) abort(403);

        $reservasi = Reservasi::where('id', $id)
            ->where('pelanggan_id', $pelanggan->id)
            ->firstOrFail();

        // Hanya boleh batalkan jika masih Menunggu — status lain hanya admin
        if ($reservasi->status !== 'Menunggu') {
            return back()->withErrors(['cancel' => 'Reservasi yang sudah diproses hanya dapat dibatalkan oleh admin. Hubungi kami via WhatsApp.']);
        }

        DB::transaction(function () use ($reservasi) {
            if ($reservasi->stok_dikurangi) {
                foreach ($reservasi->detailReservasis as $detail) {
                    $detail->barang?->increment('stok_barang', $detail->jumlah);
                }
            }
            $reservasi->update(['status' => 'Dibatalkan', 'stok_dikurangi' => false]);
        });

        return back()->with('success', 'Reservasi #' . $reservasi->id . ' berhasil dibatalkan.');
    }

    // PATCH /api/reservasi/{id}/status — acc atau tolak oleh admin
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status'       => 'required|in:Diproses,Diterima,Selesai,Dibatalkan,Ditolak,Menunggu',
            'estimasi_hari'=> 'nullable|integer|min:1|max:365',
        ]);

        $reservasi = Reservasi::findOrFail($id);

        $updates = ['status' => $request->status];

        // Saat admin menerima → hitung estimasi selesai + tanggal kirim untuk non-COD
        if (in_array($request->status, ['Diproses', 'Diterima'])) {
            $hari = $request->estimasi_hari ?? $reservasi->estimasi_hari ?? 7;
            $estimasiSelesai = now()->addDays($hari);
            $updates['estimasi_hari']    = $hari;
            $updates['estimasi_selesai'] = $estimasiSelesai->toDateString();

            // Non-COD: berangkat Senin setelah selesai pengerjaan
            if ($reservasi->metode_pengiriman === 'non-cod') {
                // Cari Senin terdekat setelah estimasi selesai
                $senin = $estimasiSelesai->copy()->isMonday()
                    ? $estimasiSelesai->copy()
                    : $estimasiSelesai->copy()->next('Monday');

                $kota          = $reservasi->kota_tujuan ?? '';
                $jarakKm       = $kota ? CheckoutController::hitungJarakPublic($kota) : 400;
                $hariPerjalanan = CheckoutController::hitungEstimasiHariPublic($jarakKm);

                $updates['jarak_km']              = $jarakKm;
                $updates['tanggal_kirim']          = $senin->toDateString();
                $updates['tanggal_estimasi_tiba']  = $senin->copy()->addDays($hariPerjalanan)->toDateString();
            }
        }

        $reservasi->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'Status reservasi diperbarui',
            'data'    => $reservasi->fresh()->load(['pelanggan', 'detailReservasis.barang']),
            'sudah_dibayar' => (bool) $reservasi->fresh()->sudah_dibayar,
        ]);
    }

    // GET /reservasi/{id}/track
    public function trackReservasi(int $id)
    {
        $user      = auth()->user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();
        if (!$pelanggan) return redirect()->route('reservasi.index');

        $reservasi = Reservasi::with('detailReservasis.barang')
            ->where('pelanggan_id', $pelanggan->id)
            ->findOrFail($id);

        $estHari       = $reservasi->estimasi_hari ?? 7;
        $minAmbilCod   = now()->addDays($estHari)->format('Y-m-d');
        $seninKirim    = now()->isMonday() && now()->hour < 12
            ? now()->format('Y-m-d')
            : now()->next('Monday')->format('Y-m-d');

        return view('reservasi-track', [
            'reservasi'    => $reservasi,
            'estHari'      => $estHari,
            'minAmbilCod'  => $minAmbilCod,
            'seninKirim'   => $seninKirim,
            'whatsapp'     => HomeController::getWhatsapp(),
            'store_name'   => \App\Models\Furniture::value('nama_toko') ?? config('app.name'),
        ]);
    }

    // POST /reservasi/{id}/pilih-metode
    public function pilihMetodeReservasi(Request $request, int $id)
    {
        $request->validate([
            'metode_pengiriman' => 'required|in:cod,non-cod',
            'tanggal_ambil'     => 'nullable|date',
        ]);

        $user      = auth()->user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();
        if (!$pelanggan) abort(403);

        $reservasi = Reservasi::where('pelanggan_id', $pelanggan->id)->findOrFail($id);

        $estHari = $reservasi->estimasi_hari ?? 7;

        if ($request->metode_pengiriman === 'non-cod') {
            $senin = now()->isMonday() && now()->hour < 12 ? now()->startOfDay() : now()->next('Monday');
            $reservasi->update([
                'metode_pengiriman'     => 'non-cod',
                'tanggal_kirim'         => $senin->toDateString(),
                'tanggal_estimasi_tiba' => $senin->copy()->addDays(3)->toDateString(),
            ]);
            return redirect()->route('reservasi.index', ['tab' => 'riwayat'])
                ->with('success', 'Metode transfer dipilih. Barang berangkat ' . \Carbon\Carbon::parse($senin)->translatedFormat('d M Y') . '.');
        } else {
            $reservasi->update(['metode_pengiriman' => 'cod']);
            $namaBarang = $reservasi->detailReservasis->first()?->barang?->nama_barang ?? 'pesanan';
            $pesan = "Halo, saya ingin janjian COD untuk reservasi #{$reservasi->id} ({$namaBarang}) atas nama {$user->name}. Mohon info waktu dan lokasi pengambilan. Terima kasih!";
            $wa    = 'https://wa.me/' . preg_replace('/\D/', '', HomeController::getWhatsapp()) . '?text=' . urlencode($pesan);
            return redirect($wa);
        }
    }

    // GET /reservasi/{id}/bayar — halaman QRIS
    public function showBayar(int $id)
    {
        $user      = auth()->user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();
        if (!$pelanggan) return redirect()->route('reservasi.index');

        $reservasi = Reservasi::with('detailReservasis.barang')
            ->where('pelanggan_id', $pelanggan->id)
            ->where('metode_pengiriman', 'non-cod')
            ->findOrFail($id);

        $total = $reservasi->detailReservasis->sum(fn($d) => $d->jumlah * ($d->barang->harga ?? 0));

        return view('reservasi-bayar', [
            'reservasi'  => $reservasi,
            'total'      => $total,
            'store_name' => \App\Models\Furniture::value('nama_toko') ?? config('app.name'),
        ]);
    }

    // POST /reservasi/{id}/bayar — upload bukti transfer
    public function konfirmasiBayar(Request $request, int $id)
    {
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $user      = auth()->user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();
        if (!$pelanggan) abort(403);

        $reservasi = Reservasi::where('pelanggan_id', $pelanggan->id)
            ->where('metode_pengiriman', 'non-cod')
            ->findOrFail($id);

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $reservasi->update([
            'sudah_dibayar' => true,
            'tanggal_bayar' => now(),
            'bukti_bayar'   => $path,
        ]);

        return redirect()->route('reservasi.index', ['tab' => 'riwayat'])
            ->with('success', 'Bukti pembayaran berhasil dikirim! Admin akan memverifikasi.');
    }

    // ══════════════════════════════════════════════════════════
    // ADMIN — API CRUD
    // ══════════════════════════════════════════════════════════
    public function index()
    {
        $reservasi = Reservasi::with(['pelanggan', 'detailReservasis.barang'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data reservasi',
            'data'    => $reservasi,
        ]);
    }

    // POST /api/reservasi
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama'                        => 'required|string|max:255',
            'no_tlp'                      => 'required|string|max:255',
            'alamat'                      => 'required|string',
            'tanggal_reservasi'           => 'required|date',
            'status'                      => 'nullable|in:Menunggu,Diproses,Selesai,Dibatalkan',
            'details'                     => 'required|array|min:1',
            'details.*.barang_id'         => 'required|integer|distinct|exists:barangs,id',
            'details.*.jumlah'            => 'required|integer|min:1',
        ]);

        $reservasi = DB::transaction(function () use ($validate) {

            $barangIds = collect($validate['details'])
                ->pluck('barang_id')->unique()->sort()->values();

            $barangs = Barang::whereIn('id', $barangIds)
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $status           = $validate['status'] ?? 'Menunggu';
            $perluKurangiStok = $status !== 'Dibatalkan';

            if ($perluKurangiStok) {
                foreach ($validate['details'] as $item) {
                    $barang = $barangs->get($item['barang_id']);
                    if (!$barang || $barang->stok_barang < $item['jumlah']) {
                        throw ValidationException::withMessages([
                            'details' => ['Stok barang ' . ($barang->nama_barang ?? 'yang dipilih') . ' tidak mencukupi.'],
                        ]);
                    }
                }
            }

            $pelanggan = Pelanggan::firstOrCreate(
                ['no_tlp' => $validate['no_tlp']],
                ['nama' => $validate['nama'], 'alamat' => $validate['alamat']]
            );

            $reservasi = Reservasi::create([
                'pelanggan_id'      => $pelanggan->id,
                'tanggal_reservasi' => $validate['tanggal_reservasi'],
                'status'            => $status,
                'stok_dikurangi'    => $perluKurangiStok,
            ]);

            foreach ($validate['details'] as $item) {
                $barang = $barangs->get($item['barang_id']);
                if ($perluKurangiStok) {
                    $barang->decrement('stok_barang', $item['jumlah']);
                }
                DetailReservasi::create([
                    'reservasi_id' => $reservasi->id,
                    'barang_id'    => $item['barang_id'],
                    'jumlah'       => $item['jumlah'],
                ]);
            }

            return $reservasi;
        });

        return response()->json([
            'success'        => true,
            'message'        => 'Reservasi berhasil dibuat',
            'data_reservasi' => $reservasi->load(['pelanggan', 'detailReservasis.barang']),
        ], 201);
    }

    // PUT /api/reservasi/{id}
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'tanggal_reservasi'   => 'required|date',
            'status'              => 'nullable|in:Menunggu,Diproses,Selesai,Dibatalkan',
            'details'             => 'required|array|min:1',
            'details.*.barang_id' => 'required|integer|distinct|exists:barangs,id',
            'details.*.jumlah'    => 'required|integer|min:1',
        ]);

        $reservasi = DB::transaction(function () use ($validate, $id) {

            $reservasi = Reservasi::whereKey($id)->lockForUpdate()->first();
            if (!$reservasi) return null;

            $detailLama = DetailReservasi::where('reservasi_id', $reservasi->id)->get();

            $barangIds = $detailLama->pluck('barang_id')
                ->merge(collect($validate['details'])->pluck('barang_id'))
                ->unique()->sort()->values();

            $barangs = Barang::whereIn('id', $barangIds)
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            if ($reservasi->stok_dikurangi) {
                foreach ($detailLama as $detail) {
                    $barang = $barangs->get($detail->barang_id);
                    if ($barang) $barang->increment('stok_barang', $detail->jumlah);
                }
            }

            $statusBaru       = $validate['status'] ?? $reservasi->status;
            $perluKurangiStok = $statusBaru !== 'Dibatalkan';

            if ($perluKurangiStok) {
                foreach ($validate['details'] as $item) {
                    $barang = $barangs->get($item['barang_id']);
                    if (!$barang || $barang->stok_barang < $item['jumlah']) {
                        throw ValidationException::withMessages([
                            'details' => ['Stok barang ' . ($barang->nama_barang ?? 'yang dipilih') . ' tidak mencukupi.'],
                        ]);
                    }
                }
            }

            $reservasi->update([
                'tanggal_reservasi' => $validate['tanggal_reservasi'],
                'status'            => $statusBaru,
                'stok_dikurangi'    => $perluKurangiStok,
            ]);

            DetailReservasi::where('reservasi_id', $reservasi->id)->delete();

            foreach ($validate['details'] as $item) {
                $barang = $barangs->get($item['barang_id']);
                if (!$barang) throw new \Exception('Barang tidak ditemukan.');
                if ($perluKurangiStok) $barang->decrement('stok_barang', $item['jumlah']);
                DetailReservasi::create([
                    'reservasi_id' => $reservasi->id,
                    'barang_id'    => $item['barang_id'],
                    'jumlah'       => $item['jumlah'],
                ]);
            }

            return $reservasi;
        });

        if (!$reservasi) {
            return response()->json(['success' => false, 'message' => 'Reservasi tidak ditemukan'], 404);
        }

        return response()->json([
            'success'        => true,
            'message'        => 'Reservasi berhasil diupdate',
            'data_reservasi' => $reservasi->load(['pelanggan', 'detailReservasis.barang']),
        ]);
    }

    // DELETE /api/reservasi/{id}
    public function destroy(string $id)
    {
        $berhasil = DB::transaction(function () use ($id) {

            $reservasi = Reservasi::whereKey($id)->lockForUpdate()->first();
            if (!$reservasi) return false;

            if ($reservasi->stok_dikurangi) {
                $detailLama = DetailReservasi::where('reservasi_id', $reservasi->id)->get();
                $barangIds  = $detailLama->pluck('barang_id')->unique()->sort()->values();
                $barangs    = Barang::whereIn('id', $barangIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

                foreach ($detailLama as $detail) {
                    $barang = $barangs->get($detail->barang_id);
                    if ($barang) $barang->increment('stok_barang', $detail->jumlah);
                }
            }

            DetailReservasi::where('reservasi_id', $reservasi->id)->delete();
            $reservasi->delete();

            return true;
        });

        if (!$berhasil) {
            return response()->json(['success' => false, 'message' => 'Reservasi tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'message' => 'Reservasi berhasil dihapus']);
    }
}
