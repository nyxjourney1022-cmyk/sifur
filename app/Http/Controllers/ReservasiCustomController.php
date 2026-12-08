<?php

namespace App\Http\Controllers;

use App\Mail\ReservasiCustomAdmin;
use App\Mail\ReservasiCustomUser;
use App\Models\Kayu;
use App\Models\ReservasiCustom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ReservasiCustomController extends Controller
{
    private function storeName(): string
    {
        return \App\Models\Furniture::value('nama_toko') ?? config('app.name');
    }

    private function storeWhatsapp(): string
    {
        return HomeController::getWhatsapp();
    }

    // ── Pelanggan ─────────────────────────────────────────────

    // GET /reservasi/custom
    public function showForm()
    {
        $kayus = Kayu::orderBy('jenis_kayu')->get(['id', 'jenis_kayu']);

        return view('reservasi-custom', [
            'kayus'      => $kayus,
            'store_name' => $this->storeName(),
        ]);
    }

    // POST /reservasi/custom
    public function store(Request $request)
    {
        $request->validate([
            'panjang'       => 'required|numeric|min:1|max:9999',
            'lebar'         => 'required|numeric|min:1|max:9999',
            'tinggi'        => 'required|numeric|min:1|max:9999',
            'cat'           => 'required|string|max:100',
            'tipe_kayu'     => 'required|in:tunggal,hybrid',
            'jenis_kayu'    => 'required|array|min:1|max:3',
            'jenis_kayu.*'  => 'required|string|max:100',
            'foto_referensi'=> 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'catatan'       => 'nullable|string|max:1000',
        ]);

        // Validasi hybrid max 3 jenis kayu
        if ($request->tipe_kayu === 'tunggal' && count($request->jenis_kayu) > 1) {
            return back()->withErrors(['jenis_kayu' => 'Tipe tunggal hanya boleh 1 jenis kayu.'])->withInput();
        }

        $fotoPath = null;
        if ($request->hasFile('foto_referensi')) {
            $fotoPath = $request->file('foto_referensi')->store('reservasi-custom', 'public');
        }

        $reservasi = ReservasiCustom::create([
            'user_id'        => auth()->id(),
            'panjang'        => $request->panjang,
            'lebar'          => $request->lebar,
            'tinggi'         => $request->tinggi,
            'cat'            => $request->cat,
            'tipe_kayu'      => $request->tipe_kayu,
            'jenis_kayu'     => $request->jenis_kayu,
            'foto_referensi' => $fotoPath,
            'catatan'        => $request->catatan,
            'status'         => 'Menunggu',
        ]);

        $reservasi->load('user');
        $storeName = $this->storeName();
        $storeWa   = $this->storeWhatsapp();

        // Notif ke user
        try {
            Mail::to(auth()->user()->email)
                ->send(new ReservasiCustomUser($reservasi, $storeName, $storeWa));
        } catch (\Exception $e) {
            \Log::error('Mail ReservasiCustomUser gagal: ' . $e->getMessage());
        }

        // Notif ke semua admin
        try {
            $admins = User::where('role', 'admin')->pluck('email');
            if ($admins->isNotEmpty()) {
                Mail::to($admins->toArray())
                    ->send(new ReservasiCustomAdmin($reservasi, $storeName));
            }
        } catch (\Exception $e) {
            \Log::error('Mail ReservasiCustomAdmin gagal: ' . $e->getMessage());
        }

        return redirect()->route('reservasi.custom.riwayat')
            ->with('success', 'Pesanan custom #' . $reservasi->id . ' berhasil dikirim! Cek email kamu untuk konfirmasi.');
    }

    // GET /reservasi/custom/riwayat
    public function riwayat()
    {
        $riwayat = ReservasiCustom::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('reservasi-custom-riwayat', [
            'riwayat'    => $riwayat,
            'store_name' => $this->storeName(),
            'whatsapp'   => $this->storeWhatsapp(),
        ]);
    }

    // POST /reservasi/custom/{id}/cancel
    public function cancel(int $id)
    {
        $reservasi = ReservasiCustom::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($reservasi->status === 'Diterima') {
            return back()->withErrors(['cancel' => 'Pesanan yang sudah diterima tidak dapat dibatalkan.']);
        }

        if (!in_array($reservasi->status, ['Menunggu'])) {
            return back()->withErrors(['cancel' => 'Pesanan tidak dapat dibatalkan.']);
        }

        // Hapus foto kalau ada
        if ($reservasi->foto_referensi) {
            Storage::disk('public')->delete($reservasi->foto_referensi);
        }

        $reservasi->delete();

        return back()->with('success', 'Pesanan custom #' . $id . ' berhasil dibatalkan.');
    }

    // ── Admin ─────────────────────────────────────────────────

    // GET /admin/reservasi-custom
    public function adminIndex()
    {
        $data = ReservasiCustom::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.reservasi-custom', array_merge(
            ['items' => $data, 'store_name' => $this->storeName()],
            ['pendingReservasi' => \App\Models\Reservasi::where('status', 'Menunggu')->count()]
        ));
    }

    // PATCH /admin/reservasi-custom/{id}
    public function adminUpdate(Request $request, int $id)
    {
        $request->validate([
            'status'           => 'required|in:Menunggu,Diterima,Ditolak,Selesai',
            'harga_estimasi'   => 'nullable|numeric|min:0',
            'estimasi_selesai' => 'nullable|date',
            'catatan_admin'    => 'nullable|string|max:1000',
        ]);

        $reservasi = ReservasiCustom::with('user')->findOrFail($id);
        $oldStatus = $reservasi->status;

        $reservasi->update($request->only([
            'status', 'harga_estimasi', 'estimasi_selesai', 'catatan_admin',
        ]));

        // Kirim email ke user kalau status berubah jadi Diterima
        if ($oldStatus !== 'Diterima' && $request->status === 'Diterima') {
            try {
                Mail::to($reservasi->user->email)
                    ->send(new ReservasiCustomUser($reservasi, $this->storeName(), $this->storeWhatsapp()));
            } catch (\Exception $e) {
                \Log::error('Mail update custom gagal: ' . $e->getMessage());
            }
        }

        return response()->json(['success' => true, 'data' => $reservasi]);
    }

    // DELETE /admin/reservasi-custom/{id}
    public function adminDestroy(int $id)
    {
        $reservasi = ReservasiCustom::findOrFail($id);
        if ($reservasi->foto_referensi) {
            Storage::disk('public')->delete($reservasi->foto_referensi);
        }
        $reservasi->delete();
        return response()->json(['success' => true]);
    }
}
