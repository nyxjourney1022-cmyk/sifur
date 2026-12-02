<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailReservasi;
use App\Models\Reservasi;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
}
