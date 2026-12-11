<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // ── Helper: estimasi jarak dari Jepara ke kota tujuan (km) ──
    // Data approx berdasarkan jarak darat
    private static array $jarakDariJepara = [
        'jepara'       => 0,
        'kudus'        => 35,
        'demak'        => 45,
        'semarang'     => 72,
        'salatiga'     => 95,
        'ungaran'      => 85,
        'kendal'       => 110,
        'batang'       => 145,
        'pekalongan'   => 165,
        'pemalang'     => 195,
        'tegal'        => 220,
        'brebes'       => 240,
        'cirebon'      => 310,
        'majalengka'   => 355,
        'sumedang'     => 380,
        'bandung'      => 420,
        'bogor'        => 490,
        'depok'        => 510,
        'jakarta'      => 525,
        'tangerang'    => 540,
        'bekasi'       => 530,
        'karawang'     => 490,
        'purwakarta'   => 450,
        'subang'       => 430,
        'blora'        => 90,
        'rembang'      => 60,
        'pati'         => 45,
        'grobogan'     => 80,
        'boyolali'     => 130,
        'sragen'       => 155,
        'karanganyar'  => 165,
        'sukoharjo'    => 175,
        'solo'         => 170,
        'klaten'       => 190,
        'gunungkidul'  => 240,
        'gunung kidul' => 240,
        'wonosari'     => 245,
        'bantul'       => 220,
        'sleman'       => 210,
        'kulonprogo'   => 235,
        'kulon progo'  => 235,
        'yogyakarta'   => 215,
        'sleman'       => 210,
        'bantul'       => 220,
        'gunungkidul'  => 240,
        'kulonprogo'   => 235,
        'magelang'     => 185,
        'temanggung'   => 160,
        'wonosobo'     => 180,
        'purworejo'    => 230,
        'kebumen'      => 250,
        'cilacap'      => 280,
        'purwokerto'   => 265,
        'banyumas'     => 270,
        'surabaya'     => 280,
        'sidoarjo'     => 290,
        'malang'       => 335,
        'batu'         => 345,
        'pasuruan'     => 310,
        'probolinggo'  => 340,
        'jember'       => 400,
        'banyuwangi'   => 460,
        'madiun'       => 215,
        'ngawi'        => 195,
        'bojonegoro'   => 150,
        'lamongan'     => 230,
        'gresik'       => 265,
        'mojokerto'    => 265,
        'jombang'      => 255,
        'kediri'       => 275,
        'blitar'       => 310,
        'tulungagung'  => 300,
        'trenggalek'   => 310,
        'ponorogo'     => 250,
        'pacitan'      => 310,
        'bali'         => 620,
        'denpasar'     => 625,
        'mataram'      => 750,
        'lombok'       => 755,
        'medan'        => 1850,
        'palembang'    => 950,
        'bandar lampung'=> 850,
        'serang'       => 575,
        'tangerang selatan'=> 540,
        'jakarta selatan'  => 525,
        'jakarta barat'    => 530,
        'jakarta utara'    => 520,
        'jakarta timur'    => 525,
        'jakarta pusat'    => 522,
    ];

    private function hitungJarak(string $kota): int
    {
        return self::hitungJarakPublic($kota);
    }

    public static function hitungJarakPublic(string $kota): int
    {
        $key = strtolower(trim($kota));
        if (isset(self::$jarakDariJepara[$key])) {
            return self::$jarakDariJepara[$key];
        }
        foreach (self::$jarakDariJepara as $nama => $jarak) {
            if (str_contains($key, $nama) || str_contains($nama, $key)) {
                return $jarak;
            }
        }
        return 400;
    }

    private function hitungEstimasiHari(int $jarakKm): int
    {
        return self::hitungEstimasiHariPublic($jarakKm);
    }

    public static function hitungEstimasiHariPublic(int $jarakKm): int
    {
        return match(true) {
            $jarakKm <= 50   => 1,
            $jarakKm <= 150  => 2,
            $jarakKm <= 300  => 3,
            $jarakKm <= 500  => 4,
            $jarakKm <= 800  => 5,
            $jarakKm <= 1200 => 7,
            default          => 10,
        };
    }

    public function index()
    {
        $user = Auth::user();
        $cart = $user->getOrCreateCart();

        $items = $cart->items()
            ->with('barang.kayu')
            ->get();

        $addresses = $user->addresses()
            ->orderByDesc('is_default')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('katalog')
                ->with('error', 'Keranjang Anda kosong.');
        }

        $total = $items->sum(
            fn ($item) => $item->barang->harga * $item->jumlah
        );

        return view('checkout', compact(
            'items',
            'addresses',
            'total',
            'user'
        ));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'address_id'         => 'nullable|exists:user_addresses,id',
            'nama_penerima'      => 'required_without:address_id|string|max:255',
            'no_tlp'             => 'required_without:address_id|string|max:20',
            'alamat'             => 'required_without:address_id|string',
            'kota'               => 'required_without:address_id|string|max:100',
            'provinsi'           => 'required_without:address_id|string|max:100',
            'kode_pos'           => 'required_without:address_id|string|max:10',
            'save_address'       => 'nullable|boolean',
            'catatan'            => 'nullable|string|max:500',
            'metode_pengiriman'  => 'required|in:cod,non-cod',
        ]);

        $user = Auth::user();
        $cart = $user->getOrCreateCart();

        try {
            $reservasi = DB::transaction(function () use (
                $request,
                $validated,
                $user,
                $cart
            ) {
                // Ambil ulang isi keranjang di dalam transaksi.
                $items = $cart->items()->get();

                if ($items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang Anda kosong.',
                    ]);
                }

                // Kunci seluruh barang yang dipesan.
                $barangs = Barang::whereIn(
                    'id',
                    $items->pluck('barang_id')->unique()
                )
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Periksa seluruh stok sebelum mengurangi satu pun.
                foreach ($items as $item) {
                    /** @var Barang|null $barang */
                    $barang = $barangs->get($item->barang_id);

                    if (!$barang) {
                        throw ValidationException::withMessages([
                            'cart' => 'Salah satu barang sudah tidak tersedia.',
                        ]);
                    }

                    if ($barang->stok_barang < $item->jumlah) {
                        throw ValidationException::withMessages([
                            'cart' => 'Stok ' . $barang->nama_barang .
                                ' tidak mencukupi. Silakan hubungi admin melalui WhatsApp.',
                        ]);
                    }
                }

                // Ambil data alamat milik user atau buat alamat baru.
                if (!empty($validated['address_id'])) {
                    $address = $user->addresses()
                        ->findOrFail($validated['address_id']);

                    $noTlp     = $address->no_tlp;
                    $kotaTujuan    = $address->kota;
                    $provinsiTujuan= $address->provinsi;

                    $alamatStr = $address->alamat . ', ' .
                        $address->kota . ', ' .
                        $address->provinsi . ' ' .
                        $address->kode_pos;
                } else {
                    $noTlp     = $validated['no_tlp'];
                    $kotaTujuan    = $validated['kota'];
                    $provinsiTujuan= $validated['provinsi'];

                    $alamatStr = $validated['alamat'] . ', ' .
                        $validated['kota'] . ', ' .
                        $validated['provinsi'] . ' ' .
                        $validated['kode_pos'];

                    if ($request->boolean('save_address')) {
                        $isFirst = $user->addresses()->count() === 0;

                        $user->addresses()->create([
                            'nama_penerima' => $validated['nama_penerima'],
                            'no_tlp'        => $validated['no_tlp'],
                            'alamat'        => $validated['alamat'],
                            'kota'          => $validated['kota'],
                            'provinsi'      => $validated['provinsi'],
                            'kode_pos'      => $validated['kode_pos'],
                            'label'         => 'Alamat Baru',
                            'is_default'    => $isFirst,
                        ]);
                    }
                }

                // Cari atau buat pelanggan berdasarkan user yang login.
                $pelanggan = Pelanggan::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nama'   => $user->name,
                        'no_tlp' => $noTlp,
                        'alamat' => $alamatStr,
                    ]
                );

                // Update no_tlp saja jika berubah, jangan timpa alamat utama
                // karena alamat pengiriman sudah tersimpan di user_addresses
                if ($pelanggan->no_tlp !== $noTlp) {
                    $pelanggan->update(['no_tlp' => $noTlp]);
                }

                // Hitung total berdasarkan harga barang saat checkout.
                $total = 0;

                foreach ($items as $item) {
                    /** @var Barang $barang */
                    $barang = $barangs->get($item->barang_id);

                    $total += $barang->harga * $item->jumlah;
                }

                // Hitung jarak & estimasi tiba
                $metodePengiriman = $validated['metode_pengiriman'];
                $jarakKm          = $this->hitungJarak($kotaTujuan);
                $estimasiHari     = $this->hitungEstimasiHari($jarakKm);

                // Non-COD berangkat Senin terdekat
                if ($metodePengiriman === 'non-cod') {
                    $senin = now()->next('Monday');
                    // Kalau hari ini Senin dan masih pagi → pakai Senin ini
                    if (now()->isMonday() && now()->hour < 12) {
                        $senin = now()->startOfDay();
                    }
                    $tanggalKirim      = $senin->toDateString();
                    $tanggalEstimasiTiba = $senin->copy()->addDays($estimasiHari)->toDateString();
                } else {
                    // COD → berangkat besok
                    $tanggalKirim      = now()->addDay()->toDateString();
                    $tanggalEstimasiTiba = now()->addDays(1 + $estimasiHari)->toDateString();
                }

                // Buat reservasi dan tandai bahwa stok akan dikurangi.
                $reservasi = Reservasi::create([
                    'pelanggan_id'          => $pelanggan->id,
                    'tanggal_reservasi'     => now(),
                    'status'                => 'Menunggu',
                    'stok_dikurangi'        => true,
                    'metode_pengiriman'     => $metodePengiriman,
                    'kota_tujuan'           => $kotaTujuan,
                    'provinsi_tujuan'       => $provinsiTujuan,
                    'jarak_km'              => $jarakKm,
                    'tanggal_kirim'         => $tanggalKirim,
                    'tanggal_estimasi_tiba' => $tanggalEstimasiTiba,
                ]);

                // Kurangi stok dan simpan detail reservasi.
                foreach ($items as $item) {
                    /** @var Barang $barang */
                    $barang = $barangs->get($item->barang_id);

                    $barang->decrement(
                        'stok_barang',
                        $item->jumlah
                    );

                    $reservasi->detailReservasis()->create([
                        'barang_id' => $barang->id,
                        'jumlah'    => $item->jumlah,
                    ]);
                }

                // Hapus isi keranjang setelah reservasi berhasil dibuat.
                $cart->items()->delete();

                return $reservasi;
            }, 3);

            // ── F8: Kirim email konfirmasi pesanan ───────────
            try {
                $reservasi->load(['pelanggan', 'detailReservasis.barang']);
                Mail::to($user->email)->send(new OrderConfirmation(
                    reservasi:  $reservasi,
                    storeName:  \App\Models\Furniture::value('nama_toko') ?? config('app.name'),
                    whatsapp:   HomeController::getWhatsapp(),
                ));
            } catch (\Throwable $e) {
                // Email gagal tidak boleh menggagalkan checkout
                Log::warning('Email konfirmasi gagal dikirim', ['reservasi_id' => $reservasi->id, 'error' => $e->getMessage()]);
            }

            return response()->json([
                'success'      => true,
                'message'      => 'Pesanan berhasil dibuat!',
                'reservasi_id' => $reservasi->id,
                'redirect'     => route('checkout.payment', $reservasi->id),
            ]);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Checkout gagal', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Checkout gagal diproses. Silakan coba kembali.',
            ], 500);
        }
    }

    public function payment(int $id)
    {
        $user      = Auth::user();
        $pelanggan = Pelanggan::where('user_id', $user->id)->first();
        $whatsapp  = HomeController::getWhatsapp();

        if (!$pelanggan) {
            return redirect()->route('pesanan')
                ->with('error', 'Belum ada pesanan yang ditemukan.');
        }

        // Pastikan reservasi merupakan milik pelanggan yang login.
        $reservasi = Reservasi::with(['detailReservasis.barang'])
            ->where('pelanggan_id', $pelanggan->id)
            ->find($id);

        if (!$reservasi) {
            return redirect()->route('pesanan')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $total = $reservasi->detailReservasis->sum(
            fn ($detail) => $detail->barang->harga * $detail->jumlah
        );

        $lines = [
            'Halo, saya ingin melanjutkan pembayaran pesanan berikut:',
            '',
            ' *Nomor Pesanan: #' . $reservasi->id . '*',
            ' Tanggal: ' . \Carbon\Carbon::parse(
                $reservasi->tanggal_reservasi
            )->translatedFormat('d F Y'),
            '',
            '*Detail Pesanan:*',
        ];

        foreach ($reservasi->detailReservasis as $detail) {
            $subtotal = $detail->barang->harga * $detail->jumlah;

            $lines[] = '• ' . $detail->barang->nama_barang;

            $lines[] = '  ' . $detail->jumlah . ' pcs × Rp ' .
                number_format($detail->barang->harga, 0, ',', '.') .
                ' = Rp ' .
                number_format($subtotal, 0, ',', '.');
        }

        $lines[] = '';
        $lines[] = ' *Total: Rp ' .
            number_format($total, 0, ',', '.') . '*';
        $lines[] = '';
        $lines[] = ' Nama: ' . $user->name;
        $lines[] = '';
        $lines[] = 'Mohon konfirmasi ketersediaan dan metode pembayaran. Terima kasih!';

        $waDraft = implode("\n", $lines);

        return view('checkout-payment', compact(
            'reservasi',
            'total',
            'whatsapp',
            'waDraft'
        ));
    }

    public function success(int $id)
    {
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $whatsapp  = HomeController::getWhatsapp();

        if (!$pelanggan) {
            return redirect()->route('pesanan')
                ->with('error', 'Belum ada pesanan yang ditemukan.');
        }

        $reservasi = Reservasi::with(['detailReservasis.barang'])
            ->where('pelanggan_id', $pelanggan->id)
            ->find($id);

        if (!$reservasi) {
            return redirect()->route('pesanan')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('checkout-success', compact('reservasi', 'whatsapp'));
    }
}
