<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailReservasi;
use App\Models\Reservasi;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// CheckoutController menyediakan helper static untuk jarak & estimasi pengiriman

class OrderController extends Controller
{
    // Ambil pelanggan_id berdasarkan user yang login
    private function getPelangganId(): ?int
    {
        return Pelanggan::where('user_id', Auth::id())->value('id');
    }

    // ── F10: Filter status pesanan ───────────────────────────
    public function index(Request $request)
    {
        $pelangganId = $this->getPelangganId();

        $statusFilter = $request->input('status');
        $validStatus  = ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'];

        $query = $pelangganId
            ? Reservasi::with(['detailReservasis.barang'])
                ->where('pelanggan_id', $pelangganId)
                ->latest()
            : Reservasi::whereRaw('1=0');

        if ($statusFilter && in_array($statusFilter, $validStatus)) {
            $query->where('status', $statusFilter);
        }

        $orders   = $query->get();
        $whatsapp = HomeController::getWhatsapp();

        // Hitung jumlah per status untuk tab counter
        $counts = $pelangganId
            ? Reservasi::where('pelanggan_id', $pelangganId)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
            : collect();

        return view('pesanan', compact('orders', 'whatsapp', 'statusFilter', 'counts'));
    }

    public function show(int $id)
    {
        $pelangganId = $this->getPelangganId();

        $order = Reservasi::with(['detailReservasis.barang'])
            ->where('pelanggan_id', $pelangganId ?? 0)
            ->findOrFail($id);

        $whatsapp = HomeController::getWhatsapp();

        return view('pesanan-detail', compact('order', 'whatsapp'));
    }

    // ── F9: Batalkan pesanan oleh pembeli ────────────────────
    public function cancel(int $id)
    {
        $pelangganId = $this->getPelangganId();

        if (!$pelangganId) {
            return response()->json(['success' => false, 'message' => 'Akun tidak ditemukan.'], 403);
        }

        $result = DB::transaction(function () use ($id, $pelangganId) {
            $reservasi = Reservasi::where('pelanggan_id', $pelangganId)
                ->where('status', 'Menunggu')   // Hanya boleh batalkan saat Menunggu
                ->lockForUpdate()
                ->find($id);

            if (!$reservasi) {
                return ['success' => false, 'message' => 'Pesanan tidak ditemukan atau tidak bisa dibatalkan.'];
            }

            // Kembalikan stok jika sudah dikurangi
            if ($reservasi->stok_dikurangi) {
                $details   = DetailReservasi::where('reservasi_id', $reservasi->id)->get();
                $barangIds = $details->pluck('barang_id')->unique()->sort()->values();
                $barangs   = Barang::whereIn('id', $barangIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

                foreach ($details as $detail) {
                    $barang = $barangs->get($detail->barang_id);
                    if ($barang) $barang->increment('stok_barang', $detail->jumlah);
                }
            }

            $reservasi->update([
                'status'         => 'Dibatalkan',
                'stok_dikurangi' => false,
            ]);

            return ['success' => true];
        });

        if (!$result['success']) {
            return response()->json($result, 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibatalkan.',
        ]);
    }

    // GET /pesanan/{id}/track
    public function track(int $id)
    {
        $pelangganId = $this->getPelangganId();
        if (!$pelangganId) return redirect()->route('pesanan');

        $order = Reservasi::with('detailReservasis.barang')
            ->where('pelanggan_id', $pelangganId)
            ->findOrFail($id);

        $whatsapp = HomeController::getWhatsapp();
        return view('track-pesanan', compact('order', 'whatsapp'));
    }

    // POST /pesanan/{id}/pilih-metode
    public function pilihMetode(Request $request, int $id)
    {
        $request->validate([
            'metode_pengiriman' => 'required|in:cod,non-cod',
            'tanggal_ambil'     => 'required_if:metode_pengiriman,cod|nullable|date',
            'estimasi_hari'     => 'nullable|integer|min:1',
        ]);

        $pelangganId = $this->getPelangganId();
        if (!$pelangganId) return redirect()->route('pesanan');

        $order = Reservasi::where('pelanggan_id', $pelangganId)->findOrFail($id);

        // Hitung jarak & tanggal kirim
        $kota          = $order->kota_tujuan ?? '';
        $jarakKm       = $kota ? CheckoutController::hitungJarakPublic($kota) : 400;
        $estHari       = (int) ($request->estimasi_hari ?? $order->estimasi_hari ?? 7);
        $estPengiriman = CheckoutController::hitungEstimasiHariPublic($jarakKm);

        if ($request->metode_pengiriman === 'non-cod') {
            $senin = now()->isMonday() && now()->hour < 12
                ? now()->startOfDay()
                : now()->next('Monday');
            $tanggalKirim = $senin->toDateString();
            $tanggalTiba  = $senin->copy()->addDays($estPengiriman)->toDateString();
            $tanggalAmbil = null;
        } else {
            $tanggalKirim = now()->addDay()->toDateString();
            $tanggalTiba  = now()->addDays(1 + $estPengiriman)->toDateString();
            $tanggalAmbil = $request->tanggal_ambil;
        }

        $order->update([
            'metode_pengiriman'     => $request->metode_pengiriman,
            'jarak_km'              => $jarakKm,
            'tanggal_kirim'         => $tanggalKirim,
            'tanggal_estimasi_tiba' => $tanggalTiba,
            'tanggal_ambil'         => $tanggalAmbil,
        ]);

        return redirect()->route('pesanan.track', $id)
            ->with('success', 'Metode pengiriman berhasil dipilih!');
    }
}
