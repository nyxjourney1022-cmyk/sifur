<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservasiCustom extends Model
{
    protected $fillable = [
        'user_id', 'panjang', 'lebar', 'tinggi',
        'cat', 'tipe_kayu', 'jenis_kayu',
        'foto_referensi', 'catatan', 'status',
        'harga_estimasi', 'estimasi_selesai', 'tanggal_ambil',
        'catatan_admin',
    ];

    protected $casts = [
        'jenis_kayu'       => 'array',
        'estimasi_selesai' => 'date',
        'tanggal_ambil'    => 'date',
        'harga_estimasi'   => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_referensi
            ? asset('storage/' . $this->foto_referensi)
            : null;
    }
}
