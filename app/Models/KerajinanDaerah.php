<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class KerajinanDaerah extends Model
{
    protected $fillable = [
        'kecamatan', 'slug', 'kerajinan_utama', 'tagline',
        'deskripsi_singkat', 'deskripsi_lengkap',
        'foto_utama', 'galeri', 'warna',
        'produk_unggulan', 'bahan_utama', 'sejak', 'aktif',
    ];

    protected $casts = [
        'galeri' => 'array',
        'aktif'  => 'boolean',
    ];

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_utama
            ? asset('storage/' . $this->foto_utama)
            : null;
    }

    public function getGaleriUrlsAttribute(): array
    {
        return collect($this->galeri ?? [])
            ->map(fn($p) => asset('storage/' . $p))
            ->toArray();
    }

    // Auto-generate slug dari kecamatan
    protected static function booted(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->kecamatan);
            }
        });
    }
}
