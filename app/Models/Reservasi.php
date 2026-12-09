<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $fillable = ['pelanggan_id', 'tanggal_reservasi', 'catatan', 'status', 'stok_dikurangi',
                           'estimasi_hari', 'estimasi_selesai', 'tanggal_ambil',
                           'metode_pengiriman', 'kota_tujuan', 'provinsi_tujuan',
                           'jarak_km', 'tanggal_kirim', 'tanggal_estimasi_tiba',
                           'sudah_dibayar', 'tanggal_bayar', 'bukti_bayar'];

    protected $casts = [
        'stok_dikurangi'       => 'boolean',
        'sudah_dibayar'        => 'boolean',
        'tanggal_reservasi'    => 'datetime',
        'estimasi_selesai'     => 'date',
        'tanggal_ambil'        => 'date',
        'tanggal_kirim'        => 'date',
        'tanggal_estimasi_tiba'=> 'date',
        'tanggal_bayar'        => 'datetime',
    ];

    public function pelanggan(){
        return $this->belongsTo(Pelanggan::class);
    }
    public function detailReservasis(){
        return $this->hasMany(DetailReservasi::class);
    }
}
