<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Reservasi;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Stats dari database asli
        $totalBarang      = Barang::count();
        $reservasiBaru    = Reservasi::where('status', 'Menunggu')->count();
        $totalPelanggan   = Pelanggan::count();
        $pendapatanBulan  = Transaksi::whereMonth('tanggal_transaksi', now()->month)
                            ->whereYear('tanggal_transaksi', now()->year)
                            ->sum('total_harga');

        // Penjualan 6 bulan terakhir
        $penjualan = collect(range(5, 0))->map(function ($i) {
            $bulan = now()->subMonths($i);
            $nilai = Transaksi::whereMonth('tanggal_transaksi', $bulan->month)
                        ->whereYear('tanggal_transaksi', $bulan->year)
                        ->sum('total_harga');
            return ['bulan' => $bulan->translatedFormat('M Y'), 'nilai' => (float) round($nilai / 1000000, 1)];
        });

        // Distribusi kategori barang
        $kategori = Barang::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get()
            ->map(function ($item) use (&$totalBarang) {
                return [
                    'nama'   => $item->kategori,
                    'persen' => $totalBarang > 0 ? round($item->total / $totalBarang * 100) : 0,
                ];
            });

        // Stok menipis (stok <= 5)
        $stokMenipis = Barang::where('stok_barang', '<=', 5)
            ->orderBy('stok_barang')
            ->take(5)
            ->get()
            ->map(fn($b) => ['nama' => $b->nama_barang, 'stok' => $b->stok_barang]);

        // Reservasi terbaru
        $reservasiTerbaru = Reservasi::with('pelanggan')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn($r) => [
                'nama'    => $r->pelanggan->nama ?? '-',
                'tanggal' => $r->tanggal_reservasi->translatedFormat('d M Y'),
                'status'  => $r->status,
            ]);

        return view('admin.dashboard', array_merge($this->baseData(), [
            'stats' => [
                ['label' => 'Total Barang',         'value' => $totalBarang,                                         'note' => 'stok tersedia'],
                ['label' => 'Reservasi Baru',       'value' => $reservasiBaru,                                       'note' => 'menunggu diproses'],
                ['label' => 'Total Pelanggan',      'value' => $totalPelanggan,                                      'note' => 'terdaftar'],
                ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($pendapatanBulan, 0, ',', '.'), 'note' => now()->translatedFormat('F Y')],
            ],
            'penjualan'        => $penjualan,
            'kategori'         => $kategori,
            'stokMenipis'      => $stokMenipis,
            'reservasiTerbaru' => $reservasiTerbaru,
        ]));
    }

    public function barang()    { return view('admin.barang',   $this->baseData()); }
    public function kayu()      { return view('admin.kayu',      $this->baseData()); }
    public function reservasi() { return view('admin.reservasi', $this->baseData()); }

    public function transaksi()
    {
        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksis.barang'])
            ->latest('tanggal_transaksi')
            ->paginate(15);

        $transaksiJson = $transaksi->map(function ($t) {
            return [
                'id'        => $t->id,
                'pelanggan' => $t->pelanggan->nama ?? '-',
                'no_tlp'    => $t->pelanggan->no_tlp ?? '-',
                'tanggal'   => $t->tanggal_transaksi
                    ? \Carbon\Carbon::parse($t->tanggal_transaksi)->translatedFormat('d M Y')
                    : '-',
                'total'     => (float) ($t->total_harga ?? 0),
                'items'     => $t->detailTransaksis->map(function ($d) {
                    return [
                        'nama'     => $d->barang->nama_barang ?? '-',
                        'qty'      => $d->jumlah ?? 0,
                        'harga'    => (float) ($d->harga_satuan ?? 0),
                        'subtotal' => (float) ($d->subtotal ?? (($d->jumlah ?? 0) * ($d->harga_satuan ?? 0))),
                    ];
                })->values(),
            ];
        })->values();

        return view('admin.transaksi', array_merge($this->baseData(), compact('transaksi', 'transaksiJson')));
    }

    public function pelanggan()
    {
        $pelanggan = Pelanggan::with(['reservasis', 'transaksis'])
            ->withCount(['reservasis', 'transaksis'])
            ->latest()
            ->paginate(15);

        // Pre-serialize untuk view — hindari nested fn() di @json() Blade
        $pelangganJson = $pelanggan->map(function ($p) {
            return [
                'id'               => $p->id,
                'nama'             => $p->nama,
                'no_tlp'           => $p->no_tlp,
                'alamat'           => $p->alamat,
                'reservasis_count' => $p->reservasis_count,
                'transaksis_count' => $p->transaksis_count,
                'reservasis'       => $p->reservasis->map(function ($r) {
                    return [
                        'id'      => $r->id,
                        'tanggal' => $r->tanggal_reservasi
                            ? \Carbon\Carbon::parse($r->tanggal_reservasi)->translatedFormat('d M Y')
                            : '-',
                        'status'  => $r->status,
                    ];
                })->values(),
                'transaksis'       => $p->transaksis->map(function ($t) {
                    return [
                        'id'      => $t->id,
                        'tanggal' => $t->tanggal_transaksi
                            ? \Carbon\Carbon::parse($t->tanggal_transaksi)->translatedFormat('d M Y')
                            : '-',
                        'total'   => (float) ($t->total_harga ?? 0),
                    ];
                })->values(),
            ];
        })->values();

        return view('admin.pelanggan', array_merge($this->baseData(), compact('pelanggan', 'pelangganJson')));
    }

    private function baseData(): array
    {
        return [
            'pendingReservasi' => Reservasi::where('status', 'Menunggu')->count(),
            'store_name'       => \App\Models\Furniture::value('nama_toko') ?? config('app.name'),
        ];
    }
}
